<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetMatchHead2HeadResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GetMatchHead2HeadFilters|null
     */
    public ?GetMatchHead2HeadFilters $filters;
    /**
     * @var ResultSet|null
     */
    public ?ResultSet $resultSet;
    /**
     * @var Head2HeadAggregates|null
     */
    public ?Head2HeadAggregates $aggregates;
    /**
     * @var list<MatchSummary>|null
     */
    public ?array $matches;
    public function definedProperties(): array
    {
        return ['filters' => 'filters', 'resultSet' => 'resultSet', 'aggregates' => 'aggregates', 'matches' => 'matches'];
    }
}