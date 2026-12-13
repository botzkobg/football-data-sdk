<?php

namespace ScoreWiz\FootballDataSdk\Model;

enum CompetitionType : string
{
    case League = 'LEAGUE';
    case LeagueCup = 'LEAGUE_CUP';
    case Cup = 'CUP';
    case Playoffs = 'PLAYOFFS';
    case SuperCup = 'SUPER_CUP';
}