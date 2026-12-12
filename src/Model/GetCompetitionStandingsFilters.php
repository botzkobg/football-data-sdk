<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionStandingsFilters implements AdditionalPropertiesInterface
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
    public ?string $date;
    public function definedProperties(): array
    {
        return ['season' => 'season', 'matchday' => 'matchday', 'date' => 'date'];
    }
}