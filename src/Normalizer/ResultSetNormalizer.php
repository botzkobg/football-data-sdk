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
        if (\array_key_exists('count', $data)) {
            $object->count = $data['count'];
            unset($data['count']);
        }
        if (\array_key_exists('competitions', $data)) {
            $object->competitions = $data['competitions'];
            unset($data['competitions']);
        }
        if (\array_key_exists('first', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['first']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['first'], 'Y-m-d');
            }
            $object->first = $date->setTime(0, 0, 0);
            unset($data['first']);
        }
        if (\array_key_exists('last', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['last']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['last'], 'Y-m-d');
            }
            $object->last = $date_1->setTime(0, 0, 0);
            unset($data['last']);
        }
        if (\array_key_exists('played', $data)) {
            $object->played = $data['played'];
            unset($data['played']);
        }
        if (\array_key_exists('wins', $data)) {
            $object->wins = $data['wins'];
            unset($data['wins']);
        }
        if (\array_key_exists('draws', $data)) {
            $object->draws = $data['draws'];
            unset($data['draws']);
        }
        if (\array_key_exists('losses', $data)) {
            $object->losses = $data['losses'];
            unset($data['losses']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['count'] = $data->count;
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $dataArray['competitions'] = $data->competitions;
        }
        if (array_key_exists('first', get_object_vars($data)) && null !== ($data->first ?? null)) {
            $dataArray['first'] = $data->first->format('Y-m-d');
        }
        if (array_key_exists('last', get_object_vars($data)) && null !== ($data->last ?? null)) {
            $dataArray['last'] = $data->last->format('Y-m-d');
        }
        if (array_key_exists('played', get_object_vars($data)) && null !== ($data->played ?? null)) {
            $dataArray['played'] = $data->played;
        }
        if (array_key_exists('wins', get_object_vars($data)) && null !== ($data->wins ?? null)) {
            $dataArray['wins'] = $data->wins;
        }
        if (array_key_exists('draws', get_object_vars($data)) && null !== ($data->draws ?? null)) {
            $dataArray['draws'] = $data->draws;
        }
        if (array_key_exists('losses', get_object_vars($data)) && null !== ($data->losses ?? null)) {
            $dataArray['losses'] = $data->losses;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\ResultSet::class => false];
    }
}