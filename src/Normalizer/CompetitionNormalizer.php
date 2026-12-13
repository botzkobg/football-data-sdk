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
class CompetitionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Competition::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Competition::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Competition();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('area', $data)) {
            $object->area = $this->denormalizer->denormalize($data['area'], \ScoreWiz\FootballDataSdk\Model\AreaSummary::class, 'json', $context);
            unset($data['area']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value = $data['code'];
            if (is_string($data['code'])) {
                $value = $data['code'];
            } elseif (is_null($data['code'])) {
                $value = $data['code'];
            }
            $object->code = $value;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = \ScoreWiz\FootballDataSdk\Model\CompetitionType::from($data['type']);
            unset($data['type']);
        }
        if (\array_key_exists('emblem', $data) && $data['emblem'] !== null) {
            $value_1 = $data['emblem'];
            if (is_string($data['emblem'])) {
                $value_1 = $data['emblem'];
            } elseif (is_null($data['emblem'])) {
                $value_1 = $data['emblem'];
            }
            $object->emblem = $value_1;
            unset($data['emblem']);
        }
        elseif (\array_key_exists('emblem', $data)) {
            $object->emblem = null;
            unset($data['emblem']);
        }
        if (\array_key_exists('plan', $data) && $data['plan'] !== null) {
            $value_2 = $data['plan'];
            if (is_string($data['plan'])) {
                $value_2 = \ScoreWiz\FootballDataSdk\Model\CompetitionPlan::from($data['plan']);
            } elseif (is_null($data['plan'])) {
                $value_2 = $data['plan'];
            }
            $object->plan = $value_2;
            unset($data['plan']);
        }
        elseif (\array_key_exists('plan', $data)) {
            $object->plan = null;
            unset($data['plan']);
        }
        if (\array_key_exists('currentSeason', $data) && $data['currentSeason'] !== null) {
            $value_3 = $data['currentSeason'];
            if (is_array($data['currentSeason']) and \array_key_exists('id', $data['currentSeason']) and \array_key_exists('startDate', $data['currentSeason']) and \array_key_exists('endDate', $data['currentSeason']) and \array_key_exists('currentMatchday', $data['currentSeason']) and \array_key_exists('winner', $data['currentSeason'])) {
                $value_3 = $this->denormalizer->denormalize($data['currentSeason'], \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            } elseif (is_null($data['currentSeason'])) {
                $value_3 = $data['currentSeason'];
            }
            $object->currentSeason = $value_3;
            unset($data['currentSeason']);
        }
        elseif (\array_key_exists('currentSeason', $data)) {
            $object->currentSeason = null;
            unset($data['currentSeason']);
        }
        if (\array_key_exists('numberOfAvailableSeasons', $data)) {
            $value_4 = $data['numberOfAvailableSeasons'];
            if (is_int($data['numberOfAvailableSeasons'])) {
                $value_4 = $data['numberOfAvailableSeasons'];
            }
            $object->numberOfAvailableSeasons = $value_4;
            unset($data['numberOfAvailableSeasons']);
        }
        if (\array_key_exists('seasons', $data)) {
            $values = [];
            foreach ($data['seasons'] as $value_5) {
                $values[] = $this->denormalizer->denormalize($value_5, \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            }
            $object->seasons = $values;
            unset($data['seasons']);
        }
        if (\array_key_exists('lastUpdated', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date;
            unset($data['lastUpdated']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->id;
        if (array_key_exists('area', get_object_vars($data)) && null !== ($data->area ?? null)) {
            $normalized = $this->normalizer->normalize($data->area, 'json', $context);
            $dataArray['area'] = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
        }
        $dataArray['name'] = $data->name;
        $value = $data->code;
        if (is_string($data->code)) {
            $value = $data->code;
        } elseif (is_null($data->code)) {
            $value = $data->code;
        }
        $dataArray['code'] = $value;
        $dataArray['type'] = $data->type->value;
        $value_1 = $data->emblem;
        if (is_string($data->emblem)) {
            $value_1 = $data->emblem;
        } elseif (is_null($data->emblem)) {
            $value_1 = $data->emblem;
        }
        $dataArray['emblem'] = $value_1;
        if (array_key_exists('plan', get_object_vars($data)) && null !== ($data->plan ?? null)) {
            $value_2 = $data->plan;
            if ($data->plan instanceof \ScoreWiz\FootballDataSdk\Model\CompetitionPlan) {
                $value_2 = $data->plan->value;
            } elseif (is_null($data->plan)) {
                $value_2 = $data->plan;
            }
            $dataArray['plan'] = $value_2;
        }
        $value_3 = $data->currentSeason;
        if (is_object($data->currentSeason)) {
            $normalized_1 = $this->normalizer->normalize($data->currentSeason, 'json', $context);
            $value_3 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
        } elseif (is_null($data->currentSeason)) {
            $value_3 = $data->currentSeason;
        }
        $dataArray['currentSeason'] = $value_3;
        if (array_key_exists('numberOfAvailableSeasons', get_object_vars($data)) && null !== ($data->numberOfAvailableSeasons ?? null)) {
            $value_4 = $data->numberOfAvailableSeasons;
            if (is_int($data->numberOfAvailableSeasons)) {
                $value_4 = $data->numberOfAvailableSeasons;
            }
            $dataArray['numberOfAvailableSeasons'] = $value_4;
        }
        if (array_key_exists('seasons', get_object_vars($data)) && null !== ($data->seasons ?? null)) {
            $values = [];
            foreach ($data->seasons as $value_5) {
                $normalized_2 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['seasons'] = $values;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated->format('Y-m-d\TH:i:sP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Competition::class => false];
    }
}