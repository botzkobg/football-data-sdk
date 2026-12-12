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
class GetCompetitionMatchesResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('filters', $data) && $data['filters'] !== null) {
            $value = $data['filters'];
            if (is_array($data['filters'])) {
                $value = $this->denormalizer->denormalize($data['filters'], \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters::class, 'json', $context);
            } elseif (is_null($data['filters'])) {
                $value = $data['filters'];
            }
            $object->filters = $value;
            unset($data['filters']);
        }
        elseif (\array_key_exists('filters', $data)) {
            $object->filters = null;
            unset($data['filters']);
        }
        if (\array_key_exists('resultSet', $data) && $data['resultSet'] !== null) {
            $value_1 = $data['resultSet'];
            if (is_array($data['resultSet']) and \array_key_exists('count', $data['resultSet'])) {
                $value_1 = $this->denormalizer->denormalize($data['resultSet'], \ScoreWiz\FootballDataSdk\Model\ResultSet::class, 'json', $context);
            } elseif (is_null($data['resultSet'])) {
                $value_1 = $data['resultSet'];
            }
            $object->resultSet = $value_1;
            unset($data['resultSet']);
        }
        elseif (\array_key_exists('resultSet', $data)) {
            $object->resultSet = null;
            unset($data['resultSet']);
        }
        if (\array_key_exists('competition', $data) && $data['competition'] !== null) {
            $value_2 = $data['competition'];
            if (is_array($data['competition']) and \array_key_exists('id', $data['competition']) and \array_key_exists('name', $data['competition']) and \array_key_exists('code', $data['competition']) and (\array_key_exists('type', $data['competition']) and ($data['competition']['type'] == 'LEAGUE' or $data['competition']['type'] == 'LEAGUE_CUP' or $data['competition']['type'] == 'CUP' or $data['competition']['type'] == 'PLAYOFFS')) and \array_key_exists('emblem', $data['competition'])) {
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
        if (\array_key_exists('matches', $data) && $data['matches'] !== null) {
            $values = [];
            foreach ($data['matches'] as $value_3) {
                $values[] = $this->denormalizer->denormalize($value_3, \ScoreWiz\FootballDataSdk\Model\MatchSummary::class, 'json', $context);
            }
            $object->matches = $values;
            unset($data['matches']);
        }
        elseif (\array_key_exists('matches', $data)) {
            $object->matches = null;
            unset($data['matches']);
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
        if (array_key_exists('filters', get_object_vars($data)) && null !== ($data->filters ?? null)) {
            $value = $data->filters;
            if (is_object($data->filters)) {
                $normalized = $this->normalizer->normalize($data->filters, 'json', $context);
                $value = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->filters)) {
                $value = $data->filters;
            }
            $dataArray['filters'] = $value;
        }
        if (array_key_exists('resultSet', get_object_vars($data)) && null !== ($data->resultSet ?? null)) {
            $value_1 = $data->resultSet;
            if (is_object($data->resultSet)) {
                $normalized_1 = $this->normalizer->normalize($data->resultSet, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->resultSet)) {
                $value_1 = $data->resultSet;
            }
            $dataArray['resultSet'] = $value_1;
        }
        if (array_key_exists('competition', get_object_vars($data)) && null !== ($data->competition ?? null)) {
            $value_2 = $data->competition;
            if (is_object($data->competition)) {
                $normalized_2 = $this->normalizer->normalize($data->competition, 'json', $context);
                $value_2 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->competition)) {
                $value_2 = $data->competition;
            }
            $dataArray['competition'] = $value_2;
        }
        if (array_key_exists('matches', get_object_vars($data)) && null !== ($data->matches ?? null)) {
            $values = [];
            foreach ($data->matches as $value_3) {
                $normalized_3 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values[] = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['matches'] = $values;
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
        return [\ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse::class => false];
    }
}