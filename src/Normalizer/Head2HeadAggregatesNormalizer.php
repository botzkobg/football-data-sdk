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
class Head2HeadAggregatesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Head2HeadAggregates::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Head2HeadAggregates::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Head2HeadAggregates();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('numberOfMatches', $data) && $data['numberOfMatches'] !== null) {
            $value = $data['numberOfMatches'];
            if (is_int($data['numberOfMatches'])) {
                $value = $data['numberOfMatches'];
            } elseif (is_null($data['numberOfMatches'])) {
                $value = $data['numberOfMatches'];
            }
            $object->numberOfMatches = $value;
            unset($data['numberOfMatches']);
        }
        elseif (\array_key_exists('numberOfMatches', $data)) {
            $object->numberOfMatches = null;
            unset($data['numberOfMatches']);
        }
        if (\array_key_exists('totalGoals', $data) && $data['totalGoals'] !== null) {
            $value_1 = $data['totalGoals'];
            if (is_int($data['totalGoals'])) {
                $value_1 = $data['totalGoals'];
            } elseif (is_null($data['totalGoals'])) {
                $value_1 = $data['totalGoals'];
            }
            $object->totalGoals = $value_1;
            unset($data['totalGoals']);
        }
        elseif (\array_key_exists('totalGoals', $data)) {
            $object->totalGoals = null;
            unset($data['totalGoals']);
        }
        if (\array_key_exists('homeTeam', $data) && $data['homeTeam'] !== null) {
            $value_2 = $data['homeTeam'];
            if (is_array($data['homeTeam'])) {
                $value_2 = $this->denormalizer->denormalize($data['homeTeam'], \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class, 'json', $context);
            } elseif (is_null($data['homeTeam'])) {
                $value_2 = $data['homeTeam'];
            }
            $object->homeTeam = $value_2;
            unset($data['homeTeam']);
        }
        elseif (\array_key_exists('homeTeam', $data)) {
            $object->homeTeam = null;
            unset($data['homeTeam']);
        }
        if (\array_key_exists('awayTeam', $data) && $data['awayTeam'] !== null) {
            $value_3 = $data['awayTeam'];
            if (is_array($data['awayTeam'])) {
                $value_3 = $this->denormalizer->denormalize($data['awayTeam'], \ScoreWiz\FootballDataSdk\Model\Head2HeadTeamAggregate::class, 'json', $context);
            } elseif (is_null($data['awayTeam'])) {
                $value_3 = $data['awayTeam'];
            }
            $object->awayTeam = $value_3;
            unset($data['awayTeam']);
        }
        elseif (\array_key_exists('awayTeam', $data)) {
            $object->awayTeam = null;
            unset($data['awayTeam']);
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
        if (array_key_exists('numberOfMatches', get_object_vars($data)) && null !== ($data->numberOfMatches ?? null)) {
            $value = $data->numberOfMatches;
            if (is_int($data->numberOfMatches)) {
                $value = $data->numberOfMatches;
            } elseif (is_null($data->numberOfMatches)) {
                $value = $data->numberOfMatches;
            }
            $dataArray['numberOfMatches'] = $value;
        }
        if (array_key_exists('totalGoals', get_object_vars($data)) && null !== ($data->totalGoals ?? null)) {
            $value_1 = $data->totalGoals;
            if (is_int($data->totalGoals)) {
                $value_1 = $data->totalGoals;
            } elseif (is_null($data->totalGoals)) {
                $value_1 = $data->totalGoals;
            }
            $dataArray['totalGoals'] = $value_1;
        }
        if (array_key_exists('homeTeam', get_object_vars($data)) && null !== ($data->homeTeam ?? null)) {
            $value_2 = $data->homeTeam;
            if (is_object($data->homeTeam)) {
                $normalized = $this->normalizer->normalize($data->homeTeam, 'json', $context);
                $value_2 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->homeTeam)) {
                $value_2 = $data->homeTeam;
            }
            $dataArray['homeTeam'] = $value_2;
        }
        if (array_key_exists('awayTeam', get_object_vars($data)) && null !== ($data->awayTeam ?? null)) {
            $value_3 = $data->awayTeam;
            if (is_object($data->awayTeam)) {
                $normalized_1 = $this->normalizer->normalize($data->awayTeam, 'json', $context);
                $value_3 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->awayTeam)) {
                $value_3 = $data->awayTeam;
            }
            $dataArray['awayTeam'] = $value_3;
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
        return [\ScoreWiz\FootballDataSdk\Model\Head2HeadAggregates::class => false];
    }
}