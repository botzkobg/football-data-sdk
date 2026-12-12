<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class MatchDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var AreaSummary|null
     */
    public ?AreaSummary $area;
    /**
     * @var CompetitionSummary|null
     */
    public ?CompetitionSummary $competition;
    /**
     * @var Season|null
     */
    public ?Season $season;
    /**
     * @var int|null
     */
    public ?int $id;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $utcDate;
    /**
     * Known values: SCHEDULED, TIMED, IN_PLAY, PAUSED, EXTRA_TIME, PENALTY_SHOOTOUT, FINISHED, SUSPENDED, POSTPONED, CANCELLED, AWARDED.
     *
     * @var string|null
     */
    public ?string $status;
    /**
     * @var int|null
     */
    public ?int $matchday;
    /**
     * Known values: FINAL, THIRD_PLACE, SEMI_FINALS, QUARTER_FINALS, LAST_16, LAST_32, LAST_64, ROUND_4, ROUND_3, ROUND_2, ROUND_1, GROUP_STAGE, LEAGUE_STAGE, PRELIMINARY_ROUND, QUALIFICATION, QUALIFICATION_ROUND_1, QUALIFICATION_ROUND_2, QUALIFICATION_ROUND_3, PLAYOFF_ROUND_1, PLAYOFF_ROUND_2, PLAYOFFS, REGULAR_SEASON, CLAUSURA, APERTURA, CHAMPIONSHIP, CHAMPIONSHIP_ROUND, RELEGATION, RELEGATION_ROUND.
     *
     * @var string|null
     */
    public ?string $stage;
    /**
     * Known values: GROUP_A, GROUP_B, GROUP_C, GROUP_D, GROUP_E, GROUP_F, GROUP_G, GROUP_H, GROUP_I, GROUP_J, GROUP_K, GROUP_L.
     *
     * @var string|null
     */
    public ?string $group;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUpdated;
    /**
     * @var MatchTeam|null
     */
    public ?MatchTeam $homeTeam;
    /**
     * @var MatchTeam|null
     */
    public ?MatchTeam $awayTeam;
    /**
     * @var Score|null
     */
    public ?Score $score;
    /**
     * @var OddsAvailable|OddsUnavailable|null
     */
    public $odds;
    /**
     * @var list<Referee>|null
     */
    public ?array $referees;
    /**
     * @var string|null
     */
    public ?string $venue;
    /**
     * @var int|null
     */
    public ?int $minute;
    /**
     * @var int|null
     */
    public ?int $injuryTime;
    /**
     * @var int|null
     */
    public ?int $attendance;
    /**
     * @var list<Goal>|null
     */
    public ?array $goals;
    /**
     * @var list<Penalty>|null
     */
    public ?array $penalties;
    /**
     * @var list<Booking>|null
     */
    public ?array $bookings;
    /**
     * @var list<Substitution>|null
     */
    public ?array $substitutions;
    public function definedProperties(): array
    {
        return ['area' => 'area', 'competition' => 'competition', 'season' => 'season', 'id' => 'id', 'utcDate' => 'utcDate', 'status' => 'status', 'matchday' => 'matchday', 'stage' => 'stage', 'group' => 'group', 'lastUpdated' => 'lastUpdated', 'homeTeam' => 'homeTeam', 'awayTeam' => 'awayTeam', 'score' => 'score', 'odds' => 'odds', 'referees' => 'referees', 'venue' => 'venue', 'minute' => 'minute', 'injuryTime' => 'injuryTime', 'attendance' => 'attendance', 'goals' => 'goals', 'penalties' => 'penalties', 'bookings' => 'bookings', 'substitutions' => 'substitutions'];
    }
}