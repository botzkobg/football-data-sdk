<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetTeamMatchesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GetTeamMatchesFilters|null
     */
    public ?GetTeamMatchesFilters $filters;
    /**
     * @var ResultSet|null
     */
    public ?ResultSet $resultSet;
    /**
     * @var list<MatchSummary>|null
     */
    public ?array $matches;
    public function definedProperties(): array
    {
        return ['filters' => 'filters', 'resultSet' => 'resultSet', 'matches' => 'matches'];
    }
}