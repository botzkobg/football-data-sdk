<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ListMatchesFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $dateFrom;
    /**
     * @var string|null
     */
    public ?string $dateTo;
    /**
     * @var string|null
     */
    public ?string $permission;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $ids;
    /**
     * @var string|null
     */
    public ?string $date;
    /**
     * @var string|null
     */
    public ?string $competitions;
    public function definedProperties(): array
    {
        return ['dateFrom' => 'dateFrom', 'dateTo' => 'dateTo', 'permission' => 'permission', 'status' => 'status', 'ids' => 'ids', 'date' => 'date', 'competitions' => 'competitions'];
    }
}