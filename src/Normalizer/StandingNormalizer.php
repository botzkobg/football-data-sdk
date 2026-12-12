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
class StandingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Standing::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Standing::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Standing();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('stage', $data) && $data['stage'] !== null) {
            $value = $data['stage'];
            if (is_string($data['stage'])) {
                $value = \ScoreWiz\FootballDataSdk\Model\Stage::from($data['stage']);
            } elseif (is_null($data['stage'])) {
                $value = $data['stage'];
            }
            $object->stage = $value;
            unset($data['stage']);
        }
        elseif (\array_key_exists('stage', $data)) {
            $object->stage = null;
            unset($data['stage']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $value_1 = $data['type'];
            if (is_string($data['type'])) {
                $value_1 = $data['type'];
            } elseif (is_null($data['type'])) {
                $value_1 = $data['type'];
            }
            $object->type = $value_1;
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $value_2 = $data['group'];
            if (is_string($data['group'])) {
                $value_2 = \ScoreWiz\FootballDataSdk\Model\Group::from($data['group']);
            } elseif (is_null($data['group'])) {
                $value_2 = $data['group'];
            }
            $object->group = $value_2;
            unset($data['group']);
        }
        elseif (\array_key_exists('group', $data)) {
            $object->group = null;
            unset($data['group']);
        }
        if (\array_key_exists('table', $data) && $data['table'] !== null) {
            $values = [];
            foreach ($data['table'] as $value_3) {
                $values[] = $this->denormalizer->denormalize($value_3, \ScoreWiz\FootballDataSdk\Model\TableRow::class, 'json', $context);
            }
            $object->table = $values;
            unset($data['table']);
        }
        elseif (\array_key_exists('table', $data)) {
            $object->table = null;
            unset($data['table']);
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
        if (array_key_exists('stage', get_object_vars($data)) && null !== ($data->stage ?? null)) {
            $value = $data->stage;
            if ($data->stage instanceof \ScoreWiz\FootballDataSdk\Model\Stage) {
                $value = $data->stage->value;
            } elseif (is_null($data->stage)) {
                $value = $data->stage;
            }
            $dataArray['stage'] = $value;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $value_1 = $data->type;
            if (is_string($data->type)) {
                $value_1 = $data->type;
            } elseif (is_null($data->type)) {
                $value_1 = $data->type;
            }
            $dataArray['type'] = $value_1;
        }
        if (array_key_exists('group', get_object_vars($data)) && null !== ($data->group ?? null)) {
            $value_2 = $data->group;
            if ($data->group instanceof \ScoreWiz\FootballDataSdk\Model\Group) {
                $value_2 = $data->group->value;
            } elseif (is_null($data->group)) {
                $value_2 = $data->group;
            }
            $dataArray['group'] = $value_2;
        }
        if (array_key_exists('table', get_object_vars($data)) && null !== ($data->table ?? null)) {
            $values = [];
            foreach ($data->table as $value_3) {
                $normalized = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['table'] = $values;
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
        return [\ScoreWiz\FootballDataSdk\Model\Standing::class => false];
    }
}