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
        if (\array_key_exists('area', $data)) {
            $object->area = $this->denormalizer->denormalize($data['area'], \ScoreWiz\FootballDataSdk\Model\AreaSummary::class, 'json', $context);
            unset($data['area']);
        }
        if (\array_key_exists('competition', $data)) {
            $object->competition = $this->denormalizer->denormalize($data['competition'], \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class, 'json', $context);
            unset($data['competition']);
        }
        if (\array_key_exists('season', $data)) {
            $object->season = $this->denormalizer->denormalize($data['season'], \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            unset($data['season']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('utcDate', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['utcDate']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['utcDate'], 'Y-m-d\TH:i:sp');
            }
            $object->utcDate = $date;
            unset($data['utcDate']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = \ScoreWiz\FootballDataSdk\Model\MatchStatus::from($data['status']);
            unset($data['status']);
        }
        if (\array_key_exists('matchday', $data) && $data['matchday'] !== null) {
            $value = $data['matchday'];
            if (is_int($data['matchday'])) {
                $value = $data['matchday'];
            } elseif (is_null($data['matchday'])) {
                $value = $data['matchday'];
            }
            $object->matchday = $value;
            unset($data['matchday']);
        }
        elseif (\array_key_exists('matchday', $data)) {
            $object->matchday = null;
            unset($data['matchday']);
        }
        if (\array_key_exists('stage', $data)) {
            $object->stage = \ScoreWiz\FootballDataSdk\Model\Stage::from($data['stage']);
            unset($data['stage']);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $value_1 = $data['group'];
            if (is_string($data['group'])) {
                $value_1 = \ScoreWiz\FootballDataSdk\Model\Group::from($data['group']);
            } elseif (is_null($data['group'])) {
                $value_1 = $data['group'];
            }
            $object->group = $value_1;
            unset($data['group']);
        }
        elseif (\array_key_exists('group', $data)) {
            $object->group = null;
            unset($data['group']);
        }
        if (\array_key_exists('lastUpdated', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date_1;
            unset($data['lastUpdated']);
        }
        if (\array_key_exists('homeTeam', $data)) {
            $object->homeTeam = $this->denormalizer->denormalize($data['homeTeam'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
            unset($data['homeTeam']);
        }
        if (\array_key_exists('awayTeam', $data)) {
            $object->awayTeam = $this->denormalizer->denormalize($data['awayTeam'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
            unset($data['awayTeam']);
        }
        if (\array_key_exists('score', $data)) {
            $object->score = $this->denormalizer->denormalize($data['score'], \ScoreWiz\FootballDataSdk\Model\Score::class, 'json', $context);
            unset($data['score']);
        }
        if (\array_key_exists('odds', $data) && $data['odds'] !== null) {
            $value_2 = $data['odds'];
            if (is_array($data['odds']) and \array_key_exists('homeWin', $data['odds']) and \array_key_exists('draw', $data['odds']) and \array_key_exists('awayWin', $data['odds'])) {
                $value_2 = $this->denormalizer->denormalize($data['odds'], \ScoreWiz\FootballDataSdk\Model\OddsAvailable::class, 'json', $context);
            } elseif (is_array($data['odds']) and \array_key_exists('msg', $data['odds'])) {
                $value_2 = $this->denormalizer->denormalize($data['odds'], \ScoreWiz\FootballDataSdk\Model\OddsUnavailable::class, 'json', $context);
            } elseif (is_null($data['odds'])) {
                $value_2 = $data['odds'];
            }
            $object->odds = $value_2;
            unset($data['odds']);
        }
        elseif (\array_key_exists('odds', $data)) {
            $object->odds = null;
            unset($data['odds']);
        }
        if (\array_key_exists('referees', $data) && $data['referees'] !== null) {
            $values = [];
            foreach ($data['referees'] as $value_3) {
                $values[] = $this->denormalizer->denormalize($value_3, \ScoreWiz\FootballDataSdk\Model\Referee::class, 'json', $context);
            }
            $object->referees = $values;
            unset($data['referees']);
        }
        elseif (\array_key_exists('referees', $data)) {
            $object->referees = null;
            unset($data['referees']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('area', get_object_vars($data)) && null !== ($data->area ?? null)) {
            $normalized = $this->normalizer->normalize($data->area, 'json', $context);
            $dataArray['area'] = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('competition', get_object_vars($data)) && null !== ($data->competition ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->competition, 'json', $context);
            $dataArray['competition'] = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->season, 'json', $context);
            $dataArray['season'] = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('utcDate', get_object_vars($data)) && null !== ($data->utcDate ?? null)) {
            $dataArray['utcDate'] = $data->utcDate->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status->value;
        }
        if (array_key_exists('matchday', get_object_vars($data)) && null !== ($data->matchday ?? null)) {
            $value = $data->matchday;
            if (is_int($data->matchday)) {
                $value = $data->matchday;
            } elseif (is_null($data->matchday)) {
                $value = $data->matchday;
            }
            $dataArray['matchday'] = $value;
        }
        if (array_key_exists('stage', get_object_vars($data)) && null !== ($data->stage ?? null)) {
            $dataArray['stage'] = $data->stage->value;
        }
        if (array_key_exists('group', get_object_vars($data)) && null !== ($data->group ?? null)) {
            $value_1 = $data->group;
            if ($data->group instanceof \ScoreWiz\FootballDataSdk\Model\Group) {
                $value_1 = $data->group->value;
            } elseif (is_null($data->group)) {
                $value_1 = $data->group;
            }
            $dataArray['group'] = $value_1;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated->format('Y-m-d\TH:i:sP');
        }
        if (array_key_exists('homeTeam', get_object_vars($data)) && null !== ($data->homeTeam ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->homeTeam, 'json', $context);
            $dataArray['homeTeam'] = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('awayTeam', get_object_vars($data)) && null !== ($data->awayTeam ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->awayTeam, 'json', $context);
            $dataArray['awayTeam'] = \is_iterable($normalized_4) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('score', get_object_vars($data)) && null !== ($data->score ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->score, 'json', $context);
            $dataArray['score'] = \is_iterable($normalized_5) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('odds', get_object_vars($data)) && null !== ($data->odds ?? null)) {
            $value_2 = $data->odds;
            if (is_object($data->odds)) {
                $normalized_6 = $this->normalizer->normalize($data->odds, 'json', $context);
                $value_2 = \is_iterable($normalized_6) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_6) : $normalized_6;
            } elseif (is_object($data->odds)) {
                $normalized_7 = $this->normalizer->normalize($data->odds, 'json', $context);
                $value_2 = \is_iterable($normalized_7) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_7) : $normalized_7;
            } elseif (is_null($data->odds)) {
                $value_2 = $data->odds;
            }
            $dataArray['odds'] = $value_2;
        }
        if (array_key_exists('referees', get_object_vars($data)) && null !== ($data->referees ?? null)) {
            $values = [];
            foreach ($data->referees as $value_3) {
                $normalized_8 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values[] = \is_iterable($normalized_8) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_8) : $normalized_8;
            }
            $dataArray['referees'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\MatchSummary::class => false];
    }
}