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
class ListCompetitionsResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('count', $data) && $data['count'] !== null) {
            $value = $data['count'];
            if (is_int($data['count'])) {
                $value = $data['count'];
            } elseif (is_null($data['count'])) {
                $value = $data['count'];
            }
            $object->count = $value;
            unset($data['count']);
        }
        elseif (\array_key_exists('count', $data)) {
            $object->count = null;
            unset($data['count']);
        }
        if (\array_key_exists('filters', $data) && $data['filters'] !== null) {
            $value_1 = $data['filters'];
            if (is_array($data['filters'])) {
                $value_1 = $this->denormalizer->denormalize($data['filters'], \ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters::class, 'json', $context);
            } elseif (is_null($data['filters'])) {
                $value_1 = $data['filters'];
            }
            $object->filters = $value_1;
            unset($data['filters']);
        }
        elseif (\array_key_exists('filters', $data)) {
            $object->filters = null;
            unset($data['filters']);
        }
        if (\array_key_exists('competitions', $data) && $data['competitions'] !== null) {
            $values = [];
            foreach ($data['competitions'] as $value_2) {
                $values[] = $this->denormalizer->denormalize($value_2, \ScoreWiz\FootballDataSdk\Model\Competition::class, 'json', $context);
            }
            $object->competitions = $values;
            unset($data['competitions']);
        }
        elseif (\array_key_exists('competitions', $data)) {
            $object->competitions = null;
            unset($data['competitions']);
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
        if (array_key_exists('count', get_object_vars($data)) && null !== ($data->count ?? null)) {
            $value = $data->count;
            if (is_int($data->count)) {
                $value = $data->count;
            } elseif (is_null($data->count)) {
                $value = $data->count;
            }
            $dataArray['count'] = $value;
        }
        if (array_key_exists('filters', get_object_vars($data)) && null !== ($data->filters ?? null)) {
            $value_1 = $data->filters;
            if (is_object($data->filters)) {
                $normalized = $this->normalizer->normalize($data->filters, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->filters)) {
                $value_1 = $data->filters;
            }
            $dataArray['filters'] = $value_1;
        }
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $values = [];
            foreach ($data->competitions as $value_2) {
                $normalized_1 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['competitions'] = $values;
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
        return [\ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse::class => false];
    }
}