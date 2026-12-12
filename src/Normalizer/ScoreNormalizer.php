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
class ScoreNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Score::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Score::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Score();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('winner', $data) && $data['winner'] !== null) {
            $value = $data['winner'];
            if (is_string($data['winner'])) {
                $value = $data['winner'];
            } elseif (is_null($data['winner'])) {
                $value = $data['winner'];
            }
            $object->winner = $value;
            unset($data['winner']);
        }
        elseif (\array_key_exists('winner', $data)) {
            $object->winner = null;
            unset($data['winner']);
        }
        if (\array_key_exists('duration', $data) && $data['duration'] !== null) {
            $value_1 = $data['duration'];
            if (is_string($data['duration'])) {
                $value_1 = $data['duration'];
            } elseif (is_null($data['duration'])) {
                $value_1 = $data['duration'];
            }
            $object->duration = $value_1;
            unset($data['duration']);
        }
        elseif (\array_key_exists('duration', $data)) {
            $object->duration = null;
            unset($data['duration']);
        }
        if (\array_key_exists('fullTime', $data) && $data['fullTime'] !== null) {
            $value_2 = $data['fullTime'];
            if (is_array($data['fullTime'])) {
                $value_2 = $this->denormalizer->denormalize($data['fullTime'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['fullTime'])) {
                $value_2 = $data['fullTime'];
            }
            $object->fullTime = $value_2;
            unset($data['fullTime']);
        }
        elseif (\array_key_exists('fullTime', $data)) {
            $object->fullTime = null;
            unset($data['fullTime']);
        }
        if (\array_key_exists('halfTime', $data) && $data['halfTime'] !== null) {
            $value_3 = $data['halfTime'];
            if (is_array($data['halfTime'])) {
                $value_3 = $this->denormalizer->denormalize($data['halfTime'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['halfTime'])) {
                $value_3 = $data['halfTime'];
            }
            $object->halfTime = $value_3;
            unset($data['halfTime']);
        }
        elseif (\array_key_exists('halfTime', $data)) {
            $object->halfTime = null;
            unset($data['halfTime']);
        }
        if (\array_key_exists('regularTime', $data) && $data['regularTime'] !== null) {
            $value_4 = $data['regularTime'];
            if (is_array($data['regularTime'])) {
                $value_4 = $this->denormalizer->denormalize($data['regularTime'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['regularTime'])) {
                $value_4 = $data['regularTime'];
            }
            $object->regularTime = $value_4;
            unset($data['regularTime']);
        }
        elseif (\array_key_exists('regularTime', $data)) {
            $object->regularTime = null;
            unset($data['regularTime']);
        }
        if (\array_key_exists('extraTime', $data) && $data['extraTime'] !== null) {
            $value_5 = $data['extraTime'];
            if (is_array($data['extraTime'])) {
                $value_5 = $this->denormalizer->denormalize($data['extraTime'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['extraTime'])) {
                $value_5 = $data['extraTime'];
            }
            $object->extraTime = $value_5;
            unset($data['extraTime']);
        }
        elseif (\array_key_exists('extraTime', $data)) {
            $object->extraTime = null;
            unset($data['extraTime']);
        }
        if (\array_key_exists('penalties', $data) && $data['penalties'] !== null) {
            $value_6 = $data['penalties'];
            if (is_array($data['penalties'])) {
                $value_6 = $this->denormalizer->denormalize($data['penalties'], \ScoreWiz\FootballDataSdk\Model\ScoreLine::class, 'json', $context);
            } elseif (is_null($data['penalties'])) {
                $value_6 = $data['penalties'];
            }
            $object->penalties = $value_6;
            unset($data['penalties']);
        }
        elseif (\array_key_exists('penalties', $data)) {
            $object->penalties = null;
            unset($data['penalties']);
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
        $value = $data->winner;
        if (is_string($data->winner)) {
            $value = $data->winner;
        } elseif (is_null($data->winner)) {
            $value = $data->winner;
        }
        $dataArray['winner'] = $value;
        $value_1 = $data->duration;
        if (is_string($data->duration)) {
            $value_1 = $data->duration;
        } elseif (is_null($data->duration)) {
            $value_1 = $data->duration;
        }
        $dataArray['duration'] = $value_1;
        $value_2 = $data->fullTime;
        if (is_object($data->fullTime)) {
            $normalized = $this->normalizer->normalize($data->fullTime, 'json', $context);
            $value_2 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_null($data->fullTime)) {
            $value_2 = $data->fullTime;
        }
        $dataArray['fullTime'] = $value_2;
        $value_3 = $data->halfTime;
        if (is_object($data->halfTime)) {
            $normalized_1 = $this->normalizer->normalize($data->halfTime, 'json', $context);
            $value_3 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
        } elseif (is_null($data->halfTime)) {
            $value_3 = $data->halfTime;
        }
        $dataArray['halfTime'] = $value_3;
        if (array_key_exists('regularTime', get_object_vars($data)) && null !== ($data->regularTime ?? null)) {
            $value_4 = $data->regularTime;
            if (is_object($data->regularTime)) {
                $normalized_2 = $this->normalizer->normalize($data->regularTime, 'json', $context);
                $value_4 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->regularTime)) {
                $value_4 = $data->regularTime;
            }
            $dataArray['regularTime'] = $value_4;
        }
        if (array_key_exists('extraTime', get_object_vars($data)) && null !== ($data->extraTime ?? null)) {
            $value_5 = $data->extraTime;
            if (is_object($data->extraTime)) {
                $normalized_3 = $this->normalizer->normalize($data->extraTime, 'json', $context);
                $value_5 = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_null($data->extraTime)) {
                $value_5 = $data->extraTime;
            }
            $dataArray['extraTime'] = $value_5;
        }
        if (array_key_exists('penalties', get_object_vars($data)) && null !== ($data->penalties ?? null)) {
            $value_6 = $data->penalties;
            if (is_object($data->penalties)) {
                $normalized_4 = $this->normalizer->normalize($data->penalties, 'json', $context);
                $value_6 = \is_iterable($normalized_4) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_null($data->penalties)) {
                $value_6 = $data->penalties;
            }
            $dataArray['penalties'] = $value_6;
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
        return [\ScoreWiz\FootballDataSdk\Model\Score::class => false];
    }
}