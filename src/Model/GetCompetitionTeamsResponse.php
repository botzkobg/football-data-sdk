<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionTeamsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var GetCompetitionTeamsFilters|null
     */
    public ?GetCompetitionTeamsFilters $filters;
    /**
     * @var CompetitionSummary|null
     */
    public ?CompetitionSummary $competition;
    /**
     * @var Season|null
     */
    public ?Season $season;
    /**
     * @var list<Team>|null
     */
    public ?array $teams;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'filters' => 'filters', 'competition' => 'competition', 'season' => 'season', 'teams' => 'teams'];
    }
}