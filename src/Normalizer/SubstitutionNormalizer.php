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
class SubstitutionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Substitution::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Substitution::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Substitution();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('minute', $data) && $data['minute'] !== null) {
            $value = $data['minute'];
            if (is_int($data['minute'])) {
                $value = $data['minute'];
            } elseif (is_null($data['minute'])) {
                $value = $data['minute'];
            }
            $object->minute = $value;
            unset($data['minute']);
        }
        elseif (\array_key_exists('minute', $data)) {
            $object->minute = null;
            unset($data['minute']);
        }
        if (\array_key_exists('team', $data) && $data['team'] !== null) {
            $value_1 = $data['team'];
            if (is_array($data['team']) and \array_key_exists('id', $data['team']) and \array_key_exists('name', $data['team'])) {
                $value_1 = $this->denormalizer->denormalize($data['team'], \ScoreWiz\FootballDataSdk\Model\TeamShort::class, 'json', $context);
            } elseif (is_null($data['team'])) {
                $value_1 = $data['team'];
            }
            $object->team = $value_1;
            unset($data['team']);
        }
        elseif (\array_key_exists('team', $data)) {
            $object->team = null;
            unset($data['team']);
        }
        if (\array_key_exists('playerOut', $data) && $data['playerOut'] !== null) {
            $value_2 = $data['playerOut'];
            if (is_array($data['playerOut'])) {
                $value_2 = $this->denormalizer->denormalize($data['playerOut'], \ScoreWiz\FootballDataSdk\Model\PersonSummary::class, 'json', $context);
            } elseif (is_null($data['playerOut'])) {
                $value_2 = $data['playerOut'];
            }
            $object->playerOut = $value_2;
            unset($data['playerOut']);
        }
        elseif (\array_key_exists('playerOut', $data)) {
            $object->playerOut = null;
            unset($data['playerOut']);
        }
        if (\array_key_exists('playerIn', $data) && $data['playerIn'] !== null) {
            $value_3 = $data['playerIn'];
            if (is_array($data['playerIn'])) {
                $value_3 = $this->denormalizer->denormalize($data['playerIn'], \ScoreWiz\FootballDataSdk\Model\PersonSummary::class, 'json', $context);
            } elseif (is_null($data['playerIn'])) {
                $value_3 = $data['playerIn'];
            }
            $object->playerIn = $value_3;
            unset($data['playerIn']);
        }
        elseif (\array_key_exists('playerIn', $data)) {
            $object->playerIn = null;
            unset($data['playerIn']);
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
        if (array_key_exists('minute', get_object_vars($data)) && null !== ($data->minute ?? null)) {
            $value = $data->minute;
            if (is_int($data->minute)) {
                $value = $data->minute;
            } elseif (is_null($data->minute)) {
                $value = $data->minute;
            }
            $dataArray['minute'] = $value;
        }
        if (array_key_exists('team', get_object_vars($data)) && null !== ($data->team ?? null)) {
            $value_1 = $data->team;
            if (is_object($data->team)) {
                $normalized = $this->normalizer->normalize($data->team, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->team)) {
                $value_1 = $data->team;
            }
            $dataArray['team'] = $value_1;
        }
        if (array_key_exists('playerOut', get_object_vars($data)) && null !== ($data->playerOut ?? null)) {
            $value_2 = $data->playerOut;
            if (is_object($data->playerOut)) {
                $normalized_1 = $this->normalizer->normalize($data->playerOut, 'json', $context);
                $value_2 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->playerOut)) {
                $value_2 = $data->playerOut;
            }
            $dataArray['playerOut'] = $value_2;
        }
        if (array_key_exists('playerIn', get_object_vars($data)) && null !== ($data->playerIn ?? null)) {
            $value_3 = $data->playerIn;
            if (is_object($data->playerIn)) {
                $normalized_2 = $this->normalizer->normalize($data->playerIn, 'json', $context);
                $value_3 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->playerIn)) {
                $value_3 = $data->playerIn;
            }
            $dataArray['playerIn'] = $value_3;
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
        return [\ScoreWiz\FootballDataSdk\Model\Substitution::class => false];
    }
}