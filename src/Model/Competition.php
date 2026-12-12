<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Competition implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $id;
    /**
     * @var AreaSummary|null
     */
    public ?AreaSummary $area;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * Known values: LEAGUE, LEAGUE_CUP, CUP, PLAYOFFS.
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * @var string|null
     */
    public ?string $emblem;
    /**
     * Known values: TIER_ONE, TIER_TWO, TIER_THREE, TIER_FOUR.
     *
     * @var string|null
     */
    public ?string $plan;
    /**
     * @var Season|null
     */
    public ?Season $currentSeason;
    /**
     * @var int|null
     */
    public ?int $numberOfAvailableSeasons;
    /**
     * @var list<Season>|null
     */
    public ?array $seasons;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUpdated;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'area' => 'area', 'name' => 'name', 'code' => 'code', 'type' => 'type', 'emblem' => 'emblem', 'plan' => 'plan', 'currentSeason' => 'currentSeason', 'numberOfAvailableSeasons' => 'numberOfAvailableSeasons', 'seasons' => 'seasons', 'lastUpdated' => 'lastUpdated'];
    }
}