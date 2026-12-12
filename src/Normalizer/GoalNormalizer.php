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
class GoalNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Goal::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Goal::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Goal();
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
        if (\array_key_exists('injuryTime', $data) && $data['injuryTime'] !== null) {
            $value_1 = $data['injuryTime'];
            if (is_int($data['injuryTime'])) {
                $value_1 = $data['injuryTime'];
            } elseif (is_null($data['injuryTime'])) {
                $value_1 = $data['injuryTime'];
            }
            $object->injuryTime = $value_1;
            unset($data['injuryTime']);
        }
        elseif (\array_key_exists('injuryTime', $data)) {
            $object->injuryTime = null;
            unset($data['injuryTime']);
        }
        if (\array_key_exists('type', $data) && $data['type'] !== null) {
            $value_2 = $data['type'];
            if (is_string($data['type'])) {
                $value_2 = $data['type'];
            } elseif (is_null($data['type'])) {
                $value_2 = $data['type'];
            }
            $object->type = $value_2;
            unset($data['type']);
        }
        elseif (\array_key_exists('type', $data)) {
            $object->type = null;
            unset($data['type']);
        }
        if (\array_key_exists('team', $data) && $data['team'] !== null) {
            $value_3 = $data['team'];
            if (is_array($data['team']) and \array_key_exists('id', $data['team']) and \array_key_exists('name', $data['team'])) {
                $value_3 = $this->denormalizer->denormalize($data['team'], \ScoreWiz\FootballDataSdk\Model\TeamShort::class, 'json', $context);
            } elseif (is_null($data['team'])) {
                $value_3 = $data['team'];
            }
            $object->team = $value_3;
            unset($data['team']);
        }
        elseif (\array_key_exists('team', $data)) {
            $object->team = null;
            unset($data['team']);
        }
        if (\array_key_exists('scorer', $data) && $data['scorer'] !== null) {
            $value_4 = $data['scorer'];
            if (is_array($data['scorer'])) {
                $value_4 = $this->denormalizer->denormalize($data['scorer'], \ScoreWiz\FootballDataSdk\Model\PersonSummary::class, 'json', $context);
            } elseif (is_null($data['scorer'])) {
                $value_4 = $data['scorer'];
            }
            $object->scorer = $value_4;
            unset($data['scorer']);
        }
        elseif (\array_key_exists('scorer', $data)) {
            $object->scorer = null;
            unset($data['scorer']);
        }
        if (\array_key_exists('assist', $data) && $data['assist'] !== null) {
            $value_5 = $data['assist'];
            if (is_array($data['assist'])) {
                $value_5 = $this->denormalizer->denormalize($data['assist'], \ScoreWiz\FootballDataSdk\Model\PersonSummary::class, 'json', $context);
            } elseif (is_null($data['assist'])) {
                $value_5 = $data['assist'];
            }
            $object->assist = $value_5;
            unset($data['assist']);
        }
        elseif (\array_key_exists('assist', $data)) {
            $object->assist = null;
            unset($data['assist']);
        }
        if (\array_key_exists('score', $data) && $data['score'] !== null) {
            $value_6 = $data['score'];
            if (is_array($data['score'])) {
                $value_6 = $this->denormalizer->denormalize($data['score'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['score'])) {
                $value_6 = $data['score'];
            }
            $object->score = $value_6;
            unset($data['score']);
        }
        elseif (\array_key_exists('score', $data)) {
            $object->score = null;
            unset($data['score']);
        }
        foreach ($data as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_7;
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
        if (array_key_exists('injuryTime', get_object_vars($data)) && null !== ($data->injuryTime ?? null)) {
            $value_1 = $data->injuryTime;
            if (is_int($data->injuryTime)) {
                $value_1 = $data->injuryTime;
            } elseif (is_null($data->injuryTime)) {
                $value_1 = $data->injuryTime;
            }
            $dataArray['injuryTime'] = $value_1;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $value_2 = $data->type;
            if (is_string($data->type)) {
                $value_2 = $data->type;
            } elseif (is_null($data->type)) {
                $value_2 = $data->type;
            }
            $dataArray['type'] = $value_2;
        }
        if (array_key_exists('team', get_object_vars($data)) && null !== ($data->team ?? null)) {
            $value_3 = $data->team;
            if (is_object($data->team)) {
                $normalized = $this->normalizer->normalize($data->team, 'json', $context);
                $value_3 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->team)) {
                $value_3 = $data->team;
            }
            $dataArray['team'] = $value_3;
        }
        if (array_key_exists('scorer', get_object_vars($data)) && null !== ($data->scorer ?? null)) {
            $value_4 = $data->scorer;
            if (is_object($data->scorer)) {
                $normalized_1 = $this->normalizer->normalize($data->scorer, 'json', $context);
                $value_4 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->scorer)) {
                $value_4 = $data->scorer;
            }
            $dataArray['scorer'] = $value_4;
        }
        if (array_key_exists('assist', get_object_vars($data)) && null !== ($data->assist ?? null)) {
            $value_5 = $data->assist;
            if (is_object($data->assist)) {
                $normalized_2 = $this->normalizer->normalize($data->assist, 'json', $context);
                $value_5 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->assist)) {
                $value_5 = $data->assist;
            }
            $dataArray['assist'] = $value_5;
        }
        if (array_key_exists('score', get_object_vars($data)) && null !== ($data->score ?? null)) {
            $value_6 = $data->score;
            if (is_object($data->score)) {
                $normalized_3 = $this->normalizer->normalize($data->score, 'json', $context);
                $value_6 = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_null($data->score)) {
                $value_6 = $data->score;
            }
            $dataArray['score'] = $value_6;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Goal::class => false];
    }
}