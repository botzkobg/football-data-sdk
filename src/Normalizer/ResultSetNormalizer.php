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
class ResultSetNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ResultSet::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ResultSet::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ResultSet();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('count', $data) && $data['count'] !== null) {
            $value = $data['count'];
            if (is_int($data['count'])) {
                $value = $data['count'];
            } elseif (is_null($data['count'])) {
                $value = $data['count'];
            }
            $object->count = $value;
            unset($data['count']);
        }
        elseif (\array_key_exists('count', $data)) {
            $object->count = null;
            unset($data['count']);
        }
        if (\array_key_exists('competitions', $data) && $data['competitions'] !== null) {
            $value_1 = $data['competitions'];
            if (is_string($data['competitions'])) {
                $value_1 = $data['competitions'];
            } elseif (is_null($data['competitions'])) {
                $value_1 = $data['competitions'];
            }
            $object->competitions = $value_1;
            unset($data['competitions']);
        }
        elseif (\array_key_exists('competitions', $data)) {
            $object->competitions = null;
            unset($data['competitions']);
        }
        if (\array_key_exists('first', $data) && $data['first'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['first']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['first'], 'Y-m-d');
            }
            $object->first = $date->setTime(0, 0, 0);
            unset($data['first']);
        }
        elseif (\array_key_exists('first', $data)) {
            $object->first = null;
            unset($data['first']);
        }
        if (\array_key_exists('last', $data) && $data['last'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['last']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['last'], 'Y-m-d');
            }
            $object->last = $date_1->setTime(0, 0, 0);
            unset($data['last']);
        }
        elseif (\array_key_exists('last', $data)) {
            $object->last = null;
            unset($data['last']);
        }
        if (\array_key_exists('played', $data) && $data['played'] !== null) {
            $value_2 = $data['played'];
            if (is_int($data['played'])) {
                $value_2 = $data['played'];
            } elseif (is_null($data['played'])) {
                $value_2 = $data['played'];
            }
            $object->played = $value_2;
            unset($data['played']);
        }
        elseif (\array_key_exists('played', $data)) {
            $object->played = null;
            unset($data['played']);
        }
        if (\array_key_exists('wins', $data) && $data['wins'] !== null) {
            $value_3 = $data['wins'];
            if (is_int($data['wins'])) {
                $value_3 = $data['wins'];
            } elseif (is_null($data['wins'])) {
                $value_3 = $data['wins'];
            }
            $object->wins = $value_3;
            unset($data['wins']);
        }
        elseif (\array_key_exists('wins', $data)) {
            $object->wins = null;
            unset($data['wins']);
        }
        if (\array_key_exists('draws', $data) && $data['draws'] !== null) {
            $value_4 = $data['draws'];
            if (is_int($data['draws'])) {
                $value_4 = $data['draws'];
            } elseif (is_null($data['draws'])) {
                $value_4 = $data['draws'];
            }
            $object->draws = $value_4;
            unset($data['draws']);
        }
        elseif (\array_key_exists('draws', $data)) {
            $object->draws = null;
            unset($data['draws']);
        }
        if (\array_key_exists('losses', $data) && $data['losses'] !== null) {
            $value_5 = $data['losses'];
            if (is_int($data['losses'])) {
                $value_5 = $data['losses'];
            } elseif (is_null($data['losses'])) {
                $value_5 = $data['losses'];
            }
            $object->losses = $value_5;
            unset($data['losses']);
        }
        elseif (\array_key_exists('losses', $data)) {
            $object->losses = null;
            unset($data['losses']);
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
        $value = $data->count;
        if (is_int($data->count)) {
            $value = $data->count;
        } elseif (is_null($data->count)) {
            $value = $data->count;
        }
        $dataArray['count'] = $value;
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $value_1 = $data->competitions;
            if (is_string($data->competitions)) {
                $value_1 = $data->competitions;
            } elseif (is_null($data->competitions)) {
                $value_1 = $data->competitions;
            }
            $dataArray['competitions'] = $value_1;
        }
        if (array_key_exists('first', get_object_vars($data)) && null !== ($data->first ?? null)) {
            $dataArray['first'] = $data->first?->format('Y-m-d');
        }
        if (array_key_exists('last', get_object_vars($data)) && null !== ($data->last ?? null)) {
            $dataArray['last'] = $data->last?->format('Y-m-d');
        }
        if (array_key_exists('played', get_object_vars($data)) && null !== ($data->played ?? null)) {
            $value_2 = $data->played;
            if (is_int($data->played)) {
                $value_2 = $data->played;
            } elseif (is_null($data->played)) {
                $value_2 = $data->played;
            }
            $dataArray['played'] = $value_2;
        }
        if (array_key_exists('wins', get_object_vars($data)) && null !== ($data->wins ?? null)) {
            $value_3 = $data->wins;
            if (is_int($data->wins)) {
                $value_3 = $data->wins;
            } elseif (is_null($data->wins)) {
                $value_3 = $data->wins;
            }
            $dataArray['wins'] = $value_3;
        }
        if (array_key_exists('draws', get_object_vars($data)) && null !== ($data->draws ?? null)) {
            $value_4 = $data->draws;
            if (is_int($data->draws)) {
                $value_4 = $data->draws;
            } elseif (is_null($data->draws)) {
                $value_4 = $data->draws;
            }
            $dataArray['draws'] = $value_4;
        }
        if (array_key_exists('losses', get_object_vars($data)) && null !== ($data->losses ?? null)) {
            $value_5 = $data->losses;
            if (is_int($data->losses)) {
                $value_5 = $data->losses;
            } elseif (is_null($data->losses)) {
                $value_5 = $data->losses;
            }
            $dataArray['losses'] = $value_5;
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
        return [\ScoreWiz\FootballDataSdk\Model\ResultSet::class => false];
    }
}