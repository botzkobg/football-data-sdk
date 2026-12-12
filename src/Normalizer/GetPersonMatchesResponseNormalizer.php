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
class GetPersonMatchesResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('filters', $data) && $data['filters'] !== null) {
            $value = $data['filters'];
            if (is_array($data['filters'])) {
                $value = $this->denormalizer->denormalize($data['filters'], \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters::class, 'json', $context);
            } elseif (is_null($data['filters'])) {
                $value = $data['filters'];
            }
            $object->filters = $value;
            unset($data['filters']);
        }
        elseif (\array_key_exists('filters', $data)) {
            $object->filters = null;
            unset($data['filters']);
        }
        if (\array_key_exists('resultSet', $data) && $data['resultSet'] !== null) {
            $value_1 = $data['resultSet'];
            if (is_array($data['resultSet']) and \array_key_exists('count', $data['resultSet'])) {
                $value_1 = $this->denormalizer->denormalize($data['resultSet'], \ScoreWiz\FootballDataSdk\Model\ResultSet::class, 'json', $context);
            } elseif (is_null($data['resultSet'])) {
                $value_1 = $data['resultSet'];
            }
            $object->resultSet = $value_1;
            unset($data['resultSet']);
        }
        elseif (\array_key_exists('resultSet', $data)) {
            $object->resultSet = null;
            unset($data['resultSet']);
        }
        if (\array_key_exists('aggregations', $data) && $data['aggregations'] !== null) {
            $value_2 = $data['aggregations'];
            if (is_array($data['aggregations']) and \array_key_exists('matchesOnPitch', $data['aggregations']) and \array_key_exists('startingXI', $data['aggregations']) and \array_key_exists('minutesPlayed', $data['aggregations']) and \array_key_exists('goals', $data['aggregations']) and \array_key_exists('ownGoals', $data['aggregations']) and \array_key_exists('assists', $data['aggregations']) and \array_key_exists('penalties', $data['aggregations']) and \array_key_exists('subbedOut', $data['aggregations']) and \array_key_exists('subbedIn', $data['aggregations']) and \array_key_exists('yellowCards', $data['aggregations']) and \array_key_exists('yellowRedCards', $data['aggregations']) and \array_key_exists('redCards', $data['aggregations'])) {
                $value_2 = $this->denormalizer->denormalize($data['aggregations'], \ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations::class, 'json', $context);
            } elseif (is_string($data['aggregations'])) {
                $value_2 = $data['aggregations'];
            } elseif (is_null($data['aggregations'])) {
                $value_2 = $data['aggregations'];
            }
            $object->aggregations = $value_2;
            unset($data['aggregations']);
        }
        elseif (\array_key_exists('aggregations', $data)) {
            $object->aggregations = null;
            unset($data['aggregations']);
        }
        if (\array_key_exists('person', $data) && $data['person'] !== null) {
            $value_3 = $data['person'];
            if (is_array($data['person'])) {
                $value_3 = $this->denormalizer->denormalize($data['person'], \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            } elseif (is_null($data['person'])) {
                $value_3 = $data['person'];
            }
            $object->person = $value_3;
            unset($data['person']);
        }
        elseif (\array_key_exists('person', $data)) {
            $object->person = null;
            unset($data['person']);
        }
        if (\array_key_exists('matches', $data) && $data['matches'] !== null) {
            $values = [];
            foreach ($data['matches'] as $value_4) {
                $values[] = $this->denormalizer->denormalize($value_4, \ScoreWiz\FootballDataSdk\Model\MatchSummary::class, 'json', $context);
            }
            $object->matches = $values;
            unset($data['matches']);
        }
        elseif (\array_key_exists('matches', $data)) {
            $object->matches = null;
            unset($data['matches']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('filters', get_object_vars($data)) && null !== ($data->filters ?? null)) {
            $value = $data->filters;
            if (is_object($data->filters)) {
                $normalized = $this->normalizer->normalize($data->filters, 'json', $context);
                $value = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->filters)) {
                $value = $data->filters;
            }
            $dataArray['filters'] = $value;
        }
        if (array_key_exists('resultSet', get_object_vars($data)) && null !== ($data->resultSet ?? null)) {
            $value_1 = $data->resultSet;
            if (is_object($data->resultSet)) {
                $normalized_1 = $this->normalizer->normalize($data->resultSet, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->resultSet)) {
                $value_1 = $data->resultSet;
            }
            $dataArray['resultSet'] = $value_1;
        }
        if (array_key_exists('aggregations', get_object_vars($data)) && null !== ($data->aggregations ?? null)) {
            $value_2 = $data->aggregations;
            if (is_object($data->aggregations)) {
                $normalized_2 = $this->normalizer->normalize($data->aggregations, 'json', $context);
                $value_2 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_string($data->aggregations)) {
                $value_2 = $data->aggregations;
            } elseif (is_null($data->aggregations)) {
                $value_2 = $data->aggregations;
            }
            $dataArray['aggregations'] = $value_2;
        }
        if (array_key_exists('person', get_object_vars($data)) && null !== ($data->person ?? null)) {
            $value_3 = $data->person;
            if (is_object($data->person)) {
                $normalized_3 = $this->normalizer->normalize($data->person, 'json', $context);
                $value_3 = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_null($data->person)) {
                $value_3 = $data->person;
            }
            $dataArray['person'] = $value_3;
        }
        if (array_key_exists('matches', get_object_vars($data)) && null !== ($data->matches ?? null)) {
            $values = [];
            foreach ($data->matches as $value_4) {
                $normalized_4 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values[] = \is_iterable($normalized_4) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['matches'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse::class => false];
    }
}