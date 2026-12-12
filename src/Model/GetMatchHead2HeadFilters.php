<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetMatchHead2HeadFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $limit;
    /**
     * @var string|null
     */
    public ?string $permission;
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
    public ?string $competitions;
    public function definedProperties(): array
    {
        return ['limit' => 'limit', 'permission' => 'permission', 'dateFrom' => 'dateFrom', 'dateTo' => 'dateTo', 'competitions' => 'competitions'];
    }
}