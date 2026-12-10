<x-leaderboard-table
    title="Average placement Leaderboard"
    description="The average placement across all daily challenges. Only players who played every daily challenge are currently included."
    column-label="Average placement"
    value-key="average_placement"
    :decimals="2"
    :leaderboard="$leaderboard"
/>
