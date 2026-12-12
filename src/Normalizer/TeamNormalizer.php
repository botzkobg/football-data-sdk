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
class TeamNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Team::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Team::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Team();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('area', $data) && $data['area'] !== null) {
            $value = $data['area'];
            if (is_array($data['area'])) {
                $value = $this->denormalizer->denormalize($data['area'], \ScoreWiz\FootballDataSdk\Model\AreaSummary::class, 'json', $context);
            } elseif (is_null($data['area'])) {
                $value = $data['area'];
            }
            $object->area = $value;
            unset($data['area']);
        }
        elseif (\array_key_exists('area', $data)) {
            $object->area = null;
            unset($data['area']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $value_1 = $data['id'];
            if (is_int($data['id'])) {
                $value_1 = $data['id'];
            } elseif (is_null($data['id'])) {
                $value_1 = $data['id'];
            }
            $object->id = $value_1;
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_2 = $data['name'];
            if (is_string($data['name'])) {
                $value_2 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_2 = $data['name'];
            }
            $object->name = $value_2;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('shortName', $data) && $data['shortName'] !== null) {
            $value_3 = $data['shortName'];
            if (is_string($data['shortName'])) {
                $value_3 = $data['shortName'];
            } elseif (is_null($data['shortName'])) {
                $value_3 = $data['shortName'];
            }
            $object->shortName = $value_3;
            unset($data['shortName']);
        }
        elseif (\array_key_exists('shortName', $data)) {
            $object->shortName = null;
            unset($data['shortName']);
        }
        if (\array_key_exists('tla', $data) && $data['tla'] !== null) {
            $value_4 = $data['tla'];
            if (is_string($data['tla'])) {
                $value_4 = $data['tla'];
            } elseif (is_null($data['tla'])) {
                $value_4 = $data['tla'];
            }
            $object->tla = $value_4;
            unset($data['tla']);
        }
        elseif (\array_key_exists('tla', $data)) {
            $object->tla = null;
            unset($data['tla']);
        }
        if (\array_key_exists('crest', $data) && $data['crest'] !== null) {
            $value_5 = $data['crest'];
            if (is_string($data['crest'])) {
                $value_5 = $data['crest'];
            } elseif (is_null($data['crest'])) {
                $value_5 = $data['crest'];
            }
            $object->crest = $value_5;
            unset($data['crest']);
        }
        elseif (\array_key_exists('crest', $data)) {
            $object->crest = null;
            unset($data['crest']);
        }
        if (\array_key_exists('address', $data) && $data['address'] !== null) {
            $value_6 = $data['address'];
            if (is_string($data['address'])) {
                $value_6 = $data['address'];
            } elseif (is_null($data['address'])) {
                $value_6 = $data['address'];
            }
            $object->address = $value_6;
            unset($data['address']);
        }
        elseif (\array_key_exists('address', $data)) {
            $object->address = null;
            unset($data['address']);
        }
        if (\array_key_exists('website', $data) && $data['website'] !== null) {
            $value_7 = $data['website'];
            if (is_string($data['website'])) {
                $value_7 = $data['website'];
            } elseif (is_null($data['website'])) {
                $value_7 = $data['website'];
            }
            $object->website = $value_7;
            unset($data['website']);
        }
        elseif (\array_key_exists('website', $data)) {
            $object->website = null;
            unset($data['website']);
        }
        if (\array_key_exists('founded', $data) && $data['founded'] !== null) {
            $value_8 = $data['founded'];
            if (is_int($data['founded'])) {
                $value_8 = $data['founded'];
            } elseif (is_null($data['founded'])) {
                $value_8 = $data['founded'];
            }
            $object->founded = $value_8;
            unset($data['founded']);
        }
        elseif (\array_key_exists('founded', $data)) {
            $object->founded = null;
            unset($data['founded']);
        }
        if (\array_key_exists('clubColors', $data) && $data['clubColors'] !== null) {
            $value_9 = $data['clubColors'];
            if (is_string($data['clubColors'])) {
                $value_9 = $data['clubColors'];
            } elseif (is_null($data['clubColors'])) {
                $value_9 = $data['clubColors'];
            }
            $object->clubColors = $value_9;
            unset($data['clubColors']);
        }
        elseif (\array_key_exists('clubColors', $data)) {
            $object->clubColors = null;
            unset($data['clubColors']);
        }
        if (\array_key_exists('venue', $data) && $data['venue'] !== null) {
            $value_10 = $data['venue'];
            if (is_string($data['venue'])) {
                $value_10 = $data['venue'];
            } elseif (is_null($data['venue'])) {
                $value_10 = $data['venue'];
            }
            $object->venue = $value_10;
            unset($data['venue']);
        }
        elseif (\array_key_exists('venue', $data)) {
            $object->venue = null;
            unset($data['venue']);
        }
        if (\array_key_exists('runningCompetitions', $data) && $data['runningCompetitions'] !== null) {
            $values = [];
            foreach ($data['runningCompetitions'] as $value_11) {
                $values[] = $this->denormalizer->denormalize($value_11, \ScoreWiz\FootballDataSdk\Model\CompetitionSummary::class, 'json', $context);
            }
            $object->runningCompetitions = $values;
            unset($data['runningCompetitions']);
        }
        elseif (\array_key_exists('runningCompetitions', $data)) {
            $object->runningCompetitions = null;
            unset($data['runningCompetitions']);
        }
        if (\array_key_exists('coach', $data) && $data['coach'] !== null) {
            $value_12 = $data['coach'];
            if (is_array($data['coach'])) {
                $value_12 = $this->denormalizer->denormalize($data['coach'], \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            } elseif (is_null($data['coach'])) {
                $value_12 = $data['coach'];
            }
            $object->coach = $value_12;
            unset($data['coach']);
        }
        elseif (\array_key_exists('coach', $data)) {
            $object->coach = null;
            unset($data['coach']);
        }
        if (\array_key_exists('squad', $data) && $data['squad'] !== null) {
            $values_1 = [];
            foreach ($data['squad'] as $value_13) {
                $values_1[] = $this->denormalizer->denormalize($value_13, \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            }
            $object->squad = $values_1;
            unset($data['squad']);
        }
        elseif (\array_key_exists('squad', $data)) {
            $object->squad = null;
            unset($data['squad']);
        }
        if (\array_key_exists('staff', $data) && $data['staff'] !== null) {
            $values_2 = [];
            foreach ($data['staff'] as $value_14) {
                $values_2[] = $this->denormalizer->denormalize($value_14, \ScoreWiz\FootballDataSdk\Model\Person::class, 'json', $context);
            }
            $object->staff = $values_2;
            unset($data['staff']);
        }
        elseif (\array_key_exists('staff', $data)) {
            $object->staff = null;
            unset($data['staff']);
        }
        if (\array_key_exists('contract', $data) && $data['contract'] !== null) {
            $value_15 = $data['contract'];
            if (is_array($data['contract'])) {
                $value_15 = $this->denormalizer->denormalize($data['contract'], \ScoreWiz\FootballDataSdk\Model\Contract::class, 'json', $context);
            } elseif (is_null($data['contract'])) {
                $value_15 = $data['contract'];
            }
            $object->contract = $value_15;
            unset($data['contract']);
        }
        elseif (\array_key_exists('contract', $data)) {
            $object->contract = null;
            unset($data['contract']);
        }
        if (\array_key_exists('lastUpdated', $data) && $data['lastUpdated'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date;
            unset($data['lastUpdated']);
        }
        elseif (\array_key_exists('lastUpdated', $data)) {
            $object->lastUpdated = null;
            unset($data['lastUpdated']);
        }
        foreach ($data as $key => $value_16) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_16;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('area', get_object_vars($data)) && null !== ($data->area ?? null)) {
            $value = $data->area;
            if (is_object($data->area)) {
                $normalized = $this->normalizer->normalize($data->area, 'json', $context);
                $value = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->area)) {
                $value = $data->area;
            }
            $dataArray['area'] = $value;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $value_1 = $data->id;
            if (is_int($data->id)) {
                $value_1 = $data->id;
            } elseif (is_null($data->id)) {
                $value_1 = $data->id;
            }
            $dataArray['id'] = $value_1;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_2 = $data->name;
            if (is_string($data->name)) {
                $value_2 = $data->name;
            } elseif (is_null($data->name)) {
                $value_2 = $data->name;
            }
            $dataArray['name'] = $value_2;
        }
        if (array_key_exists('shortName', get_object_vars($data)) && null !== ($data->shortName ?? null)) {
            $value_3 = $data->shortName;
            if (is_string($data->shortName)) {
                $value_3 = $data->shortName;
            } elseif (is_null($data->shortName)) {
                $value_3 = $data->shortName;
            }
            $dataArray['shortName'] = $value_3;
        }
        if (array_key_exists('tla', get_object_vars($data)) && null !== ($data->tla ?? null)) {
            $value_4 = $data->tla;
            if (is_string($data->tla)) {
                $value_4 = $data->tla;
            } elseif (is_null($data->tla)) {
                $value_4 = $data->tla;
            }
            $dataArray['tla'] = $value_4;
        }
        if (array_key_exists('crest', get_object_vars($data)) && null !== ($data->crest ?? null)) {
            $value_5 = $data->crest;
            if (is_string($data->crest)) {
                $value_5 = $data->crest;
            } elseif (is_null($data->crest)) {
                $value_5 = $data->crest;
            }
            $dataArray['crest'] = $value_5;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $value_6 = $data->address;
            if (is_string($data->address)) {
                $value_6 = $data->address;
            } elseif (is_null($data->address)) {
                $value_6 = $data->address;
            }
            $dataArray['address'] = $value_6;
        }
        if (array_key_exists('website', get_object_vars($data)) && null !== ($data->website ?? null)) {
            $value_7 = $data->website;
            if (is_string($data->website)) {
                $value_7 = $data->website;
            } elseif (is_null($data->website)) {
                $value_7 = $data->website;
            }
            $dataArray['website'] = $value_7;
        }
        if (array_key_exists('founded', get_object_vars($data)) && null !== ($data->founded ?? null)) {
            $value_8 = $data->founded;
            if (is_int($data->founded)) {
                $value_8 = $data->founded;
            } elseif (is_null($data->founded)) {
                $value_8 = $data->founded;
            }
            $dataArray['founded'] = $value_8;
        }
        if (array_key_exists('clubColors', get_object_vars($data)) && null !== ($data->clubColors ?? null)) {
            $value_9 = $data->clubColors;
            if (is_string($data->clubColors)) {
                $value_9 = $data->clubColors;
            } elseif (is_null($data->clubColors)) {
                $value_9 = $data->clubColors;
            }
            $dataArray['clubColors'] = $value_9;
        }
        if (array_key_exists('venue', get_object_vars($data)) && null !== ($data->venue ?? null)) {
            $value_10 = $data->venue;
            if (is_string($data->venue)) {
                $value_10 = $data->venue;
            } elseif (is_null($data->venue)) {
                $value_10 = $data->venue;
            }
            $dataArray['venue'] = $value_10;
        }
        if (array_key_exists('runningCompetitions', get_object_vars($data)) && null !== ($data->runningCompetitions ?? null)) {
            $values = [];
            foreach ($data->runningCompetitions as $value_11) {
                $normalized_1 = $value_11 === null ? null : $this->normalizer->normalize($value_11, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['runningCompetitions'] = $values;
        }
        if (array_key_exists('coach', get_object_vars($data)) && null !== ($data->coach ?? null)) {
            $value_12 = $data->coach;
            if (is_object($data->coach)) {
                $normalized_2 = $this->normalizer->normalize($data->coach, 'json', $context);
                $value_12 = \is_iterable($normalized_2) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_null($data->coach)) {
                $value_12 = $data->coach;
            }
            $dataArray['coach'] = $value_12;
        }
        if (array_key_exists('squad', get_object_vars($data)) && null !== ($data->squad ?? null)) {
            $values_1 = [];
            foreach ($data->squad as $value_13) {
                $normalized_3 = $value_13 === null ? null : $this->normalizer->normalize($value_13, 'json', $context);
                $values_1[] = \is_iterable($normalized_3) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['squad'] = $values_1;
        }
        if (array_key_exists('staff', get_object_vars($data)) && null !== ($data->staff ?? null)) {
            $values_2 = [];
            foreach ($data->staff as $value_14) {
                $normalized_4 = $value_14 === null ? null : $this->normalizer->normalize($value_14, 'json', $context);
                $values_2[] = \is_iterable($normalized_4) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['staff'] = $values_2;
        }
        if (array_key_exists('contract', get_object_vars($data)) && null !== ($data->contract ?? null)) {
            $value_15 = $data->contract;
            if (is_object($data->contract)) {
                $normalized_5 = $this->normalizer->normalize($data->contract, 'json', $context);
                $value_15 = \is_iterable($normalized_5) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_5) : $normalized_5;
            } elseif (is_null($data->contract)) {
                $value_15 = $data->contract;
            }
            $dataArray['contract'] = $value_15;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated?->format('Y-m-d\TH:i:sP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_16) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_16;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Team::class => false];
    }
}