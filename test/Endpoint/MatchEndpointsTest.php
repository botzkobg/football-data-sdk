<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use ScoreWiz\FootballDataSdk\Model\GetMatchHead2HeadResponse;
use ScoreWiz\FootballDataSdk\Model\ListMatchesResponse;
use ScoreWiz\FootballDataSdk\Model\MatchDetail;
use ScoreWiz\FootballDataSdk\Model\MatchStatus;
use ScoreWiz\FootballDataSdk\Model\OddsAvailable;
use ScoreWiz\FootballDataSdk\Model\OddsUnavailable;
use ScoreWiz\FootballDataSdk\Model\ScoreDuration;
use ScoreWiz\FootballDataSdk\Model\ScoreWinner;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class MatchEndpointsTest extends ApiTestCase
{
    public function testListMatches(): void
    {
        $response = $this->clientReturning('matches.json')
            ->listMatches(['dateFrom' => '2026-12-11', 'dateTo' => '2026-12-12', 'status' => 'LIVE']);

        $this->assertRequested(
            'https://api.football-data.org/v4/matches?dateFrom=2026-12-11&dateTo=2026-12-12&status=LIVE',
        );
        self::assertInstanceOf(ListMatchesResponse::class, $response);
        self::assertSame('2026-12-11', $response->filters->dateFrom);
        self::assertSame('TIER_ONE', $response->filters->permission);
        self::assertSame(6, $response->resultSet->count);
        self::assertSame(0, $response->resultSet->played);

        $match = $response->matches[0];
        self::assertSame(565888, $match->id);
        self::assertSame('DEU', $match->area->code);
        self::assertSame('BL1', $match->competition->code);
        self::assertSame(2522, $match->season->id);
        self::assertSame(MatchStatus::Timed, $match->status);
        self::assertSame(13, $match->matchday);
        self::assertNull($match->group);
        self::assertSame('Hamburger SV', $match->homeTeam->name);
        self::assertSame('S04', $match->awayTeam->tla);
        self::assertSame(ScoreDuration::Regular, $match->score->duration);
        self::assertNull($match->score->halfTime->home);
        self::assertSame('REFEREE', $match->referees[0]->type);

        self::assertSame([], $response->matches[1]->referees);
    }

    public function testGetMatch(): void
    {
        $match = $this->clientReturning('match.json')->getMatch(541000);

        $this->assertRequested('https://api.football-data.org/v4/matches/541000');
        self::assertInstanceOf(MatchDetail::class, $match);
        self::assertSame('ELC', $match->competition->code);
        self::assertSame('2026-01-01T12:30:00+00:00', $match->utcDate->format(DATE_ATOM));
        self::assertNull($match->venue);
        self::assertSame('Wrexham AFC', $match->awayTeam->name);
        self::assertSame(ScoreWinner::AwayTeam, $match->score->winner);
        self::assertSame(2, $match->score->fullTime->away);
        self::assertInstanceOf(OddsUnavailable::class, $match->odds);
        self::assertSame('Activate Odds-Package in User-Panel to retrieve odds.', $match->odds->msg);
    }

    /**
     * The paid-plan detail (lineups, goals, odds, ...) is only documented, never seen live:
     * this fixture is the sample from https://docs.football-data.org/general/v4/match.html.
     */
    public function testGetMatchWithPaidPlanDetailFromTheDocsSample(): void
    {
        $match = $this->clientReturning('match_paid_docs.json')->getMatch(330299);

        $this->assertRequested('https://api.football-data.org/v4/matches/330299');
        self::assertSame(90, $match->minute);
        self::assertSame(7, $match->injuryTime);
        self::assertSame(16871, $match->attendance);
        self::assertSame("Stade de l'Aube", $match->venue);

        self::assertInstanceOf(OddsAvailable::class, $match->odds);
        self::assertSame(4.25, $match->odds->homeWin);

        $home = $match->homeTeam;
        self::assertSame('Bruno Irles', $home->coach->name);
        self::assertSame('3-4-1-2', $home->formation);
        self::assertNull($home->leagueRank);
        self::assertCount(11, $home->lineup);
        self::assertSame(30, $home->lineup[0]->shirtNumber);
        self::assertSame('Goalkeeper', $home->bench[0]->position);
        self::assertSame(41, $home->statistics->ballPossession);
        self::assertNull($match->awayTeam->lineup[10]->position);

        self::assertSame('PENALTY', $match->goals[0]->type);
        self::assertNull($match->goals[0]->assist);
        self::assertSame('Youssouf Koné', $match->goals[1]->assist->name);
        self::assertSame(1, $match->goals[1]->score->home);

        self::assertTrue($match->penalties[0]->scored);
        self::assertNull($match->penalties[0]->team->id);

        self::assertSame('YELLOW', $match->bookings[0]->card);
        self::assertSame('Valentin Rongier', $match->bookings[0]->player->name);
        self::assertNotEmpty($match->substitutions);
        self::assertNotNull($match->substitutions[0]->playerIn->name);
    }

    public function testGetMatchHead2Head(): void
    {
        $response = $this->clientReturning('head2head.json')->getMatchHead2Head(562006, ['limit' => 15]);

        $this->assertRequested('https://api.football-data.org/v4/matches/562006/head2head?limit=15');
        self::assertInstanceOf(GetMatchHead2HeadResponse::class, $response);
        // The live API echoes this limit as the string "15"; PHP coerces it into the integer property.
        self::assertSame(15, $response->filters->limit);
        self::assertSame(0, $response->resultSet->count);
        // An empty result set omits played: absent fields stay uninitialized, so read them with isset() or ??.
        self::assertFalse(isset($response->resultSet->played));
        self::assertNull($response->resultSet->played ?? null);
        self::assertSame([], $response->matches);

        $aggregates = $response->aggregates;
        self::assertSame(4, $aggregates->numberOfMatches);
        self::assertSame(7, $aggregates->totalGoals);
        self::assertSame('Bolton Wanderers FC', $aggregates->homeTeam->name);
        self::assertSame(2, $aggregates->homeTeam->draws);
        self::assertSame(0, $aggregates->awayTeam->wins);
    }
}
