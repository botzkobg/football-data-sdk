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
class MatchSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\MatchSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\MatchSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\MatchSummary();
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
            if (is_array($data['homeTeam']) and \array_key_exists('id', $data['homeTeam']) and \array_key_exists('name', $data['homeTeam']) and \array_key_exists('shortName', $data['homeTeam']) and \array_key_exists('tla', $data['homeTeam']) and \array_key_exists('crest', $data['homeTeam'])) {
                $value_8 = $this->denormalizer->denormalize($data['homeTeam'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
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
            if (is_array($data['awayTeam']) and \array_key_exists('id', $data['awayTeam']) and \array_key_exists('name', $data['awayTeam']) and \array_key_exists('shortName', $data['awayTeam']) and \array_key_exists('tla', $data['awayTeam']) and \array_key_exists('crest', $data['awayTeam'])) {
                $value_9 = $this->denormalizer->denormalize($data['awayTeam'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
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
        foreach ($data as $key => $value_13) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_13;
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
        foreach ($data->additionalPropertyEntries() as $key => $value_13) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_13;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\MatchSummary::class => false];
    }
}