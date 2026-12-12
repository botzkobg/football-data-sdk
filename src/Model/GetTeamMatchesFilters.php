<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetTeamMatchesFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $competitions;
    /**
     * @var string|null
     */
    public ?string $permission;
    /**
     * @var int|null
     */
    public ?int $limit;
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
    public ?string $season;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $venue;
    public function definedProperties(): array
    {
        return ['competitions' => 'competitions', 'permission' => 'permission', 'limit' => 'limit', 'dateFrom' => 'dateFrom', 'dateTo' => 'dateTo', 'season' => 'season', 'status' => 'status', 'venue' => 'venue'];
    }
}