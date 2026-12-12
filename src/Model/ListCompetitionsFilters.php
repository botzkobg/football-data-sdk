<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListCompetitionsFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $client;
    /**
     * Coma separated list of area IDs
     *
     * @var string|null
     */
    public ?string $areas;
    public function definedProperties(): array
    {
        return ['client' => 'client', 'areas' => 'areas'];
    }
}