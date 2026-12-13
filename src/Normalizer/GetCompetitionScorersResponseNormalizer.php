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
class GetCompetitionScorersResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse();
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
        if (\array_key_exists('filters', $data) && $data['filters'] !== null) {
            $value_1 = $data['filters'];
            if (is_array($data['filters'])) {
                $value_1 = $this->denormalizer->denormalize($data['filters'], \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersFilters::class, 'json', $context);
            } elseif (is_null($data['filters'])) {
                $value_1 = $data['filters'];
            }
            $object->filters = $value_1;
            unset($data['filters']);
        }
        elseif (\array_key_exists('filters', $data)) {
            $object->filters = null;
            unset($data['filters']);
        }
        if (\array_key_exists('competition', $data) && $data['competition'] !== null) {
            $value_2 = $data['competition'];
            if (is_array($data['competition']) and \array_key_exists('id', $data['competition']) and \array_key_exists('name', $data['competition']) and \array_key_exists('code', $data['competition']) and (\array_key_exists('type', $data['competition']) and ($data['competition']['type'] == 'LEAGUE' or $data['competition']['type'] == 'LEAGUE_CUP' or $data['competition']['type'] == 'CUP' or $data['competition']['type'] == 'PLAYOFFS' or $data['competition']['type'] == 'SUPER_CUP')) and \array_key_exists('emblem', $data['competition'])) {
                $value_2 = $this->denormalizer->denormalize($data['competition'], \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class, 'json', $context);
            } elseif (is_null($data['competition'])) {
                $value_2 = $data['competition'];
            }
            $object->competition = $value_2;
            unset($data['competition']);
        }
        elseif (\array_key_exists('competition', $data)) {
            $object->competition = null;
            unset($data['competition']);
        }
        if (\array_key_exists('season', $data) && $data['season'] !== null) {
            $value_3 = $data['season'];
            if (is_array($data['season']) and \array_key_exists('id', $data['season']) and \array_key_exists('startDate', $data['season']) and \array_key_exists('endDate', $data['season']) and \array_key_exists('currentMatchday', $data['season']) and \array_key_exists('winner', $data['season'])) {
                $value_3 = $this->denormalizer->denormalize($data['season'], \ScoreWiz\FootballDataSdk\Model\Season::class, 'json', $context);
            } elseif (is_null($data['season'])) {
                $value_3 = $data['season'];
            }
            $object->season = $value_3;
            unset($data['season']);
        }
        elseif (\array_key_exists('season', $data)) {
            $object->season = null;
            unset($data['season']);
        }
        if (\array_key_exists('scorers', $data) && $data['scorers'] !== null) {
            $values = [];
            foreach ($data['scorers'] as $value_4) {
                $values[] = $this->denormalizer->denormalize($value_4, \ScoreWiz\FootballDataSdk\Model\Scorer::class, 'json', $context);
            }
            $object->scorers = $values;
            unset($data['scorers']);
        }
        elseif (\array_key_exists('scorers', $data)) {
            $object->scorers = null;
            unset($data['scorers']);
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
        if (array_key_exists('count', get_object_vars($data)) && null !== ($data->count ?? null)) {
            $value = $data->count;
            if (is_int($data->count)) {
                $value = $data->count;
            } elseif (is_null($data->count)) {
                $value = $data->count;
            }
            $dataArray['count'] = $value;
        }
        if (array_key_exists('filters', get_object_vars($data)) && null !== ($data->filters ?? null)) {
            $value_1 = $data->filters;
            if (is_object($data->filters)) {
                $normalized = $this->normalizer->normalize($data->filters, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->filters)) {
                $value_1 = $data->filters;
            }
            $dataArray['filters'] = $value_1;
        }
        if (array_key_exists('competition', get_object_vars($data)) && null !== ($data->competition ?? null)) {
            $value_2 = $data->competition;
            if (is_object($data->competition)) {
                $normalized_1 = $this->normalizer->normalize($data->competition, 'json', $context);
                $value_2 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->competition)) {
                $value_2 = $data->competition;
            }
            $dataArray['competition'] = $value_2;
        }
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $value_3 = $data->season;
            if (is_object($data->season)) {
                $normalized_2 = $this->normalizer->normalize($data->season, 'json', $context);
                $value_3 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->season)) {
                $value_3 = $data->season;
            }
            $dataArray['season'] = $value_3;
        }
        if (array_key_exists('scorers', get_object_vars($data)) && null !== ($data->scorers ?? null)) {
            $values = [];
            foreach ($data->scorers as $value_4) {
                $normalized_3 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values[] = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['scorers'] = $values;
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
        return [\ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse::class => false];
    }
}