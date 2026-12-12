<?php

namespace ScoreWiz\FootballDataSdk\Model;

enum ScoreDuration : string
{
    case Regular = 'REGULAR';
    case ExtraTime = 'EXTRA_TIME';
    case PenaltyShootout = 'PENALTY_SHOOTOUT';
}