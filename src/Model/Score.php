<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Score implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ScoreWinner|null
     */
    public ?ScoreWinner $winner;
    /**
     * @var ScoreDuration
     */
    public ScoreDuration $duration;
    /**
     * @var ScoreLine
     */
    public ScoreLine $fullTime;
    /**
     * @var ScoreLine
     */
    public ScoreLine $halfTime;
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