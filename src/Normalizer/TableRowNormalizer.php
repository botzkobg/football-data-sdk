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
class TableRowNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\TableRow::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\TableRow::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\TableRow();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('position', $data) && $data['position'] !== null) {
            $value = $data['position'];
            if (is_int($data['position'])) {
                $value = $data['position'];
            } elseif (is_null($data['position'])) {
                $value = $data['position'];
            }
            $object->position = $value;
            unset($data['position']);
        }
        elseif (\array_key_exists('position', $data)) {
            $object->position = null;
            unset($data['position']);
        }
        if (\array_key_exists('team', $data) && $data['team'] !== null) {
            $value_1 = $data['team'];
            if (is_array($data['team']) and \array_key_exists('id', $data['team']) and \array_key_exists('name', $data['team']) and \array_key_exists('shortName', $data['team']) and \array_key_exists('tla', $data['team']) and \array_key_exists('crest', $data['team'])) {
                $value_1 = $this->denormalizer->denormalize($data['team'], \ScoreWiz\FootballDataSdk\Model\TeamSummary::class, 'json', $context);
            } elseif (is_null($data['team'])) {
                $value_1 = $data['team'];
            }
            $object->team = $value_1;
            unset($data['team']);
        }
        elseif (\array_key_exists('team', $data)) {
            $object->team = null;
            unset($data['team']);
        }
        if (\array_key_exists('playedGames', $data) && $data['playedGames'] !== null) {
            $value_2 = $data['playedGames'];
            if (is_int($data['playedGames'])) {
                $value_2 = $data['playedGames'];
            } elseif (is_null($data['playedGames'])) {
                $value_2 = $data['playedGames'];
            }
            $object->playedGames = $value_2;
            unset($data['playedGames']);
        }
        elseif (\array_key_exists('playedGames', $data)) {
            $object->playedGames = null;
            unset($data['playedGames']);
        }
        if (\array_key_exists('form', $data) && $data['form'] !== null) {
            $value_3 = $data['form'];
            if (is_string($data['form'])) {
                $value_3 = $data['form'];
            } elseif (is_null($data['form'])) {
                $value_3 = $data['form'];
            }
            $object->form = $value_3;
            unset($data['form']);
        }
        elseif (\array_key_exists('form', $data)) {
            $object->form = null;
            unset($data['form']);
        }
        if (\array_key_exists('won', $data) && $data['won'] !== null) {
            $value_4 = $data['won'];
            if (is_int($data['won'])) {
                $value_4 = $data['won'];
            } elseif (is_null($data['won'])) {
                $value_4 = $data['won'];
            }
            $object->won = $value_4;
            unset($data['won']);
        }
        elseif (\array_key_exists('won', $data)) {
            $object->won = null;
            unset($data['won']);
        }
        if (\array_key_exists('draw', $data) && $data['draw'] !== null) {
            $value_5 = $data['draw'];
            if (is_int($data['draw'])) {
                $value_5 = $data['draw'];
            } elseif (is_null($data['draw'])) {
                $value_5 = $data['draw'];
            }
            $object->draw = $value_5;
            unset($data['draw']);
        }
        elseif (\array_key_exists('draw', $data)) {
            $object->draw = null;
            unset($data['draw']);
        }
        if (\array_key_exists('lost', $data) && $data['lost'] !== null) {
            $value_6 = $data['lost'];
            if (is_int($data['lost'])) {
                $value_6 = $data['lost'];
            } elseif (is_null($data['lost'])) {
                $value_6 = $data['lost'];
            }
            $object->lost = $value_6;
            unset($data['lost']);
        }
        elseif (\array_key_exists('lost', $data)) {
            $object->lost = null;
            unset($data['lost']);
        }
        if (\array_key_exists('points', $data) && $data['points'] !== null) {
            $value_7 = $data['points'];
            if (is_int($data['points'])) {
                $value_7 = $data['points'];
            } elseif (is_null($data['points'])) {
                $value_7 = $data['points'];
            }
            $object->points = $value_7;
            unset($data['points']);
        }
        elseif (\array_key_exists('points', $data)) {
            $object->points = null;
            unset($data['points']);
        }
        if (\array_key_exists('goalsFor', $data) && $data['goalsFor'] !== null) {
            $value_8 = $data['goalsFor'];
            if (is_int($data['goalsFor'])) {
                $value_8 = $data['goalsFor'];
            } elseif (is_null($data['goalsFor'])) {
                $value_8 = $data['goalsFor'];
            }
            $object->goalsFor = $value_8;
            unset($data['goalsFor']);
        }
        elseif (\array_key_exists('goalsFor', $data)) {
            $object->goalsFor = null;
            unset($data['goalsFor']);
        }
        if (\array_key_exists('goalsAgainst', $data) && $data['goalsAgainst'] !== null) {
            $value_9 = $data['goalsAgainst'];
            if (is_int($data['goalsAgainst'])) {
                $value_9 = $data['goalsAgainst'];
            } elseif (is_null($data['goalsAgainst'])) {
                $value_9 = $data['goalsAgainst'];
            }
            $object->goalsAgainst = $value_9;
            unset($data['goalsAgainst']);
        }
        elseif (\array_key_exists('goalsAgainst', $data)) {
            $object->goalsAgainst = null;
            unset($data['goalsAgainst']);
        }
        if (\array_key_exists('goalDifference', $data) && $data['goalDifference'] !== null) {
            $value_10 = $data['goalDifference'];
            if (is_int($data['goalDifference'])) {
                $value_10 = $data['goalDifference'];
            } elseif (is_null($data['goalDifference'])) {
                $value_10 = $data['goalDifference'];
            }
            $object->goalDifference = $value_10;
            unset($data['goalDifference']);
        }
        elseif (\array_key_exists('goalDifference', $data)) {
            $object->goalDifference = null;
            unset($data['goalDifference']);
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
        if (array_key_exists('position', get_object_vars($data)) && null !== ($data->position ?? null)) {
            $value = $data->position;
            if (is_int($data->position)) {
                $value = $data->position;
            } elseif (is_null($data->position)) {
                $value = $data->position;
            }
            $dataArray['position'] = $value;
        }
        if (array_key_exists('team', get_object_vars($data)) && null !== ($data->team ?? null)) {
            $value_1 = $data->team;
            if (is_object($data->team)) {
                $normalized = $this->normalizer->normalize($data->team, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->team)) {
                $value_1 = $data->team;
            }
            $dataArray['team'] = $value_1;
        }
        if (array_key_exists('playedGames', get_object_vars($data)) && null !== ($data->playedGames ?? null)) {
            $value_2 = $data->playedGames;
            if (is_int($data->playedGames)) {
                $value_2 = $data->playedGames;
            } elseif (is_null($data->playedGames)) {
                $value_2 = $data->playedGames;
            }
            $dataArray['playedGames'] = $value_2;
        }
        if (array_key_exists('form', get_object_vars($data)) && null !== ($data->form ?? null)) {
            $value_3 = $data->form;
            if (is_string($data->form)) {
                $value_3 = $data->form;
            } elseif (is_null($data->form)) {
                $value_3 = $data->form;
            }
            $dataArray['form'] = $value_3;
        }
        if (array_key_exists('won', get_object_vars($data)) && null !== ($data->won ?? null)) {
            $value_4 = $data->won;
            if (is_int($data->won)) {
                $value_4 = $data->won;
            } elseif (is_null($data->won)) {
                $value_4 = $data->won;
            }
            $dataArray['won'] = $value_4;
        }
        if (array_key_exists('draw', get_object_vars($data)) && null !== ($data->draw ?? null)) {
            $value_5 = $data->draw;
            if (is_int($data->draw)) {
                $value_5 = $data->draw;
            } elseif (is_null($data->draw)) {
                $value_5 = $data->draw;
            }
            $dataArray['draw'] = $value_5;
        }
        if (array_key_exists('lost', get_object_vars($data)) && null !== ($data->lost ?? null)) {
            $value_6 = $data->lost;
            if (is_int($data->lost)) {
                $value_6 = $data->lost;
            } elseif (is_null($data->lost)) {
                $value_6 = $data->lost;
            }
            $dataArray['lost'] = $value_6;
        }
        if (array_key_exists('points', get_object_vars($data)) && null !== ($data->points ?? null)) {
            $value_7 = $data->points;
            if (is_int($data->points)) {
                $value_7 = $data->points;
            } elseif (is_null($data->points)) {
                $value_7 = $data->points;
            }
            $dataArray['points'] = $value_7;
        }
        if (array_key_exists('goalsFor', get_object_vars($data)) && null !== ($data->goalsFor ?? null)) {
            $value_8 = $data->goalsFor;
            if (is_int($data->goalsFor)) {
                $value_8 = $data->goalsFor;
            } elseif (is_null($data->goalsFor)) {
                $value_8 = $data->goalsFor;
            }
            $dataArray['goalsFor'] = $value_8;
        }
        if (array_key_exists('goalsAgainst', get_object_vars($data)) && null !== ($data->goalsAgainst ?? null)) {
            $value_9 = $data->goalsAgainst;
            if (is_int($data->goalsAgainst)) {
                $value_9 = $data->goalsAgainst;
            } elseif (is_null($data->goalsAgainst)) {
                $value_9 = $data->goalsAgainst;
            }
            $dataArray['goalsAgainst'] = $value_9;
        }
        if (array_key_exists('goalDifference', get_object_vars($data)) && null !== ($data->goalDifference ?? null)) {
            $value_10 = $data->goalDifference;
            if (is_int($data->goalDifference)) {
                $value_10 = $data->goalDifference;
            } elseif (is_null($data->goalDifference)) {
                $value_10 = $data->goalDifference;
            }
            $dataArray['goalDifference'] = $value_10;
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
        return [\ScoreWiz\FootballDataSdk\Model\TableRow::class => false];
    }
}