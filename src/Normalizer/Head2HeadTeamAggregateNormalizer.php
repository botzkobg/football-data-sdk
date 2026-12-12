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
class Head2HeadTeamAggregateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $value = $data['id'];
            if (is_int($data['id'])) {
                $value = $data['id'];
            } elseif (is_null($data['id'])) {
                $value = $data['id'];
            }
            $object->id = $value;
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_1 = $data['name'];
            if (is_string($data['name'])) {
                $value_1 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_1 = $data['name'];
            }
            $object->name = $value_1;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('wins', $data) && $data['wins'] !== null) {
            $value_2 = $data['wins'];
            if (is_int($data['wins'])) {
                $value_2 = $data['wins'];
            } elseif (is_null($data['wins'])) {
                $value_2 = $data['wins'];
            }
            $object->wins = $value_2;
            unset($data['wins']);
        }
        elseif (\array_key_exists('wins', $data)) {
            $object->wins = null;
            unset($data['wins']);
        }
        if (\array_key_exists('draws', $data) && $data['draws'] !== null) {
            $value_3 = $data['draws'];
            if (is_int($data['draws'])) {
                $value_3 = $data['draws'];
            } elseif (is_null($data['draws'])) {
                $value_3 = $data['draws'];
            }
            $object->draws = $value_3;
            unset($data['draws']);
        }
        elseif (\array_key_exists('draws', $data)) {
            $object->draws = null;
            unset($data['draws']);
        }
        if (\array_key_exists('losses', $data) && $data['losses'] !== null) {
            $value_4 = $data['losses'];
            if (is_int($data['losses'])) {
                $value_4 = $data['losses'];
            } elseif (is_null($data['losses'])) {
                $value_4 = $data['losses'];
            }
            $object->losses = $value_4;
            unset($data['losses']);
        }
        elseif (\array_key_exists('losses', $data)) {
            $object->losses = null;
            unset($data['losses']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $value = $data->id;
            if (is_int($data->id)) {
                $value = $data->id;
            } elseif (is_null($data->id)) {
                $value = $data->id;
            }
            $dataArray['id'] = $value;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_1 = $data->name;
            if (is_string($data->name)) {
                $value_1 = $data->name;
            } elseif (is_null($data->name)) {
                $value_1 = $data->name;
            }
            $dataArray['name'] = $value_1;
        }
        if (array_key_exists('wins', get_object_vars($data)) && null !== ($data->wins ?? null)) {
            $value_2 = $data->wins;
            if (is_int($data->wins)) {
                $value_2 = $data->wins;
            } elseif (is_null($data->wins)) {
                $value_2 = $data->wins;
            }
            $dataArray['wins'] = $value_2;
        }
        if (array_key_exists('draws', get_object_vars($data)) && null !== ($data->draws ?? null)) {
            $value_3 = $data->draws;
            if (is_int($data->draws)) {
                $value_3 = $data->draws;
            } elseif (is_null($data->draws)) {
                $value_3 = $data->draws;
            }
            $dataArray['draws'] = $value_3;
        }
        if (array_key_exists('losses', get_object_vars($data)) && null !== ($data->losses ?? null)) {
            $value_4 = $data->losses;
            if (is_int($data->losses)) {
                $value_4 = $data->losses;
            } elseif (is_null($data->losses)) {
                $value_4 = $data->losses;
            }
            $dataArray['losses'] = $value_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class => false];
    }
}