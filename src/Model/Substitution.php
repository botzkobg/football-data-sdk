<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Substitution implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $minute;
    /**
     * @var TeamSummary|null
     */
    public ?TeamSummary $team;
    /**
     * @var PersonSummary|null
     */
    public ?PersonSummary $playerOut;
    /**
     * @var PersonSummary|null
     */
    public ?PersonSummary $playerIn;
    public function definedProperties(): array
    {
        return ['minute' => 'minute', 'team' => 'team', 'playerOut' => 'playerOut', 'playerIn' => 'playerIn'];
    }
}