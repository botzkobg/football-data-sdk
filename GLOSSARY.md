# football-data-sdk

A PHP client for the football-data.org v4 API: read-only access to football competitions, teams, people and matches.

## Language

### Geography and competitions

**Area**:
A geographic region (country, continent or "World") that **Competitions** and **Teams** belong to. Areas nest: each has a parent Area.
_Avoid_: Country, region

**Competition**:
A league or cup (e.g. Premier League, Champions League), identified by numeric id or short code (`PL`, `CL`).
_Avoid_: League, tournament

**Season**:
One edition of a **Competition**, bounded by a start and end date, optionally with a winning **Team**.
_Avoid_: Year, edition

**Matchday**:
A numbered round of **Matches** within a **Season**.
_Avoid_: Round, gameweek

**Stage**:
A phase of a **Season** (e.g. REGULAR_SEASON, GROUP_STAGE, FINAL) that groups **Matches**.
_Avoid_: Phase

**Standing**:
A ranked table of **Teams** for a **Stage** (and group), of type TOTAL, HOME or AWAY.
_Avoid_: League table, ranking

**Scorer**:
A **Person** ranked by goals within a **Competition** **Season**, with their **Team**, goals, assists and penalties.
_Avoid_: Top scorer, goalscorer

### Participants

**Team**:
A club or national side that plays **Matches**.
_Avoid_: Club, side

**Person**:
Any individual known to the API: player, coach or referee.
_Avoid_: Player (when meaning any individual), member

**Squad**:
The players registered to a **Team** for the current **Season**.
_Avoid_: Roster

### Matches

**Match**:
A single fixture between a home **Team** and an away **Team**, with its status, **Score** and events.
_Avoid_: Game, fixture

**Score**:
The result of a **Match**: winner, duration (REGULAR, EXTRA_TIME, PENALTY_SHOOTOUT) and the home/away goals per period.
_Avoid_: Result

**Head2Head**:
The previous **Matches** between the two **Teams** of a given **Match**, with aggregate wins, draws and losses per Team.
_Avoid_: H2H history, rivalry

### Access

**Plan**:
The subscription tier (TIER_ONE … TIER_FOUR) that gives access to a **Competition**; also the tier the calling client holds.
_Avoid_: Permission, tier, subscription
