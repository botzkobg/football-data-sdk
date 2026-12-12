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
class ListTeamsFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ListTeamsFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ListTeamsFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ListTeamsFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('limit', $data) && $data['limit'] !== null) {
            $value = $data['limit'];
            if (is_int($data['limit'])) {
                $value = $data['limit'];
            } elseif (is_null($data['limit'])) {
                $value = $data['limit'];
            }
            $object->limit = $value;
            unset($data['limit']);
        }
        elseif (\array_key_exists('limit', $data)) {
            $object->limit = null;
            unset($data['limit']);
        }
        if (\array_key_exists('offset', $data) && $data['offset'] !== null) {
            $value_1 = $data['offset'];
            if (is_int($data['offset'])) {
                $value_1 = $data['offset'];
            } elseif (is_null($data['offset'])) {
                $value_1 = $data['offset'];
            }
            $object->offset = $value_1;
            unset($data['offset']);
        }
        elseif (\array_key_exists('offset', $data)) {
            $object->offset = null;
            unset($data['offset']);
        }
        if (\array_key_exists('permission', $data) && $data['permission'] !== null) {
            $value_2 = $data['permission'];
            if (is_string($data['permission'])) {
                $value_2 = $data['permission'];
            } elseif (is_null($data['permission'])) {
                $value_2 = $data['permission'];
            }
            $object->permission = $value_2;
            unset($data['permission']);
        }
        elseif (\array_key_exists('permission', $data)) {
            $object->permission = null;
            unset($data['permission']);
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
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null)) {
            $value = $data->limit;
            if (is_int($data->limit)) {
                $value = $data->limit;
            } elseif (is_null($data->limit)) {
                $value = $data->limit;
            }
            $dataArray['limit'] = $value;
        }
        if (array_key_exists('offset', get_object_vars($data)) && null !== ($data->offset ?? null)) {
            $value_1 = $data->offset;
            if (is_int($data->offset)) {
                $value_1 = $data->offset;
            } elseif (is_null($data->offset)) {
                $value_1 = $data->offset;
            }
            $dataArray['offset'] = $value_1;
        }
        if (array_key_exists('permission', get_object_vars($data)) && null !== ($data->permission ?? null)) {
            $value_2 = $data->permission;
            if (is_string($data->permission)) {
                $value_2 = $data->permission;
            } elseif (is_null($data->permission)) {
                $value_2 = $data->permission;
            }
            $dataArray['permission'] = $value_2;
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
        return [\ScoreWiz\FootballDataSdk\Model\ListTeamsFilters::class => false];
    }
}