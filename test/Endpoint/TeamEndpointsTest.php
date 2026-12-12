<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse;
use ScoreWiz\FootballDataSdk\Model\ListTeamsResponse;
use ScoreWiz\FootballDataSdk\Model\MatchStatus;
use ScoreWiz\FootballDataSdk\Model\ScoreWinner;
use ScoreWiz\FootballDataSdk\Model\Team;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class TeamEndpointsTest extends ApiTestCase
{
    public function testListTeams(): void
    {
        $response = $this->clientReturning('teams.json')->listTeams(['limit' => 2, 'offset' => 0]);

        $this->assertRequested('https://api.football-data.org/v4/teams?limit=2&offset=0');
        self::assertInstanceOf(ListTeamsResponse::class, $response);
        self::assertSame(2, $response->count);
        self::assertSame(2, $response->filters->limit);
        self::assertSame(0, $response->filters->offset);
        self::assertSame('TIER_ONE', $response->filters->permission);

        $koeln = $response->teams[0];
        self::assertSame('1. FC Köln', $koeln->name);
        self::assertSame('KOE', $koeln->tla);
        self::assertSame(1948, $koeln->founded);
        self::assertSame('2022-02-25T16:49:46+00:00', $koeln->lastUpdated->format(DATE_ATOM));
    }

    public function testGetTeam(): void
    {
        $team = $this->clientReturning('team.json')->getTeam(90);

        $this->assertRequested('https://api.football-data.org/v4/teams/90');
        self::assertInstanceOf(Team::class, $team);
        self::assertSame('Real Betis Balompié', $team->name);
        self::assertSame('ESP', $team->area->code);
        self::assertNull($team->runningCompetitions[2]->emblem);
        self::assertSame('Manuel Pellegrini', $team->coach->name);
        self::assertSame('Chile', $team->coach->nationality);
        self::assertCount(2, $team->squad);
        self::assertSame('Isco', $team->squad[1]->name);
        self::assertSame('1992-04-21', $team->squad[1]->dateOfBirth->format('Y-m-d'));
    }

    public function testGetTeamMatches(): void
    {
        $response = $this->clientReturning('team_matches.json')
            ->getTeamMatches(19, ['competitions' => 'BL1', 'venue' => 'AWAY', 'limit' => 100]);

        $this->assertRequested('https://api.football-data.org/v4/teams/19/matches?competitions=BL1&venue=AWAY&limit=100');
        self::assertInstanceOf(GetTeamMatchesResponse::class, $response);
        self::assertSame('BL1', $response->filters->competitions);
        self::assertSame(100, $response->filters->limit);

        $resultSet = $response->resultSet;
        self::assertSame(34, $resultSet->count);
        self::assertSame(12, $resultSet->played);
        self::assertSame(6, $resultSet->wins);
        self::assertSame(26, $resultSet->draws);
        self::assertSame(3, $resultSet->losses);

        self::assertSame(ScoreWinner::Draw, $response->matches[0]->score->winner);

        $upcoming = $response->matches[1];
        self::assertSame(MatchStatus::Timed, $upcoming->status);
        self::assertNull($upcoming->score->winner);
        self::assertNull($upcoming->score->fullTime->home);
        self::assertSame([], $upcoming->referees);
    }
}
