<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetPersonMatchesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GetPersonMatchesFilters|null
     */
    public ?GetPersonMatchesFilters $filters;
    /**
     * @var ResultSet|null
     */
    public ?ResultSet $resultSet;
    /**
     * @var PersonMatchAggregations|string|null
     */
    public $aggregations;
    /**
     * @var Person|null
     */
    public ?Person $person;
    /**
     * @var list<MatchSummary>|null
     */
    public ?array $matches;
    public function definedProperties(): array
    {
        return ['filters' => 'filters', 'resultSet' => 'resultSet', 'aggregations' => 'aggregations', 'person' => 'person', 'matches' => 'matches'];
    }
}