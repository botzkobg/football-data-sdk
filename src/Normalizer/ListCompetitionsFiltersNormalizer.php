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
class ListCompetitionsFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('client', $data) && $data['client'] !== null) {
            $value = $data['client'];
            if (is_string($data['client'])) {
                $value = $data['client'];
            } elseif (is_null($data['client'])) {
                $value = $data['client'];
            }
            $object->client = $value;
            unset($data['client']);
        }
        elseif (\array_key_exists('client', $data)) {
            $object->client = null;
            unset($data['client']);
        }
        if (\array_key_exists('areas', $data) && $data['areas'] !== null) {
            $value_1 = $data['areas'];
            if (is_string($data['areas'])) {
                $value_1 = $data['areas'];
            } elseif (is_null($data['areas'])) {
                $value_1 = $data['areas'];
            }
            $object->areas = $value_1;
            unset($data['areas']);
        }
        elseif (\array_key_exists('areas', $data)) {
            $object->areas = null;
            unset($data['areas']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('client', get_object_vars($data)) && null !== ($data->client ?? null)) {
            $value = $data->client;
            if (is_string($data->client)) {
                $value = $data->client;
            } elseif (is_null($data->client)) {
                $value = $data->client;
            }
            $dataArray['client'] = $value;
        }
        if (array_key_exists('areas', get_object_vars($data)) && null !== ($data->areas ?? null)) {
            $value_1 = $data->areas;
            if (is_string($data->areas)) {
                $value_1 = $data->areas;
            } elseif (is_null($data->areas)) {
                $value_1 = $data->areas;
            }
            $dataArray['areas'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\ListCompetitionsFilters::class => false];
    }
}