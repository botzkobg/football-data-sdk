<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetPersonMatchesFilters implements AdditionalPropertiesInterface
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
    public ?string $competitions;
    /**
     * @var string|null
     */
    public ?string $permission;
    /**
     * @var string|null
     */
    public ?string $lineup;
    /**
     * @var string|null
     */
    public ?string $e;
    /**
     * @var string|null
     */
    public ?string $dateFrom;
    /**
     * @var string|null
     */
    public ?string $dateTo;
    public function definedProperties(): array
    {
        return ['limit' => 'limit', 'offset' => 'offset', 'competitions' => 'competitions', 'permission' => 'permission', 'lineup' => 'lineup', 'e' => 'e', 'dateFrom' => 'dateFrom', 'dateTo' => 'dateTo'];
    }
}