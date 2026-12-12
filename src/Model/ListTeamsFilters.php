<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListTeamsFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $limit;
    /**
     * @var int|null
     */
    public ?int $offset;
    /**
     * @var string|null
     */
    public ?string $permission;
    public function definedProperties(): array
    {
        return ['limit' => 'limit', 'offset' => 'offset', 'permission' => 'permission'];
    }
}