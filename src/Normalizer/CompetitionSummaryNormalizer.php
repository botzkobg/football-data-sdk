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
class CompetitionSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\CompetitionSummary();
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
        $dataArray['id'] = $data->id;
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
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class => false];
    }
}