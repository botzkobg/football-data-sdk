<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionScorersFilters implements AdditionalPropertiesInterface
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
     * @var int|null
     */
    public ?int $limit;
    public function definedProperties(): array
    {
        return ['season' => 'season', 'matchday' => 'matchday', 'limit' => 'limit'];
    }
}