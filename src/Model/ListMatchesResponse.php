<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListMatchesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ListMatchesFilters|null
     */
    public ?ListMatchesFilters $filters;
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