<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionStandingsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GetCompetitionStandingsFilters|null
     */
    public ?GetCompetitionStandingsFilters $filters;
    /**
     * @var AreaSummary|null
     */
    public ?AreaSummary $area;
    /**
     * @var CompetitionSummary|null
     */
    public ?CompetitionSummary $competition;
    /**
     * @var Season|null
     */
    public ?Season $season;
    /**
     * @var list<Standing>|null
     */
    public ?array $standings;
    public function definedProperties(): array
    {
        return ['filters' => 'filters', 'area' => 'area', 'competition' => 'competition', 'season' => 'season', 'standings' => 'standings'];
    }
}