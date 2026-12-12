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
     * @var MatchStatus
     */
    public MatchStatus $status;
    /**
     * @var int|null
     */
    public ?int $matchday;
    /**
     * @var Stage
     */
    public Stage $stage;
    /**
     * @var Group|null
     */
    public ?Group $group;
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