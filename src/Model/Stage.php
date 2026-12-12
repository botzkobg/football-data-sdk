<?php

namespace ScoreWiz\FootballDataSdk\Model;

enum Stage : string
{
    case Final = 'FINAL';
    case ThirdPlace = 'THIRD_PLACE';
    case SemiFinals = 'SEMI_FINALS';
    case QuarterFinals = 'QUARTER_FINALS';
    case Last16 = 'LAST_16';
    case Last32 = 'LAST_32';
    case Last64 = 'LAST_64';
    case Round4 = 'ROUND_4';
    case Round3 = 'ROUND_3';
    case Round2 = 'ROUND_2';
    case Round1 = 'ROUND_1';
    case GroupStage = 'GROUP_STAGE';
    case LeagueStage = 'LEAGUE_STAGE';
    case PreliminaryRound = 'PRELIMINARY_ROUND';
    case Qualification = 'QUALIFICATION';
    case QualificationRound1 = 'QUALIFICATION_ROUND_1';
    case QualificationRound2 = 'QUALIFICATION_ROUND_2';
    case QualificationRound3 = 'QUALIFICATION_ROUND_3';
    case PlayoffRound1 = 'PLAYOFF_ROUND_1';
    case PlayoffRound2 = 'PLAYOFF_ROUND_2';
    case Playoffs = 'PLAYOFFS';
    case RegularSeason = 'REGULAR_SEASON';
    case Clausura = 'CLAUSURA';
    case Apertura = 'APERTURA';
    case Championship = 'CHAMPIONSHIP';
    case ChampionshipRound = 'CHAMPIONSHIP_ROUND';
    case Relegation = 'RELEGATION';
    case RelegationRound = 'RELEGATION_ROUND';
}