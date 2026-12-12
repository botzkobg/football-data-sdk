<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class TableRow implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $position;
    /**
     * @var TeamSummary|null
     */
    public ?TeamSummary $team;
    /**
     * @var int|null
     */
    public ?int $playedGames;
    /**
     * Comma-separated results, e.g. W,D,L; empty for HOME/AWAY tables.
     *
     * @var string|null
     */
    public ?string $form;
    /**
     * @var int|null
     */
    public ?int $won;
    /**
     * @var int|null
     */
    public ?int $draw;
    /**
     * @var int|null
     */
    public ?int $lost;
    /**
     * @var int|null
     */
    public ?int $points;
    /**
     * @var int|null
     */
    public ?int $goalsFor;
    /**
     * @var int|null
     */
    public ?int $goalsAgainst;
    /**
     * @var int|null
     */
    public ?int $goalDifference;
    public function definedProperties(): array
    {
        return ['position' => 'position', 'team' => 'team', 'playedGames' => 'playedGames', 'form' => 'form', 'won' => 'won', 'draw' => 'draw', 'lost' => 'lost', 'points' => 'points', 'goalsFor' => 'goalsFor', 'goalsAgainst' => 'goalsAgainst', 'goalDifference' => 'goalDifference'];
    }
}