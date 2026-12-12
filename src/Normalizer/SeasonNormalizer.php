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
class SeasonNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Season::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Season::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Season();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('startDate', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['startDate']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d');
            }
            $object->startDate = $date->setTime(0, 0, 0);
            unset($data['startDate']);
        }
        if (\array_key_exists('endDate', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['endDate']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d');
            }
            $object->endDate = $date_1->setTime(0, 0, 0);
            unset($data['endDate']);
        }
        if (\array_key_exists('currentMatchday', $data) && $data['currentMatchday'] !== null) {
            $value = $data['currentMatchday'];
            if (is_int($data['currentMatchday'])) {
                $value = $data['currentMatchday'];
            } elseif (is_null($data['currentMatchday'])) {
                $value = $data['currentMatchday'];
            }
            $object->currentMatchday = $value;
            unset($data['currentMatchday']);
        }
        elseif (\array_key_exists('currentMatchday', $data)) {
            $object->currentMatchday = null;
            unset($data['currentMatchday']);
        }
        if (\array_key_exists('winner', $data) && $data['winner'] !== null) {
            $value_1 = $data['winner'];
            if (is_array($data['winner']) and \array_key_exists('id', $data['winner']) and \array_key_exists('name', $data['winner']) and \array_key_exists('shortName', $data['winner']) and \array_key_exists('tla', $data['winner']) and \array_key_exists('crest', $data['winner'])) {
                $value_1 = $this->denormalizer->denormalize($data['winner'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
            } elseif (is_null($data['winner'])) {
                $value_1 = $data['winner'];
            }
            $object->winner = $value_1;
            unset($data['winner']);
        }
        elseif (\array_key_exists('winner', $data)) {
            $object->winner = null;
            unset($data['winner']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['id'] = $data->id;
        $dataArray['startDate'] = $data->startDate->format('Y-m-d');
        $dataArray['endDate'] = $data->endDate->format('Y-m-d');
        $value = $data->currentMatchday;
        if (is_int($data->currentMatchday)) {
            $value = $data->currentMatchday;
        } elseif (is_null($data->currentMatchday)) {
            $value = $data->currentMatchday;
        }
        $dataArray['currentMatchday'] = $value;
        $value_1 = $data->winner;
        if (is_object($data->winner)) {
            $normalized = $this->normalizer->normalize($data->winner, 'json', $context);
            $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
        } elseif (is_null($data->winner)) {
            $value_1 = $data->winner;
        }
        $dataArray['winner'] = $value_1;
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Season::class => false];
    }
}