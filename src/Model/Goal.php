<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Goal implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $minute;
    /**
     * @var int|null
     */
    public ?int $injuryTime;
    /**
     * Known values: REGULAR, OWN, PENALTY.
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * @var TeamSummary|null
     */
    public ?TeamSummary $team;
    /**
     * @var PersonSummary|null
     */
    public ?PersonSummary $scorer;
    /**
     * @var PersonSummary|null
     */
    public ?PersonSummary $assist;
    /**
     * @var ScoreLine|null
     */
    public ?ScoreLine $score;
    public function definedProperties(): array
    {
        return ['minute' => 'minute', 'injuryTime' => 'injuryTime', 'type' => 'type', 'team' => 'team', 'scorer' => 'scorer', 'assist' => 'assist', 'score' => 'score'];
    }
}