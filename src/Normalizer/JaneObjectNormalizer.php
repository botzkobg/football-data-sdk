<?php

namespace ScoreWiz\FootballDataSdk\Normalizer;

use ScoreWiz\FootballDataSdk\Runtime\Normalizer\CheckArray;
use ScoreWiz\FootballDataSdk\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    protected $normalizers = [
        
        \ScoreWiz\FootballDataSdk\Model\Error::class => \ScoreWiz\FootballDataSdk\Normalizer\ErrorNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\AreaSummary::class => \ScoreWiz\FootballDataSdk\Normalizer\AreaSummaryNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Area::class => \ScoreWiz\FootballDataSdk\Normalizer\AreaNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class => \ScoreWiz\FootballDataSdk\Normalizer\CompetitionSummaryNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Season::class => \ScoreWiz\FootballDataSdk\Normalizer\SeasonNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Competition::class => \ScoreWiz\FootballDataSdk\Normalizer\CompetitionNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Contract::class => \ScoreWiz\FootballDataSdk\Normalizer\ContractNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\TeamShort::class => \ScoreWiz\FootballDataSdk\Normalizer\TeamShortNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\TeamSummary::class => \ScoreWiz\FootballDataSdk\Normalizer\TeamSummaryNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Team::class => \ScoreWiz\FootballDataSdk\Normalizer\TeamNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\PersonSummary::class => \ScoreWiz\FootballDataSdk\Normalizer\PersonSummaryNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Person::class => \ScoreWiz\FootballDataSdk\Normalizer\PersonNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Referee::class => \ScoreWiz\FootballDataSdk\Normalizer\RefereeNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ScoreLine::class => \ScoreWiz\FootballDataSdk\Normalizer\ScoreLineNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Score::class => \ScoreWiz\FootballDataSdk\Normalizer\ScoreNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\OddsAvailable::class => \ScoreWiz\FootballDataSdk\Normalizer\OddsAvailableNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\OddsUnavailable::class => \ScoreWiz\FootballDataSdk\Normalizer\OddsUnavailableNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics::class => \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamStatisticsNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\MatchTeam::class => \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Goal::class => \ScoreWiz\FootballDataSdk\Normalizer\GoalNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Penalty::class => \ScoreWiz\FootballDataSdk\Normalizer\PenaltyNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Booking::class => \ScoreWiz\FootballDataSdk\Normalizer\BookingNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Substitution::class => \ScoreWiz\FootballDataSdk\Normalizer\SubstitutionNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\MatchSummary::class => \ScoreWiz\FootballDataSdk\Normalizer\MatchSummaryNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\MatchDetail::class => \ScoreWiz\FootballDataSdk\Normalizer\MatchDetailNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ResultSet::class => \ScoreWiz\FootballDataSdk\Normalizer\ResultSetNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\TableRow::class => \ScoreWiz\FootballDataSdk\Normalizer\TableRowNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Standing::class => \ScoreWiz\FootballDataSdk\Normalizer\StandingNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Scorer::class => \ScoreWiz\FootballDataSdk\Normalizer\ScorerNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class => \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadTeamAggregateNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\Head2HeadAggregates::class => \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadAggregatesNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations::class => \ScoreWiz\FootballDataSdk\Normalizer\PersonMatchAggregationsNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListAreasFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\ListAreasFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionTeamsFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListTeamsFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListMatchesFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetMatchHead2HeadFilters::class => \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadFiltersNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListAreasResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\ListAreasResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionTeamsResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListTeamsResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\ListMatchesResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesResponseNormalizer::class,
        
        \ScoreWiz\FootballDataSdk\Model\GetMatchHead2HeadResponse::class => \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadResponseNormalizer::class,
        
        \Jane\Component\JsonSchemaRuntime\Reference::class => \ScoreWiz\FootballDataSdk\Runtime\Normalizer\ReferenceNormalizer::class,
    ], $normalizersCache = [];
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return array_key_exists($type, $this->normalizers);
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && array_key_exists(get_class($data), $this->normalizers);
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);
        return $normalizer->normalize($data, $format, $context);
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);
        return $denormalizer->denormalize($data, $type, $format, $context);
    }
    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }
    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = match ($normalizerClass) {
            \ScoreWiz\FootballDataSdk\Normalizer\ErrorNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ErrorNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\AreaSummaryNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\AreaSummaryNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\AreaNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\AreaNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\CompetitionSummaryNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\CompetitionSummaryNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\SeasonNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\SeasonNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\CompetitionNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\CompetitionNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ContractNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ContractNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\TeamShortNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\TeamShortNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\TeamSummaryNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\TeamSummaryNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\TeamNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\TeamNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\PersonSummaryNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\PersonSummaryNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\PersonNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\PersonNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\RefereeNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\RefereeNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ScoreLineNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ScoreLineNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ScoreNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ScoreNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\OddsAvailableNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\OddsAvailableNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\OddsUnavailableNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\OddsUnavailableNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamStatisticsNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamStatisticsNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\MatchTeamNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GoalNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GoalNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\PenaltyNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\PenaltyNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\BookingNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\BookingNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\SubstitutionNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\SubstitutionNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\MatchSummaryNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\MatchSummaryNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\MatchDetailNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\MatchDetailNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ResultSetNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ResultSetNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\TableRowNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\TableRowNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\StandingNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\StandingNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ScorerNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ScorerNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadTeamAggregateNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadTeamAggregateNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadAggregatesNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\Head2HeadAggregatesNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\PersonMatchAggregationsNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\PersonMatchAggregationsNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListAreasFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListAreasFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadFiltersNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadFiltersNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListAreasResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListAreasResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListCompetitionsResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionStandingsResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionMatchesResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionTeamsResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetCompetitionScorersResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListTeamsResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetTeamMatchesResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetPersonMatchesResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\ListMatchesResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadResponseNormalizer::class => new \ScoreWiz\FootballDataSdk\Normalizer\GetMatchHead2HeadResponseNormalizer(),
            \ScoreWiz\FootballDataSdk\Runtime\Normalizer\ReferenceNormalizer::class => new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\ReferenceNormalizer(),
            default => throw new \InvalidArgumentException('Unknown normalizer class: ' . $normalizerClass),
        };
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface) {
            $normalizer->setNormalizer($this->normalizer);
        }
        if ($normalizer instanceof \Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface) {
            $normalizer->setDenormalizer($this->denormalizer);
        }
        $this->normalizersCache[$normalizerClass] = $normalizer;
        return $normalizer;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return array_combine(array_keys($this->normalizers), array_fill(0, count($this->normalizers), false));
    }
}