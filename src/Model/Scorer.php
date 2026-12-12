<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Scorer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Person|null
     */
    public ?Person $player;
    /**
     * @var Team|null
     */
    public ?Team $team;
    /**
     * @var int|null
     */
    public ?int $playedMatches;
    /**
     * @var int|null
     */
    public ?int $goals;
    /**
     * @var int|null
     */
    public ?int $assists;
    /**
     * @var int|null
     */
    public ?int $penalties;
    public function definedProperties(): array
    {
        return ['player' => 'player', 'team' => 'team', 'playedMatches' => 'playedMatches', 'goals' => 'goals', 'assists' => 'assists', 'penalties' => 'penalties'];
    }
}