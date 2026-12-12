<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Penalty implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PersonSummary|null
     */
    public ?PersonSummary $player;
    /**
     * @var TeamShort|null
     */
    public ?TeamShort $team;
    /**
     * @var bool|null
     */
    public ?bool $scored;
    public function definedProperties(): array
    {
        return ['player' => 'player', 'team' => 'team', 'scored' => 'scored'];
    }
}