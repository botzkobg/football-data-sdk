<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListAreasResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var ListAreasFilters|null
     */
    public ?ListAreasFilters $filters;
    /**
     * @var list<Area>|null
     */
    public ?array $areas;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'filters' => 'filters', 'areas' => 'areas'];
    }
}