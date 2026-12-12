<?php

namespace ScoreWiz\FootballDataSdk\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use ScoreWiz\FootballDataSdk\Runtime\Normalizer\CheckArray;
use ScoreWiz\FootballDataSdk\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class MatchDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\MatchDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\MatchDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\MatchDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('area', $data) && $data['area'] !== null) {
            $value = $data['area'];
            if (is_array($data['area'])) {
                $value = $this->denormalizer->denormalize($data['area'], \ScoreWiz\FootballDataSdk\Model\AreaSummary::class, 'json', $context);
            } elseif (is_null($data['area'])) {
                $value = $data['area'];
            }
            $object->area = $value;
            unset($data['area']);
        }
        elseif (\array_key_exists('area', $data)) {
            $object->area = null;
            unset($data['area']);
        }
        if (\array_key_exists('competition', $data) && $data['competition'] !== null) {
            $value_1 = $data['competition'];
            if (is_array($data['competition']) and \array_key_exists('id', $data['competition']) and \array_key_exists('name', $data['competition']) and \array_key_exists('code', $data['competition']) and (\array_key_exists('type', $data['competition']) and ($data['competition']['type'] == 'LEAGUE' or $data['competition']['type'] == 'LEAGUE_CUP' or $data['competition']['type'] == 'CUP' or $data['competition']['type'] == 'PLAYOFFS')) and \array_key_exists('emblem', $data['competition'])) {
                $value_1 = $this->denormalizer->denormalize($data['competition'], \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class, 'json', $context);
            } elseif (is_null($data['competition'])) {
                $value_1 = $data['competition'];
            }
            $object->competition = $value_1;
            unset($data['competition']);
        }
        elseif (\array_key_exists('competition', $data)) {
            $object->competition = null;
            unset($data['competition']);
        }
        if (\array_key_exists('season', $data) && $data['season'] !== null) {
            $value_2 = $data['season'];
            if (is_array($data['season']) and \array_key_exists('id', $data['season']) and \array_key_exists('startDate', $data['season']) and \array_key_exists('endDate', $data['season']) and \array_key_exists('currentMatchday', $data['season']) and \array_key_exists('winner', $data['season'])) {
                $value_2 = $this->denormalizer->denormalize($data['season'], \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            } elseif (is_null($data['season'])) {
                $value_2 = $data['season'];
            }
            $object->season = $value_2;
            unset($data['season']);
        }
        elseif (\array_key_exists('season', $data)) {
            $object->season = null;
            unset($data['season']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $value_3 = $data['id'];
            if (is_int($data['id'])) {
                $value_3 = $data['id'];
            } elseif (is_null($data['id'])) {
                $value_3 = $data['id'];
            }
            $object->id = $value_3;
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('utcDate', $data) && $data['utcDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['utcDate']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['utcDate'], 'Y-m-d\TH:i:sp');
            }
            $object->utcDate = $date;
            unset($data['utcDate']);
        }
        elseif (\array_key_exists('utcDate', $data)) {
            $object->utcDate = null;
            unset($data['utcDate']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_4 = $data['status'];
            if (is_string($data['status'])) {
                $value_4 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_4 = $data['status'];
            }
            $object->status = $value_4;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('matchday', $data) && $data['matchday'] !== null) {
            $value_5 = $data['matchday'];
            if (is_int($data['matchday'])) {
                $value_5 = $data['matchday'];
            } elseif (is_null($data['matchday'])) {
                $value_5 = $data['matchday'];
            }
            $object->matchday = $value_5;
            unset($data['matchday']);
        }
        elseif (\array_key_exists('matchday', $data)) {
            $object->matchday = null;
            unset($data['matchday']);
        }
        if (\array_key_exists('stage', $data) && $data['stage'] !== null) {
            $value_6 = $data['stage'];
            if (is_string($data['stage'])) {
                $value_6 = $data['stage'];
            } elseif (is_null($data['stage'])) {
                $value_6 = $data['stage'];
            }
            $object->stage = $value_6;
            unset($data['stage']);
        }
        elseif (\array_key_exists('stage', $data)) {
            $object->stage = null;
            unset($data['stage']);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $value_7 = $data['group'];
            if (is_string($data['group'])) {
                $value_7 = $data['group'];
            } elseif (is_null($data['group'])) {
                $value_7 = $data['group'];
            }
            $object->group = $value_7;
            unset($data['group']);
        }
        elseif (\array_key_exists('group', $data)) {
            $object->group = null;
            unset($data['group']);
        }
        if (\array_key_exists('lastUpdated', $data) && $data['lastUpdated'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date_1;
            unset($data['lastUpdated']);
        }
        elseif (\array_key_exists('lastUpdated', $data)) {
            $object->lastUpdated = null;
            unset($data['lastUpdated']);
        }
        if (\array_key_exists('homeTeam', $data) && $data['homeTeam'] !== null) {
            $value_8 = $data['homeTeam'];
            if (is_array($data['homeTeam'])) {
                $value_8 = $this->denormalizer->denormalize($data['homeTeam'], \ScoreWiz\FootballDataSdk\Model\MatchTeam::class, 'json', $context);
            } elseif (is_null($data['homeTeam'])) {
                $value_8 = $data['homeTeam'];
            }
            $object->homeTeam = $value_8;
            unset($data['homeTeam']);
        }
        elseif (\array_key_exists('homeTeam', $data)) {
            $object->homeTeam = null;
            unset($data['homeTeam']);
        }
        if (\array_key_exists('awayTeam', $data) && $data['awayTeam'] !== null) {
            $value_9 = $data['awayTeam'];
            if (is_array($data['awayTeam'])) {
                $value_9 = $this->denormalizer->denormalize($data['awayTeam'], \ScoreWiz\FootballDataSdk\Model\MatchTeam::class, 'json', $context);
            } elseif (is_null($data['awayTeam'])) {
                $value_9 = $data['awayTeam'];
            }
            $object->awayTeam = $value_9;
            unset($data['awayTeam']);
        }
        elseif (\array_key_exists('awayTeam', $data)) {
            $object->awayTeam = null;
            unset($data['awayTeam']);
        }
        if (\array_key_exists('score', $data) && $data['score'] !== null) {
            $value_10 = $data['score'];
            if (is_array($data['score']) and \array_key_exists('winner', $data['score']) and \array_key_exists('duration', $data['score']) and \array_key_exists('fullTime', $data['score']) and \array_key_exists('halfTime', $data['score'])) {
                $value_10 = $this->denormalizer->denormalize($data['score'], \ScoreWiz\FootballDataSdk\Model\Score::class, 'json', $context);
            } elseif (is_null($data['score'])) {
                $value_10 = $data['score'];
            }
            $object->score = $value_10;
            unset($data['score']);
        }
        elseif (\array_key_exists('score', $data)) {
            $object->score = null;
            unset($data['score']);
        }
        if (\array_key_exists('odds', $data) && $data['odds'] !== null) {
            $value_11 = $data['odds'];
            if (is_array($data['odds']) and \array_key_exists('homeWin', $data['odds']) and \array_key_exists('draw', $data['odds']) and \array_key_exists('awayWin', $data['odds'])) {
                $value_11 = $this->denormalizer->denormalize($data['odds'], \ScoreWiz\FootballDataSdk\Model\OddsAvailable::class, 'json', $context);
            } elseif (is_array($data['odds']) and \array_key_exists('msg', $data['odds'])) {
                $value_11 = $this->denormalizer->denormalize($data['odds'], \ScoreWiz\FootballDataSdk\Model\OddsUnavailable::class, 'json', $context);
            } elseif (is_null($data['odds'])) {
                $value_11 = $data['odds'];
            }
            $object->odds = $value_11;
            unset($data['odds']);
        }
        elseif (\array_key_exists('odds', $data)) {
            $object->odds = null;
            unset($data['odds']);
        }
        if (\array_key_exists('referees', $data) && $data['referees'] !== null) {
            $values = [];
            foreach ($data['referees'] as $value_12) {
                $values[] = $this->denormalizer->denormalize($value_12, \ScoreWiz\FootballDataSdk\Model\Referee::class, 'json', $context);
            }
            $object->referees = $values;
            unset($data['referees']);
        }
        elseif (\array_key_exists('referees', $data)) {
            $object->referees = null;
            unset($data['referees']);
        }
        if (\array_key_exists('venue', $data) && $data['venue'] !== null) {
            $value_13 = $data['venue'];
            if (is_string($data['venue'])) {
                $value_13 = $data['venue'];
            } elseif (is_null($data['venue'])) {
                $value_13 = $data['venue'];
            }
            $object->venue = $value_13;
            unset($data['venue']);
        }
        elseif (\array_key_exists('venue', $data)) {
            $object->venue = null;
            unset($data['venue']);
        }
        if (\array_key_exists('minute', $data) && $data['minute'] !== null) {
            $value_14 = $data['minute'];
            if (is_int($data['minute'])) {
                $value_14 = $data['minute'];
            } elseif (is_null($data['minute'])) {
                $value_14 = $data['minute'];
            }
            $object->minute = $value_14;
            unset($data['minute']);
        }
        elseif (\array_key_exists('minute', $data)) {
            $object->minute = null;
            unset($data['minute']);
        }
        if (\array_key_exists('injuryTime', $data) && $data['injuryTime'] !== null) {
            $value_15 = $data['injuryTime'];
            if (is_int($data['injuryTime'])) {
                $value_15 = $data['injuryTime'];
            } elseif (is_null($data['injuryTime'])) {
                $value_15 = $data['injuryTime'];
            }
            $object->injuryTime = $value_15;
            unset($data['injuryTime']);
        }
        elseif (\array_key_exists('injuryTime', $data)) {
            $object->injuryTime = null;
            unset($data['injuryTime']);
        }
        if (\array_key_exists('attendance', $data) && $data['attendance'] !== null) {
            $value_16 = $data['attendance'];
            if (is_int($data['attendance'])) {
                $value_16 = $data['attendance'];
            } elseif (is_null($data['attendance'])) {
                $value_16 = $data['attendance'];
            }
            $object->attendance = $value_16;
            unset($data['attendance']);
        }
        elseif (\array_key_exists('attendance', $data)) {
            $object->attendance = null;
            unset($data['attendance']);
        }
        if (\array_key_exists('goals', $data) && $data['goals'] !== null) {
            $values_1 = [];
            foreach ($data['goals'] as $value_17) {
                $values_1[] = $this->denormalizer->denormalize($value_17, \ScoreWiz\FootballDataSdk\Model\Goal::class, 'json', $context);
            }
            $object->goals = $values_1;
            unset($data['goals']);
        }
        elseif (\array_key_exists('goals', $data)) {
            $object->goals = null;
            unset($data['goals']);
        }
        if (\array_key_exists('penalties', $data) && $data['penalties'] !== null) {
            $values_2 = [];
            foreach ($data['penalties'] as $value_18) {
                $values_2[] = $this->denormalizer->denormalize($value_18, \ScoreWiz\FootballDataSdk\Model\Penalty::class, 'json', $context);
            }
            $object->penalties = $values_2;
            unset($data['penalties']);
        }
        elseif (\array_key_exists('penalties', $data)) {
            $object->penalties = null;
            unset($data['penalties']);
        }
        if (\array_key_exists('bookings', $data) && $data['bookings'] !== null) {
            $values_3 = [];
            foreach ($data['bookings'] as $value_19) {
                $values_3[] = $this->denormalizer->denormalize($value_19, \ScoreWiz\FootballDataSdk\Model\Booking::class, 'json', $context);
            }
            $object->bookings = $values_3;
            unset($data['bookings']);
        }
        elseif (\array_key_exists('bookings', $data)) {
            $object->bookings = null;
            unset($data['bookings']);
        }
        if (\array_key_exists('substitutions', $data) && $data['substitutions'] !== null) {
            $values_4 = [];
            foreach ($data['substitutions'] as $value_20) {
                $values_4[] = $this->denormalizer->denormalize($value_20, \ScoreWiz\FootballDataSdk\Model\Substitution::class, 'json', $context);
            }
            $object->substitutions = $values_4;
            unset($data['substitutions']);
        }
        elseif (\array_key_exists('substitutions', $data)) {
            $object->substitutions = null;
            unset($data['substitutions']);
        }
        foreach ($data as $key => $value_21) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_21;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('area', get_object_vars($data)) && null !== ($data->area ?? null)) {
            $value = $data->area;
            if (is_object($data->area)) {
                $normalized = $this->normalizer->normalize($data->area, 'json', $context);
                $value = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->area)) {
                $value = $data->area;
            }
            $dataArray['area'] = $value;
        }
        if (array_key_exists('competition', get_object_vars($data)) && null !== ($data->competition ?? null)) {
            $value_1 = $data->competition;
            if (is_object($data->competition)) {
                $normalized_1 = $this->normalizer->normalize($data->competition, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->competition)) {
                $value_1 = $data->competition;
            }
            $dataArray['competition'] = $value_1;
        }
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $value_2 = $data->season;
            if (is_object($data->season)) {
                $normalized_2 = $this->normalizer->normalize($data->season, 'json', $context);
                $value_2 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->season)) {
                $value_2 = $data->season;
            }
            $dataArray['season'] = $value_2;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $value_3 = $data->id;
            if (is_int($data->id)) {
                $value_3 = $data->id;
            } elseif (is_null($data->id)) {
                $value_3 = $data->id;
            }
            $dataArray['id'] = $value_3;
        }
        if (array_key_exists('utcDate', get_object_vars($data)) && null !== ($data->utcDate ?? null)) {
            $dataArray['utcDate'] = $data->utcDate?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value_4 = $data->status;
            if (is_string($data->status)) {
                $value_4 = $data->status;
            } elseif (is_null($data->status)) {
                $value_4 = $data->status;
            }
            $dataArray['status'] = $value_4;
        }
        if (array_key_exists('matchday', get_object_vars($data)) && null !== ($data->matchday ?? null)) {
            $value_5 = $data->matchday;
            if (is_int($data->matchday)) {
                $value_5 = $data->matchday;
            } elseif (is_null($data->matchday)) {
                $value_5 = $data->matchday;
            }
            $dataArray['matchday'] = $value_5;
        }
        if (array_key_exists('stage', get_object_vars($data)) && null !== ($data->stage ?? null)) {
            $value_6 = $data->stage;
            if (is_string($data->stage)) {
                $value_6 = $data->stage;
            } elseif (is_null($data->stage)) {
                $value_6 = $data->stage;
            }
            $dataArray['stage'] = $value_6;
        }
        if (array_key_exists('group', get_object_vars($data)) && null !== ($data->group ?? null)) {
            $value_7 = $data->group;
            if (is_string($data->group)) {
                $value_7 = $data->group;
            } elseif (is_null($data->group)) {
                $value_7 = $data->group;
            }
            $dataArray['group'] = $value_7;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated?->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('homeTeam', get_object_vars($data)) && null !== ($data->homeTeam ?? null)) {
            $value_8 = $data->homeTeam;
            if (is_object($data->homeTeam)) {
                $normalized_3 = $this->normalizer->normalize($data->homeTeam, 'json', $context);
                $value_8 = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_null($data->homeTeam)) {
                $value_8 = $data->homeTeam;
            }
            $dataArray['homeTeam'] = $value_8;
        }
        if (array_key_exists('awayTeam', get_object_vars($data)) && null !== ($data->awayTeam ?? null)) {
            $value_9 = $data->awayTeam;
            if (is_object($data->awayTeam)) {
                $normalized_4 = $this->normalizer->normalize($data->awayTeam, 'json', $context);
                $value_9 = \is_iterable($normalized_4) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_null($data->awayTeam)) {
                $value_9 = $data->awayTeam;
            }
            $dataArray['awayTeam'] = $value_9;
        }
        if (array_key_exists('score', get_object_vars($data)) && null !== ($data->score ?? null)) {
            $value_10 = $data->score;
            if (is_object($data->score)) {
                $normalized_5 = $this->normalizer->normalize($data->score, 'json', $context);
                $value_10 = \is_iterable($normalized_5) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_5) : $normalized_5;
            } elseif (is_null($data->score)) {
                $value_10 = $data->score;
            }
            $dataArray['score'] = $value_10;
        }
        if (array_key_exists('odds', get_object_vars($data)) && null !== ($data->odds ?? null)) {
            $value_11 = $data->odds;
            if (is_object($data->odds)) {
                $normalized_6 = $this->normalizer->normalize($data->odds, 'json', $context);
                $value_11 = \is_iterable($normalized_6) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_6) : $normalized_6;
            } elseif (is_object($data->odds)) {
                $normalized_7 = $this->normalizer->normalize($data->odds, 'json', $context);
                $value_11 = \is_iterable($normalized_7) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_7) : $normalized_7;
            } elseif (is_null($data->odds)) {
                $value_11 = $data->odds;
            }
            $dataArray['odds'] = $value_11;
        }
        if (array_key_exists('referees', get_object_vars($data)) && null !== ($data->referees ?? null)) {
            $values = [];
            foreach ($data->referees as $value_12) {
                $normalized_8 = $value_12 === null ? null : $this->normalizer->normalize($value_12, 'json', $context);
                $values[] = \is_iterable($normalized_8) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['referees'] = $values;
        }
        if (array_key_exists('venue', get_object_vars($data)) && null !== ($data->venue ?? null)) {
            $value_13 = $data->venue;
            if (is_string($data->venue)) {
                $value_13 = $data->venue;
            } elseif (is_null($data->venue)) {
                $value_13 = $data->venue;
            }
            $dataArray['venue'] = $value_13;
        }
        if (array_key_exists('minute', get_object_vars($data)) && null !== ($data->minute ?? null)) {
            $value_14 = $data->minute;
            if (is_int($data->minute)) {
                $value_14 = $data->minute;
            } elseif (is_null($data->minute)) {
                $value_14 = $data->minute;
            }
            $dataArray['minute'] = $value_14;
        }
        if (array_key_exists('injuryTime', get_object_vars($data)) && null !== ($data->injuryTime ?? null)) {
            $value_15 = $data->injuryTime;
            if (is_int($data->injuryTime)) {
                $value_15 = $data->injuryTime;
            } elseif (is_null($data->injuryTime)) {
                $value_15 = $data->injuryTime;
            }
            $dataArray['injuryTime'] = $value_15;
        }
        if (array_key_exists('attendance', get_object_vars($data)) && null !== ($data->attendance ?? null)) {
            $value_16 = $data->attendance;
            if (is_int($data->attendance)) {
                $value_16 = $data->attendance;
            } elseif (is_null($data->attendance)) {
                $value_16 = $data->attendance;
            }
            $dataArray['attendance'] = $value_16;
        }
        if (array_key_exists('goals', get_object_vars($data)) && null !== ($data->goals ?? null)) {
            $values_1 = [];
            foreach ($data->goals as $value_17) {
                $normalized_9 = $value_17 === null ? null : $this->normalizer->normalize($value_17, 'json', $context);
                $values_1[] = \is_iterable($normalized_9) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['goals'] = $values_1;
        }
        if (array_key_exists('penalties', get_object_vars($data)) && null !== ($data->penalties ?? null)) {
            $values_2 = [];
            foreach ($data->penalties as $value_18) {
                $normalized_10 = $value_18 === null ? null : $this->normalizer->normalize($value_18, 'json', $context);
                $values_2[] = \is_iterable($normalized_10) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_10) : $normalized_10;
            }
            $dataArray['penalties'] = $values_2;
        }
        if (array_key_exists('bookings', get_object_vars($data)) && null !== ($data->bookings ?? null)) {
            $values_3 = [];
            foreach ($data->bookings as $value_19) {
                $normalized_11 = $value_19 === null ? null : $this->normalizer->normalize($value_19, 'json', $context);
                $values_3[] = \is_iterable($normalized_11) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_11) : $normalized_11;
            }
            $dataArray['bookings'] = $values_3;
        }
        if (array_key_exists('substitutions', get_object_vars($data)) && null !== ($data->substitutions ?? null)) {
            $values_4 = [];
            foreach ($data->substitutions as $value_20) {
                $normalized_12 = $value_20 === null ? null : $this->normalizer->normalize($value_20, 'json', $context);
                $values_4[] = \is_iterable($normalized_12) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_12) : $normalized_12;
            }
            $dataArray['substitutions'] = $values_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_21) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_21;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\MatchDetail::class => false];
    }
}