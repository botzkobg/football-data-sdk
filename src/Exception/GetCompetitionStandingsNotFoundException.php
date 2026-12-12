<?php

namespace ScoreWiz\FootballDataSdk\Exception;

class GetCompetitionStandingsNotFoundException extends NotFoundException
{
    public function __construct(
        /**
         * @var \ScoreWiz\FootballDataSdk\Model\Error
         */
        private readonly \ScoreWiz\FootballDataSdk\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Resource not found.');
    }
    public function getError(): \ScoreWiz\FootballDataSdk\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}