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
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $value = $data['id'];
            if (is_int($data['id'])) {
                $value = $data['id'];
            } elseif (is_null($data['id'])) {
                $value = $data['id'];
            }
            $object->id = $value;
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('area', $data) && $data['area'] !== null) {
            $value_1 = $data['area'];
            if (is_array($data['area'])) {
                $value_1 = $this->denormalizer->denormalize($data['area'], \ScoreWiz\FootballDataSdk\Model\AreaSummary::class, 'json', $context);
            } elseif (is_null($data['area'])) {
                $value_1 = $data['area'];
            }
            $object->area = $value_1;
            unset($data['area']);
        }
        elseif (\array_key_exists('area', $data)) {
            $object->area = null;
            unset($data['area']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_2 = $data['name'];
            if (is_string($data['name'])) {
                $value_2 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_2 = $data['name'];
            }
            $object->name = $value_2;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value_3 = $data['code'];
            if (is_string($data['code'])) {
                $value_3 = $data['code'];
            } elseif (is_null($data['code'])) {
                $value_3 = $data['code'];
            }
            $object->code = $value_3;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $value_4 = $data['type'];
            if (is_string($data['type'])) {
                $value_4 = $data['type'];
            } elseif (is_null($data['type'])) {
                $value_4 = $data['type'];
            }
            $object->type = $value_4;
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
        }
        if (\array_key_exists('emblem', $data) && $data['emblem'] !== null) {
            $value_5 = $data['emblem'];
            if (is_string($data['emblem'])) {
                $value_5 = $data['emblem'];
            } elseif (is_null($data['emblem'])) {
                $value_5 = $data['emblem'];
            }
            $object->emblem = $value_5;
            unset($data['emblem']);
        }
        elseif (\array_key_exists('emblem', $data)) {
            $object->emblem = null;
            unset($data['emblem']);
        }
        if (\array_key_exists('plan', $data) && $data['plan'] !== null) {
            $value_6 = $data['plan'];
            if (is_string($data['plan'])) {
                $value_6 = $data['plan'];
            } elseif (is_null($data['plan'])) {
                $value_6 = $data['plan'];
            }
            $object->plan = $value_6;
            unset($data['plan']);
        }
        elseif (\array_key_exists('plan', $data)) {
            $object->plan = null;
            unset($data['plan']);
        }
        if (\array_key_exists('currentSeason', $data) && $data['currentSeason'] !== null) {
            $value_7 = $data['currentSeason'];
            if (is_array($data['currentSeason'])) {
                $value_7 = $this->denormalizer->denormalize($data['currentSeason'], \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            } elseif (is_null($data['currentSeason'])) {
                $value_7 = $data['currentSeason'];
            }
            $object->currentSeason = $value_7;
            unset($data['currentSeason']);
        }
        elseif (\array_key_exists('currentSeason', $data)) {
            $object->currentSeason = null;
            unset($data['currentSeason']);
        }
        if (\array_key_exists('numberOfAvailableSeasons', $data) && $data['numberOfAvailableSeasons'] !== null) {
            $value_8 = $data['numberOfAvailableSeasons'];
            if (is_int($data['numberOfAvailableSeasons'])) {
                $value_8 = $data['numberOfAvailableSeasons'];
            } elseif (is_null($data['numberOfAvailableSeasons'])) {
                $value_8 = $data['numberOfAvailableSeasons'];
            }
            $object->numberOfAvailableSeasons = $value_8;
            unset($data['numberOfAvailableSeasons']);
        }
        elseif (\array_key_exists('numberOfAvailableSeasons', $data)) {
            $object->numberOfAvailableSeasons = null;
            unset($data['numberOfAvailableSeasons']);
        }
        if (\array_key_exists('seasons', $data) && $data['seasons'] !== null) {
            $values = [];
            foreach ($data['seasons'] as $value_9) {
                $values[] = $this->denormalizer->denormalize($value_9, \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            }
            $object->seasons = $values;
            unset($data['seasons']);
        }
        elseif (\array_key_exists('seasons', $data)) {
            $object->seasons = null;
            unset($data['seasons']);
        }
        if (\array_key_exists('lastUpdated', $data) && $data['lastUpdated'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date;
            unset($data['lastUpdated']);
        }
        elseif (\array_key_exists('lastUpdated', $data)) {
            $object->lastUpdated = null;
            unset($data['lastUpdated']);
        }
        foreach ($data as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_10;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $value = $data->id;
            if (is_int($data->id)) {
                $value = $data->id;
            } elseif (is_null($data->id)) {
                $value = $data->id;
            }
            $dataArray['id'] = $value;
        }
        if (array_key_exists('area', get_object_vars($data)) && null !== ($data->area ?? null)) {
            $value_1 = $data->area;
            if (is_object($data->area)) {
                $normalized = $this->normalizer->normalize($data->area, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->area)) {
                $value_1 = $data->area;
            }
            $dataArray['area'] = $value_1;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_2 = $data->name;
            if (is_string($data->name)) {
                $value_2 = $data->name;
            } elseif (is_null($data->name)) {
                $value_2 = $data->name;
            }
            $dataArray['name'] = $value_2;
        }
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $value_3 = $data->code;
            if (is_string($data->code)) {
                $value_3 = $data->code;
            } elseif (is_null($data->code)) {
                $value_3 = $data->code;
            }
            $dataArray['code'] = $value_3;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $value_4 = $data->type;
            if (is_string($data->type)) {
                $value_4 = $data->type;
            } elseif (is_null($data->type)) {
                $value_4 = $data->type;
            }
            $dataArray['type'] = $value_4;
        }
        if (array_key_exists('emblem', get_object_vars($data)) && null !== ($data->emblem ?? null)) {
            $value_5 = $data->emblem;
            if (is_string($data->emblem)) {
                $value_5 = $data->emblem;
            } elseif (is_null($data->emblem)) {
                $value_5 = $data->emblem;
            }
            $dataArray['emblem'] = $value_5;
        }
        if (array_key_exists('plan', get_object_vars($data)) && null !== ($data->plan ?? null)) {
            $value_6 = $data->plan;
            if (is_string($data->plan)) {
                $value_6 = $data->plan;
            } elseif (is_null($data->plan)) {
                $value_6 = $data->plan;
            }
            $dataArray['plan'] = $value_6;
        }
        if (array_key_exists('currentSeason', get_object_vars($data)) && null !== ($data->currentSeason ?? null)) {
            $value_7 = $data->currentSeason;
            if (is_object($data->currentSeason)) {
                $normalized_1 = $this->normalizer->normalize($data->currentSeason, 'json', $context);
                $value_7 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->currentSeason)) {
                $value_7 = $data->currentSeason;
            }
            $dataArray['currentSeason'] = $value_7;
        }
        if (array_key_exists('numberOfAvailableSeasons', get_object_vars($data)) && null !== ($data->numberOfAvailableSeasons ?? null)) {
            $value_8 = $data->numberOfAvailableSeasons;
            if (is_int($data->numberOfAvailableSeasons)) {
                $value_8 = $data->numberOfAvailableSeasons;
            } elseif (is_null($data->numberOfAvailableSeasons)) {
                $value_8 = $data->numberOfAvailableSeasons;
            }
            $dataArray['numberOfAvailableSeasons'] = $value_8;
        }
        if (array_key_exists('seasons', get_object_vars($data)) && null !== ($data->seasons ?? null)) {
            $values = [];
            foreach ($data->seasons as $value_9) {
                $normalized_2 = $value_9 === null ? null : $this->normalizer->normalize($value_9, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['seasons'] = $values;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated?->format('Y-m-d\TH:i:sP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_10) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_10;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Competition::class => false];
    }
}