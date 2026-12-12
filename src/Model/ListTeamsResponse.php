<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListTeamsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var ListTeamsFilters|null
     */
    public ?ListTeamsFilters $filters;
    /**
     * @var list<Team>|null
     */
    public ?array $teams;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'filters' => 'filters', 'teams' => 'teams'];
    }
}