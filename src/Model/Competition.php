<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Competition implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var AreaSummary
     */
    public AreaSummary $area;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var CompetitionType
     */
    public CompetitionType $type;
    /**
     * @var string|null
     */
    public ?string $emblem;
    /**
     * @var CompetitionPlan|null
     */
    public ?CompetitionPlan $plan;
    /**
     * @var Season|null
     */
    public ?Season $currentSeason;
    /**
     * @var int
     */
    public int $numberOfAvailableSeasons;
    /**
     * @var list<Season>
     */
    public array $seasons;
    /**
     * @var \DateTime
     */
    public \DateTime $lastUpdated;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'area' => 'area', 'name' => 'name', 'code' => 'code', 'type' => 'type', 'emblem' => 'emblem', 'plan' => 'plan', 'currentSeason' => 'currentSeason', 'numberOfAvailableSeasons' => 'numberOfAvailableSeasons', 'seasons' => 'seasons', 'lastUpdated' => 'lastUpdated'];
    }
}