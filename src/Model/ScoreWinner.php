<?php

namespace ScoreWiz\FootballDataSdk\Model;

enum ScoreWinner : string
{
    case HomeTeam = 'HOME_TEAM';
    case AwayTeam = 'AWAY_TEAM';
    case Draw = 'DRAW';
}