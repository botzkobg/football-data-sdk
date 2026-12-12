<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Booking implements AdditionalPropertiesInterface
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
    public ?PersonSummary $player;
    /**
     * Known values: YELLOW, YELLOW_RED, RED.
     *
     * @var string|null
     */
    public ?string $card;
    public function definedProperties(): array
    {
        return ['minute' => 'minute', 'team' => 'team', 'player' => 'player', 'card' => 'card'];
    }
}