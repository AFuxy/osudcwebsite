<?php

namespace App\Jobs;

use App\Models\Score;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Process;
use stdClass;

class CalculatePPJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $unserializedScore, public string $beatmapId, public int $rulesetId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $serialisedScore = $this->serializeScore();
        $ppValues = $this->calculatePPValues($serialisedScore);

        // Upsert is most efficient way of doing this within eloquent even though it's kinda ugly
        Score::query()
            ->where('score_id', $serialisedScore->score_id)
            ->update($ppValues);

        if (!config('app.osu_pp.recalculation_in_progress')) {
            RecalculatePlayerData::dispatch($serialisedScore->user_id);
        }
    }

    private function translateRulesetId(int $rulesetId) : string
    {
        if ($rulesetId == 0) return 'osu';
        if ($rulesetId == 1) return 'taiko';
        if ($rulesetId == 2) return 'catch';
        if ($rulesetId == 3) return 'mania';
        throw new Exception('Unknown ruleset id');
    }

    private function serializeScore() : Score
    {
        $score = new Score();
        $score->setRawAttributes($this->unserializedScore, true);

        return $score;
    }

    private function calculatePPValues(Score $score) : array
    {
        $mode = $this->translateRulesetId($this->rulesetId);

        // TODO: This doesn't work well for catch yet
        $switches = [
            "--mehs {$score->mehs}",
            "--goods {$score->goods}",
            "--combo {$score->combo}",
            "--large-tick-misses {$score->large_tick_misses}",
            "--slider-tail-misses {$score->slider_tail_misses}",
            "--accuracy {$score->accuracy}",
            "--misses {$score->misses}",
            "--json"
        ];

        $mods = json_decode($score->mods);
        $ranked = true;
        foreach ($mods as $mod) {
            $ranked = $this->isModAllowed($mod);
            if (!$ranked) {
                break;
            }

            $switches[] = "--mod $mod->acronym";

            if (isset($mod->settings)) {
                foreach ($mod->settings as $modsetting => $settingvalue) {
                    $switches[] = "--mod-option $modsetting=$settingvalue";
                }
            }
        }

        if ($ranked) {
            $result = Process::run("dotnet /opt/osu-tools/PerformanceCalculator.dll simulate $mode storage/app/private/beatmaps/{$this->beatmapId}.osu " . implode(' ', $switches));

            $performanceData = json_decode($result->output());
            $pp = $performanceData->performance_attributes->pp;
        } else {
            $pp = null;
        }

        $results = [
            'score_id' => $score->score_id,
            'user_id' => $score->user_id,
            'daily_challenge' => $score->daily_challenge,
            'score' => $score->score,
            'accuracy' => $score->accuracy,
            'placement' => $score->placement,
            'pp' => $pp == 'NaN' ? null : $pp,
            'pp_version' => config('app.osu_pp.version'),
        ];

        return $results;
    }

    private function isModAllowed(stdClass $mod)
    {
        // TODO: This checking is incomplete but should factor in about 99% of cases
        // TODO: Not all mods are lised and the mods that are listed do not check if the settings are valid

        $alwaysAllowed = [
            'EZ',
            'NF',
            'HR',
            'SD',
            'PF',
            'HD',
            'FL',
            'BL',
            'TC',
            'SO',
            'MU',
            'NS',
            'SG',
            'AL',
            'AC',
            '4K',
            '9K',
            'TD',
        ];

        if (in_array($mod->acronym, $alwaysAllowed)) {
            return true;
        }

        // HT, DC, DT and NC can have the speed_change adjusted and in these cases the mod isn't allowed
        // TODO: Technically adjust pitch is allowed but this is something that can be added later
        if (in_array($mod->acronym, ['HT', 'DC', 'DT', 'NC']) && !isset($mod->settings)) {
            return true;
        }

        return false;
    }

    public $timeout = 10000;
}
