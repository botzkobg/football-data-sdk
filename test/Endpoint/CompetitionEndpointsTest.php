<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use ScoreWiz\FootballDataSdk\Model\Competition;
use ScoreWiz\FootballDataSdk\Model\CompetitionPlan;
use ScoreWiz\FootballDataSdk\Model\CompetitionType;
use ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse;
use ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse;
use ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse;
use ScoreWiz\FootballDataSdk\Model\GetCompetitionTeamsResponse;
use ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse;
use ScoreWiz\FootballDataSdk\Model\MatchStatus;
use ScoreWiz\FootballDataSdk\Model\OddsUnavailable;
use ScoreWiz\FootballDataSdk\Model\ScoreWinner;
use ScoreWiz\FootballDataSdk\Model\Stage;
use ScoreWiz\FootballDataSdk\Model\Team;
use ScoreWiz\FootballDataSdk\Model\TeamSummary;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class CompetitionEndpointsTest extends ApiTestCase
{
    public function testListCompetitions(): void
    {
        $response = $this->clientReturning('competitions.json')->listCompetitions(['areas' => '2077,2267']);

        $this->assertRequested('https://api.football-data.org/v4/competitions?areas=2077%2C2267');
        self::assertInstanceOf(ListCompetitionsResponse::class, $response);
        self::assertSame(13, $response->count);
        self::assertSame('Terry', $response->filters->client);

        $brasileirao = $response->competitions[0];
        self::assertSame('BSA', $brasileirao->code);
        self::assertSame(CompetitionType::League, $brasileirao->type);
        self::assertSame(CompetitionPlan::TierOne, $brasileirao->plan);
        self::assertSame(10, $brasileirao->numberOfAvailableSeasons);
        self::assertSame('2026-01-28', $brasileirao->currentSeason->startDate->format('Y-m-d'));
        self::assertNull($brasileirao->currentSeason->winner);

        $euro = $response->competitions[1];
        self::assertInstanceOf(TeamSummary::class, $euro->currentSeason->winner);
        self::assertSame('Spain', $euro->currentSeason->winner->name);

        self::assertSame(CompetitionPlan::TierFour, $response->competitions[2]->plan);
        self::assertNull($response->competitions[3]->area->flag);
    }

    public function testGetCompetition(): void
    {
        $competition = $this->clientReturning('competition.json')->getCompetition('PL');

        $this->assertRequested('https://api.football-data.org/v4/competitions/PL');
        self::assertInstanceOf(Competition::class, $competition);
        self::assertSame(2021, $competition->id);
        self::assertSame('ENG', $competition->area->code);
        self::assertSame(15, $competition->currentSeason->currentMatchday);
        self::assertSame('2026-08-10T07:41:50+00:00', $competition->lastUpdated->format(DATE_ATOM));

        self::assertCount(4, $competition->seasons);
        self::assertSame('Manchester City FC', $competition->seasons[1]->winner->name);
        self::assertNull($competition->seasons[2]->currentMatchday);
        self::assertNull($competition->seasons[3]->winner);
    }

    public function testGetCompetitionStandings(): void
    {
        $response = $this->clientReturning('standings.json')
            ->getCompetitionStandings('PL', ['season' => 2026, 'matchday' => 3]);

        $this->assertRequested('https://api.football-data.org/v4/competitions/PL/standings?season=2026&matchday=3');
        self::assertInstanceOf(GetCompetitionStandingsResponse::class, $response);
        self::assertSame('2026', $response->filters->season);
        self::assertSame('3', $response->filters->matchday);

        self::assertSame(
            ['TOTAL', 'HOME', 'AWAY'],
            array_map(static fn ($standing) => $standing->type, $response->standings),
        );

        $total = $response->standings[0];
        self::assertSame(Stage::RegularSeason, $total->stage);
        self::assertNull($total->group);

        $leader = $total->table[0];
        self::assertSame(1, $leader->position);
        self::assertSame('MCI', $leader->team->tla);
        self::assertSame('W,W,W', $leader->form);
        self::assertSame(9, $leader->points);
        self::assertSame(-5, $total->table[1]->goalDifference);

        self::assertSame('', $response->standings[1]->table[0]->form);
    }

    public function testGetCompetitionMatches(): void
    {
        $response = $this->clientReturning('competition_matches.json')
            ->getCompetitionMatches('PL', ['season' => 2026, 'matchday' => 1, 'status' => 'FINISHED']);

        $this->assertRequested(
            'https://api.football-data.org/v4/competitions/PL/matches?season=2026&matchday=1&status=FINISHED',
        );
        self::assertInstanceOf(GetCompetitionMatchesResponse::class, $response);
        self::assertSame(10, $response->resultSet->count);
        self::assertSame(10, $response->resultSet->played);
        self::assertSame('2026-08-24', $response->resultSet->last->format('Y-m-d'));

        $match = $response->matches[0];
        self::assertSame(560542, $match->id);
        self::assertSame('2026-08-21T19:00:00+00:00', $match->utcDate->format(DATE_ATOM));
        self::assertSame(MatchStatus::Finished, $match->status);
        self::assertSame('Arsenal FC', $match->homeTeam->name);
        self::assertSame(ScoreWinner::HomeTeam, $match->score->winner);
        self::assertSame(3, $match->score->fullTime->home);
        self::assertSame(0, $match->score->halfTime->away);
        self::assertInstanceOf(OddsUnavailable::class, $match->odds);
        self::assertSame('Thomas Bramall', $match->referees[0]->name);

        self::assertSame(ScoreWinner::AwayTeam, $response->matches[1]->score->winner);
    }

    public function testGetCompetitionMatchesInTheChampionsLeagueStage(): void
    {
        $response = $this->clientReturning('competition_matches_cl.json')
            ->getCompetitionMatches('CL', ['matchday' => 1, 'stage' => 'LEAGUE_STAGE']);

        $this->assertRequested('https://api.football-data.org/v4/competitions/CL/matches?matchday=1&stage=LEAGUE_STAGE');
        self::assertSame(CompetitionType::Cup, $response->competition->type);
        self::assertSame(Stage::LeagueStage, $response->matches[0]->stage);
    }

    public function testGetCompetitionTeams(): void
    {
        $response = $this->clientReturning('competition_teams.json')->getCompetitionTeams('PL', ['season' => 2026]);

        $this->assertRequested('https://api.football-data.org/v4/competitions/PL/teams?season=2026');
        self::assertInstanceOf(GetCompetitionTeamsResponse::class, $response);
        self::assertSame(20, $response->count);
        self::assertSame('2026', $response->filters->season);

        $arsenal = $response->teams[0];
        self::assertSame('Emirates Stadium', $arsenal->venue);
        self::assertSame(1886, $arsenal->founded);
        self::assertSame(['PL', 'FLC', 'CL'], array_map(static fn ($c) => $c->code, $arsenal->runningCompetitions));
        self::assertSame('', $arsenal->coach->firstName);
        self::assertSame('1982-03-26', $arsenal->coach->dateOfBirth->format('Y-m-d'));
        self::assertNull($arsenal->coach->contract->start);
        self::assertSame('Goalkeeper', $arsenal->squad[0]->position);
        self::assertNull($arsenal->squad[1]->position);
        self::assertSame([], $arsenal->staff);

        $liverpool = $response->teams[1];
        self::assertNull($liverpool->coach->firstName);
        self::assertNull($liverpool->coach->lastName);
        self::assertSame('Andoni Iraola', $liverpool->coach->name);
    }

    public function testGetCompetitionScorers(): void
    {
        $response = $this->clientReturning('scorers.json')->getCompetitionScorers('PL', ['limit' => 10]);

        $this->assertRequested('https://api.football-data.org/v4/competitions/PL/scorers?limit=10');
        self::assertInstanceOf(GetCompetitionScorersResponse::class, $response);
        self::assertSame(10, $response->filters->limit);

        $haaland = $response->scorers[0];
        self::assertSame('Erling Haaland', $haaland->player->name);
        self::assertSame('Offence', $haaland->player->section);
        self::assertNull($haaland->player->position);
        self::assertNull($haaland->player->shirtNumber);
        self::assertSame('Etihad Stadium', $haaland->team->venue);
        self::assertSame(14, $haaland->playedMatches);
        self::assertSame(12, $haaland->goals);
        self::assertNull($haaland->assists);
        self::assertSame(1, $haaland->penalties);

        self::assertNull($response->scorers[1]->penalties);
    }
}
