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
class PenaltyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Penalty::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Penalty::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Penalty();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('player', $data) && $data['player'] !== null) {
            $value = $data['player'];
            if (is_array($data['player'])) {
                $value = $this->denormalizer->denormalize($data['player'], \ScoreWiz\FootballDataSdk\Model\PersonSummary::class, 'json', $context);
            } elseif (is_null($data['player'])) {
                $value = $data['player'];
            }
            $object->player = $value;
            unset($data['player']);
        }
        elseif (\array_key_exists('player', $data)) {
            $object->player = null;
            unset($data['player']);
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
        if (\array_key_exists('scored', $data) && $data['scored'] !== null) {
            $value_2 = $data['scored'];
            if (is_bool($data['scored'])) {
                $value_2 = $data['scored'];
            } elseif (is_null($data['scored'])) {
                $value_2 = $data['scored'];
            }
            $object->scored = $value_2;
            unset($data['scored']);
        }
        elseif (\array_key_exists('scored', $data)) {
            $object->scored = null;
            unset($data['scored']);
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
        if (array_key_exists('player', get_object_vars($data)) && null !== ($data->player ?? null)) {
            $value = $data->player;
            if (is_object($data->player)) {
                $normalized = $this->normalizer->normalize($data->player, 'json', $context);
                $value = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->player)) {
                $value = $data->player;
            }
            $dataArray['player'] = $value;
        }
        if (array_key_exists('team', get_object_vars($data)) && null !== ($data->team ?? null)) {
            $value_1 = $data->team;
            if (is_object($data->team)) {
                $normalized_1 = $this->normalizer->normalize($data->team, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->team)) {
                $value_1 = $data->team;
            }
            $dataArray['team'] = $value_1;
        }
        if (array_key_exists('scored', get_object_vars($data)) && null !== ($data->scored ?? null)) {
            $value_2 = $data->scored;
            if (is_bool($data->scored)) {
                $value_2 = $data->scored;
            } elseif (is_null($data->scored)) {
                $value_2 = $data->scored;
            }
            $dataArray['scored'] = $value_2;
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
        return [\ScoreWiz\FootballDataSdk\Model\Penalty::class => false];
    }
}