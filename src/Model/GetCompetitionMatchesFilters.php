<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionMatchesFilters implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $season;
    /**
     * @var string|null
     */
    public ?string $matchday;
    /**
     * @var string|null
     */
    public ?string $status;
    /**
     * @var string|null
     */
    public ?string $stage;
    /**
     * @var string|null
     */
    public ?string $group;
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
        return ['season' => 'season', 'matchday' => 'matchday', 'status' => 'status', 'stage' => 'stage', 'group' => 'group', 'dateFrom' => 'dateFrom', 'dateTo' => 'dateTo'];
    }
}