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
class GetCompetitionScorersFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('season', $data) && $data['season'] !== null) {
            $value = $data['season'];
            if (is_string($data['season'])) {
                $value = $data['season'];
            } elseif (is_null($data['season'])) {
                $value = $data['season'];
            }
            $object->season = $value;
            unset($data['season']);
        }
        elseif (\array_key_exists('season', $data)) {
            $object->season = null;
            unset($data['season']);
        }
        if (\array_key_exists('matchday', $data) && $data['matchday'] !== null) {
            $value_1 = $data['matchday'];
            if (is_string($data['matchday'])) {
                $value_1 = $data['matchday'];
            } elseif (is_null($data['matchday'])) {
                $value_1 = $data['matchday'];
            }
            $object->matchday = $value_1;
            unset($data['matchday']);
        }
        elseif (\array_key_exists('matchday', $data)) {
            $object->matchday = null;
            unset($data['matchday']);
        }
        if (\array_key_exists('limit', $data) && $data['limit'] !== null) {
            $value_2 = $data['limit'];
            if (is_int($data['limit'])) {
                $value_2 = $data['limit'];
            } elseif (is_null($data['limit'])) {
                $value_2 = $data['limit'];
            }
            $object->limit = $value_2;
            unset($data['limit']);
        }
        elseif (\array_key_exists('limit', $data)) {
            $object->limit = null;
            unset($data['limit']);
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
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $value = $data->season;
            if (is_string($data->season)) {
                $value = $data->season;
            } elseif (is_null($data->season)) {
                $value = $data->season;
            }
            $dataArray['season'] = $value;
        }
        if (array_key_exists('matchday', get_object_vars($data)) && null !== ($data->matchday ?? null)) {
            $value_1 = $data->matchday;
            if (is_string($data->matchday)) {
                $value_1 = $data->matchday;
            } elseif (is_null($data->matchday)) {
                $value_1 = $data->matchday;
            }
            $dataArray['matchday'] = $value_1;
        }
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null)) {
            $value_2 = $data->limit;
            if (is_int($data->limit)) {
                $value_2 = $data->limit;
            } elseif (is_null($data->limit)) {
                $value_2 = $data->limit;
            }
            $dataArray['limit'] = $value_2;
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
        return [\ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters::class => false];
    }
}