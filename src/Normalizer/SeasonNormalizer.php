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
class SeasonNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Season::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Season::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Season();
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
        if (\array_key_exists('startDate', $data) && $data['startDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['startDate']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d');
            }
            $object->startDate = $date->setTime(0, 0, 0);
            unset($data['startDate']);
        }
        elseif (\array_key_exists('startDate', $data)) {
            $object->startDate = null;
            unset($data['startDate']);
        }
        if (\array_key_exists('endDate', $data) && $data['endDate'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['endDate']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d');
            }
            $object->endDate = $date_1->setTime(0, 0, 0);
            unset($data['endDate']);
        }
        elseif (\array_key_exists('endDate', $data)) {
            $object->endDate = null;
            unset($data['endDate']);
        }
        if (\array_key_exists('currentMatchday', $data) && $data['currentMatchday'] !== null) {
            $value_1 = $data['currentMatchday'];
            if (is_int($data['currentMatchday'])) {
                $value_1 = $data['currentMatchday'];
            } elseif (is_null($data['currentMatchday'])) {
                $value_1 = $data['currentMatchday'];
            }
            $object->currentMatchday = $value_1;
            unset($data['currentMatchday']);
        }
        elseif (\array_key_exists('currentMatchday', $data)) {
            $object->currentMatchday = null;
            unset($data['currentMatchday']);
        }
        if (\array_key_exists('winner', $data) && $data['winner'] !== null) {
            $value_2 = $data['winner'];
            if (is_array($data['winner'])) {
                $value_2 = $this->denormalizer->denormalize($data['winner'], \ScoreWiz\FootballDataSdk\Model\Team::class, 'json', $context);
            } elseif (is_null($data['winner'])) {
                $value_2 = $data['winner'];
            }
            $object->winner = $value_2;
            unset($data['winner']);
        }
        elseif (\array_key_exists('winner', $data)) {
            $object->winner = null;
            unset($data['winner']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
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
        if (array_key_exists('startDate', get_object_vars($data)) && null !== ($data->startDate ?? null)) {
            $dataArray['startDate'] = $data->startDate?->format('Y-m-d');
        }
        if (array_key_exists('endDate', get_object_vars($data)) && null !== ($data->endDate ?? null)) {
            $dataArray['endDate'] = $data->endDate?->format('Y-m-d');
        }
        if (array_key_exists('currentMatchday', get_object_vars($data)) && null !== ($data->currentMatchday ?? null)) {
            $value_1 = $data->currentMatchday;
            if (is_int($data->currentMatchday)) {
                $value_1 = $data->currentMatchday;
            } elseif (is_null($data->currentMatchday)) {
                $value_1 = $data->currentMatchday;
            }
            $dataArray['currentMatchday'] = $value_1;
        }
        if (array_key_exists('winner', get_object_vars($data)) && null !== ($data->winner ?? null)) {
            $value_2 = $data->winner;
            if (is_object($data->winner)) {
                $normalized = $this->normalizer->normalize($data->winner, 'json', $context);
                $value_2 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->winner)) {
                $value_2 = $data->winner;
            }
            $dataArray['winner'] = $value_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Season::class => false];
    }
}