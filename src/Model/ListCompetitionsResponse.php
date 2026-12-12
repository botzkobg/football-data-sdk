<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListCompetitionsResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var ListCompetitionsFilters|null
     */
    public ?ListCompetitionsFilters $filters;
    /**
     * @var list<Competition>|null
     */
    public ?array $competitions;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'filters' => 'filters', 'competitions' => 'competitions'];
    }
}