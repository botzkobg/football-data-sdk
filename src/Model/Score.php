<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Score implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Known values: HOME_TEAM, AWAY_TEAM, DRAW.
     *
     * @var string|null
     */
    public ?string $winner;
    /**
     * Known values: REGULAR, EXTRA_TIME, PENALTY_SHOOTOUT.
     *
     * @var string|null
     */
    public ?string $duration;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $fullTime;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $halfTime;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $regularTime;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $extraTime;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $penalties;
    public function definedProperties(): array
    {
        return ['winner' => 'winner', 'duration' => 'duration', 'fullTime' => 'fullTime', 'halfTime' => 'halfTime', 'regularTime' => 'regularTime', 'extraTime' => 'extraTime', 'penalties' => 'penalties'];
    }
}