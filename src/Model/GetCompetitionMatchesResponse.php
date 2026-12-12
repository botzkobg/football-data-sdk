<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionMatchesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GetCompetitionMatchesFilters|null
     */
    public ?GetCompetitionMatchesFilters $filters;
    /**
     * @var ResultSet|null
     */
    public ?ResultSet $resultSet;
    /**
     * @var CompetitionSummary|null
     */
    public ?CompetitionSummary $competition;
    /**
     * @var list<MatchSummary>|null
     */
    public ?array $matches;
    public function definedProperties(): array
    {
        return ['filters' => 'filters', 'resultSet' => 'resultSet', 'competition' => 'competition', 'matches' => 'matches'];
    }
}