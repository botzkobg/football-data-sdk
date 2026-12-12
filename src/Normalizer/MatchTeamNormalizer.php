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
class MatchTeamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\MatchTeam::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\MatchTeam::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\MatchTeam();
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
        if (\array_key_exists('shortName', $data) && $data['shortName'] !== null) {
            $value_2 = $data['shortName'];
            if (is_string($data['shortName'])) {
                $value_2 = $data['shortName'];
            } elseif (is_null($data['shortName'])) {
                $value_2 = $data['shortName'];
            }
            $object->shortName = $value_2;
            unset($data['shortName']);
        }
        elseif (\array_key_exists('shortName', $data)) {
            $object->shortName = null;
            unset($data['shortName']);
        }
        if (\array_key_exists('tla', $data) && $data['tla'] !== null) {
            $value_3 = $data['tla'];
            if (is_string($data['tla'])) {
                $value_3 = $data['tla'];
            } elseif (is_null($data['tla'])) {
                $value_3 = $data['tla'];
            }
            $object->tla = $value_3;
            unset($data['tla']);
        }
        elseif (\array_key_exists('tla', $data)) {
            $object->tla = null;
            unset($data['tla']);
        }
        if (\array_key_exists('crest', $data) && $data['crest'] !== null) {
            $value_4 = $data['crest'];
            if (is_string($data['crest'])) {
                $value_4 = $data['crest'];
            } elseif (is_null($data['crest'])) {
                $value_4 = $data['crest'];
            }
            $object->crest = $value_4;
            unset($data['crest']);
        }
        elseif (\array_key_exists('crest', $data)) {
            $object->crest = null;
            unset($data['crest']);
        }
        if (\array_key_exists('coach', $data) && $data['coach'] !== null) {
            $value_5 = $data['coach'];
            if (is_array($data['coach'])) {
                $value_5 = $this->denormalizer->denormalize($data['coach'], \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            } elseif (is_null($data['coach'])) {
                $value_5 = $data['coach'];
            }
            $object->coach = $value_5;
            unset($data['coach']);
        }
        elseif (\array_key_exists('coach', $data)) {
            $object->coach = null;
            unset($data['coach']);
        }
        if (\array_key_exists('leagueRank', $data) && $data['leagueRank'] !== null) {
            $value_6 = $data['leagueRank'];
            if (is_int($data['leagueRank'])) {
                $value_6 = $data['leagueRank'];
            } elseif (is_null($data['leagueRank'])) {
                $value_6 = $data['leagueRank'];
            }
            $object->leagueRank = $value_6;
            unset($data['leagueRank']);
        }
        elseif (\array_key_exists('leagueRank', $data)) {
            $object->leagueRank = null;
            unset($data['leagueRank']);
        }
        if (\array_key_exists('formation', $data) && $data['formation'] !== null) {
            $value_7 = $data['formation'];
            if (is_string($data['formation'])) {
                $value_7 = $data['formation'];
            } elseif (is_null($data['formation'])) {
                $value_7 = $data['formation'];
            }
            $object->formation = $value_7;
            unset($data['formation']);
        }
        elseif (\array_key_exists('formation', $data)) {
            $object->formation = null;
            unset($data['formation']);
        }
        if (\array_key_exists('lineup', $data) && $data['lineup'] !== null) {
            $values = [];
            foreach ($data['lineup'] as $value_8) {
                $values[] = $this->denormalizer->denormalize($value_8, \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            }
            $object->lineup = $values;
            unset($data['lineup']);
        }
        elseif (\array_key_exists('lineup', $data)) {
            $object->lineup = null;
            unset($data['lineup']);
        }
        if (\array_key_exists('bench', $data) && $data['bench'] !== null) {
            $values_1 = [];
            foreach ($data['bench'] as $value_9) {
                $values_1[] = $this->denormalizer->denormalize($value_9, \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            }
            $object->bench = $values_1;
            unset($data['bench']);
        }
        elseif (\array_key_exists('bench', $data)) {
            $object->bench = null;
            unset($data['bench']);
        }
        if (\array_key_exists('statistics', $data) && $data['statistics'] !== null) {
            $value_10 = $data['statistics'];
            if (is_array($data['statistics'])) {
                $value_10 = $this->denormalizer->denormalize($data['statistics'], \ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics::class, 'json', $context);
            } elseif (is_null($data['statistics'])) {
                $value_10 = $data['statistics'];
            }
            $object->statistics = $value_10;
            unset($data['statistics']);
        }
        elseif (\array_key_exists('statistics', $data)) {
            $object->statistics = null;
            unset($data['statistics']);
        }
        foreach ($data as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_11;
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
        if (array_key_exists('shortName', get_object_vars($data)) && null !== ($data->shortName ?? null)) {
            $value_2 = $data->shortName;
            if (is_string($data->shortName)) {
                $value_2 = $data->shortName;
            } elseif (is_null($data->shortName)) {
                $value_2 = $data->shortName;
            }
            $dataArray['shortName'] = $value_2;
        }
        if (array_key_exists('tla', get_object_vars($data)) && null !== ($data->tla ?? null)) {
            $value_3 = $data->tla;
            if (is_string($data->tla)) {
                $value_3 = $data->tla;
            } elseif (is_null($data->tla)) {
                $value_3 = $data->tla;
            }
            $dataArray['tla'] = $value_3;
        }
        if (array_key_exists('crest', get_object_vars($data)) && null !== ($data->crest ?? null)) {
            $value_4 = $data->crest;
            if (is_string($data->crest)) {
                $value_4 = $data->crest;
            } elseif (is_null($data->crest)) {
                $value_4 = $data->crest;
            }
            $dataArray['crest'] = $value_4;
        }
        if (array_key_exists('coach', get_object_vars($data)) && null !== ($data->coach ?? null)) {
            $value_5 = $data->coach;
            if (is_object($data->coach)) {
                $normalized = $this->normalizer->normalize($data->coach, 'json', $context);
                $value_5 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->coach)) {
                $value_5 = $data->coach;
            }
            $dataArray['coach'] = $value_5;
        }
        if (array_key_exists('leagueRank', get_object_vars($data)) && null !== ($data->leagueRank ?? null)) {
            $value_6 = $data->leagueRank;
            if (is_int($data->leagueRank)) {
                $value_6 = $data->leagueRank;
            } elseif (is_null($data->leagueRank)) {
                $value_6 = $data->leagueRank;
            }
            $dataArray['leagueRank'] = $value_6;
        }
        if (array_key_exists('formation', get_object_vars($data)) && null !== ($data->formation ?? null)) {
            $value_7 = $data->formation;
            if (is_string($data->formation)) {
                $value_7 = $data->formation;
            } elseif (is_null($data->formation)) {
                $value_7 = $data->formation;
            }
            $dataArray['formation'] = $value_7;
        }
        if (array_key_exists('lineup', get_object_vars($data)) && null !== ($data->lineup ?? null)) {
            $values = [];
            foreach ($data->lineup as $value_8) {
                $normalized_1 = $value_8 === null ? null : $this->normalizer->normalize($value_8, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['lineup'] = $values;
        }
        if (array_key_exists('bench', get_object_vars($data)) && null !== ($data->bench ?? null)) {
            $values_1 = [];
            foreach ($data->bench as $value_9) {
                $normalized_2 = $value_9 === null ? null : $this->normalizer->normalize($value_9, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['bench'] = $values_1;
        }
        if (array_key_exists('statistics', get_object_vars($data)) && null !== ($data->statistics ?? null)) {
            $value_10 = $data->statistics;
            if (is_object($data->statistics)) {
                $normalized_3 = $this->normalizer->normalize($data->statistics, 'json', $context);
                $value_10 = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_null($data->statistics)) {
                $value_10 = $data->statistics;
            }
            $dataArray['statistics'] = $value_10;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_11;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\MatchTeam::class => false];
    }
}