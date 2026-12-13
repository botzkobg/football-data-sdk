<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class MatchSummary implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var AreaSummary
     */
    public AreaSummary $area;
    /**
     * @var CompetitionSummary
     */
    public CompetitionSummary $competition;
    /**
     * @var Season
     */
    public Season $season;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var \DateTime
     */
    public \DateTime $utcDate;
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
     * @var \DateTime
     */
    public \DateTime $lastUpdated;
    /**
     * Every field is null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) lists its participants as nulls until they are decided. Small teams (e.g. lower-league clubs in a domestic cup) can also come without a tla or crest.
     *
     * @var TeamSummary
     */
    public TeamSummary $homeTeam;
    /**
     * Every field is null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) lists its participants as nulls until they are decided. Small teams (e.g. lower-league clubs in a domestic cup) can also come without a tla or crest.
     *
     * @var TeamSummary
     */
    public TeamSummary $awayTeam;
    /**
     * @var Score
     */
    public Score $score;
    /**
     * @var OddsAvailable|OddsUnavailable|null
     */
    public $odds;
    /**
     * @var list<Referee>|null
     */
    public ?array $referees;
    public function definedProperties(): array
    {
        return ['area' => 'area', 'competition' => 'competition', 'season' => 'season', 'id' => 'id', 'utcDate' => 'utcDate', 'status' => 'status', 'matchday' => 'matchday', 'stage' => 'stage', 'group' => 'group', 'lastUpdated' => 'lastUpdated', 'homeTeam' => 'homeTeam', 'awayTeam' => 'awayTeam', 'score' => 'score', 'odds' => 'odds', 'referees' => 'referees'];
    }
}