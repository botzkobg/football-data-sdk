<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Head2HeadAggregates implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $numberOfMatches;
    /**
     * @var int|null
     */
    public ?int $totalGoals;
    /**
     * @var Head2HeadTeamAggregate|null
     */
    public ?Head2HeadTeamAggregate $homeTeam;
    /**
     * @var Head2HeadTeamAggregate|null
     */
    public ?Head2HeadTeamAggregate $awayTeam;
    public function definedProperties(): array
    {
        return ['numberOfMatches' => 'numberOfMatches', 'totalGoals' => 'totalGoals', 'homeTeam' => 'homeTeam', 'awayTeam' => 'awayTeam'];
    }
}