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
class ScorerNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Scorer::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Scorer::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Scorer();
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
                $value = $this->denormalizer->denormalize($data['player'], \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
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
            if (is_array($data['team'])) {
                $value_1 = $this->denormalizer->denormalize($data['team'], \ScoreWiz\FootballDataSdk\Model\Team::class, 'json', $context);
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
        if (\array_key_exists('playedMatches', $data) && $data['playedMatches'] !== null) {
            $value_2 = $data['playedMatches'];
            if (is_int($data['playedMatches'])) {
                $value_2 = $data['playedMatches'];
            } elseif (is_null($data['playedMatches'])) {
                $value_2 = $data['playedMatches'];
            }
            $object->playedMatches = $value_2;
            unset($data['playedMatches']);
        }
        elseif (\array_key_exists('playedMatches', $data)) {
            $object->playedMatches = null;
            unset($data['playedMatches']);
        }
        if (\array_key_exists('goals', $data) && $data['goals'] !== null) {
            $value_3 = $data['goals'];
            if (is_int($data['goals'])) {
                $value_3 = $data['goals'];
            } elseif (is_null($data['goals'])) {
                $value_3 = $data['goals'];
            }
            $object->goals = $value_3;
            unset($data['goals']);
        }
        elseif (\array_key_exists('goals', $data)) {
            $object->goals = null;
            unset($data['goals']);
        }
        if (\array_key_exists('assists', $data) && $data['assists'] !== null) {
            $value_4 = $data['assists'];
            if (is_int($data['assists'])) {
                $value_4 = $data['assists'];
            } elseif (is_null($data['assists'])) {
                $value_4 = $data['assists'];
            }
            $object->assists = $value_4;
            unset($data['assists']);
        }
        elseif (\array_key_exists('assists', $data)) {
            $object->assists = null;
            unset($data['assists']);
        }
        if (\array_key_exists('penalties', $data) && $data['penalties'] !== null) {
            $value_5 = $data['penalties'];
            if (is_int($data['penalties'])) {
                $value_5 = $data['penalties'];
            } elseif (is_null($data['penalties'])) {
                $value_5 = $data['penalties'];
            }
            $object->penalties = $value_5;
            unset($data['penalties']);
        }
        elseif (\array_key_exists('penalties', $data)) {
            $object->penalties = null;
            unset($data['penalties']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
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
        if (array_key_exists('playedMatches', get_object_vars($data)) && null !== ($data->playedMatches ?? null)) {
            $value_2 = $data->playedMatches;
            if (is_int($data->playedMatches)) {
                $value_2 = $data->playedMatches;
            } elseif (is_null($data->playedMatches)) {
                $value_2 = $data->playedMatches;
            }
            $dataArray['playedMatches'] = $value_2;
        }
        if (array_key_exists('goals', get_object_vars($data)) && null !== ($data->goals ?? null)) {
            $value_3 = $data->goals;
            if (is_int($data->goals)) {
                $value_3 = $data->goals;
            } elseif (is_null($data->goals)) {
                $value_3 = $data->goals;
            }
            $dataArray['goals'] = $value_3;
        }
        if (array_key_exists('assists', get_object_vars($data)) && null !== ($data->assists ?? null)) {
            $value_4 = $data->assists;
            if (is_int($data->assists)) {
                $value_4 = $data->assists;
            } elseif (is_null($data->assists)) {
                $value_4 = $data->assists;
            }
            $dataArray['assists'] = $value_4;
        }
        if (array_key_exists('penalties', get_object_vars($data)) && null !== ($data->penalties ?? null)) {
            $value_5 = $data->penalties;
            if (is_int($data->penalties)) {
                $value_5 = $data->penalties;
            } elseif (is_null($data->penalties)) {
                $value_5 = $data->penalties;
            }
            $dataArray['penalties'] = $value_5;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Scorer::class => false];
    }
}