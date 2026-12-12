<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class MatchTeamStatistics implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $cornerKicks;
    /**
     * @var int|null
     */
    public ?int $freeKicks;
    /**
     * @var int|null
     */
    public ?int $goalKicks;
    /**
     * @var int|null
     */
    public ?int $offsides;
    /**
     * @var int|null
     */
    public ?int $fouls;
    /**
     * @var int|null
     */
    public ?int $ballPossession;
    /**
     * @var int|null
     */
    public ?int $saves;
    /**
     * @var int|null
     */
    public ?int $throwIns;
    /**
     * @var int|null
     */
    public ?int $shots;
    /**
     * @var int|null
     */
    public ?int $shotsOnGoal;
    /**
     * @var int|null
     */
    public ?int $shotsOffGoal;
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
        return ['cornerKicks' => 'corner_kicks', 'freeKicks' => 'free_kicks', 'goalKicks' => 'goal_kicks', 'offsides' => 'offsides', 'fouls' => 'fouls', 'ballPossession' => 'ball_possession', 'saves' => 'saves', 'throwIns' => 'throw_ins', 'shots' => 'shots', 'shotsOnGoal' => 'shots_on_goal', 'shotsOffGoal' => 'shots_off_goal', 'yellowCards' => 'yellow_cards', 'yellowRedCards' => 'yellow_red_cards', 'redCards' => 'red_cards'];
    }
}