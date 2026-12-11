<?php

namespace App\Http\Controllers;

use App\Jobs\RecalculatePlayerData;
use App\Models\Player;
use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PlayerController extends Controller
{
    public function index(Request $request, ?string $username = null)
    {
        if($username == null){
            return view('playersearch');
        }

        // This is not the best search logic but should work for most cases
        // It's doing 3 queries here to prioritize one type of search over the other
        $player = Player::query()->where('user_id', '=', $username)->first();
        $player = $player ?? Player::query()->whereRaw('LOWER(username) = LOWER(?)', [ $username ])->first();
        $player = $player ?? Player::query()->whereLike('username', "%$username%")->first();
        if($player == null){
            return view('playersearch', [
                "error" => "Unable to find this player"
            ]);
        }
        if($player->user_id != $username){
            return redirect()->route('userinfo', [
                'username' => $player->user_id
            ]);
        }

        $allowedSorts = ['daily_challenge', 'score', 'accuracy', 'attempts', 'placement', 'pp'];
        $sort = $request->has('ppsort')
            ? 'pp'
            : (in_array($request->query('sort'), $allowedSorts, true) ? $request->query('sort') : null);
        $dir = $request->has('ppsort')
            ? 'desc'
            : (in_array($request->query('dir'), ['asc', 'desc'], true) ? $request->query('dir') : 'desc');
        $hideNoPp = $request->boolean('hide_no_pp');

        $query = Score::query()
            ->where('user_id', '=', $player->user_id)
            ->with('dailyChallenge');

        $data = [];
        $data['player'] = $player;
        $data['dailychallenges'] = $sort
            ? $query->orderBy($sort, $dir)->get()
            : $query->orderBy('daily_challenge', 'ASC')->get();
        $data['sort'] = $sort;
        $data['dir'] = $sort ? $dir : null;
        $data['hideNoPp'] = $hideNoPp;

        return view('playerinfo', $data);
    }

    public function post(Request $request)
    {
        if(!isset($request->all()['username'])) {
            return redirect()->route('userinfo');
        }

        return redirect()->route('userinfo', [
            'username' => $request->all()['username']
        ]);
    }
}
