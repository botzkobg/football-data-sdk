<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class PersonMatchAggregations implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $matchesOnPitch;
    /**
     * @var int|null
     */
    public ?int $startingXI;
    /**
     * @var int|null
     */
    public ?int $minutesPlayed;
    /**
     * @var int|null
     */
    public ?int $goals;
    /**
     * @var int|null
     */
    public ?int $ownGoals;
    /**
     * @var int|null
     */
    public ?int $assists;
    /**
     * @var int|null
     */
    public ?int $penalties;
    /**
     * @var int|null
     */
    public ?int $subbedOut;
    /**
     * @var int|null
     */
    public ?int $subbedIn;
    /**
     * @var int|null
     */
    public ?int $yellowCards;
    /**
     * @var int|null
     */
    public ?int $yellowRedCards;
    /**
     * @var int|null
     */
    public ?int $redCards;
    public function definedProperties(): array
    {
        return ['matchesOnPitch' => 'matchesOnPitch', 'startingXI' => 'startingXI', 'minutesPlayed' => 'minutesPlayed', 'goals' => 'goals', 'ownGoals' => 'ownGoals', 'assists' => 'assists', 'penalties' => 'penalties', 'subbedOut' => 'subbedOut', 'subbedIn' => 'subbedIn', 'yellowCards' => 'yellowCards', 'yellowRedCards' => 'yellowRedCards', 'redCards' => 'redCards'];
    }
}