<x-leaderboard-table
    title="Average accuracy Leaderboard"
    description="The average accuracy across all daily challenges. Your average accuracy will be lower if you missed a daily challenge."
    column-label="Average accuracy"
    value-key="average_accuracy"
    :decimals="3"
    :leaderboard="$leaderboard"
/>
