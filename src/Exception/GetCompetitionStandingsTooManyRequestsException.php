<?php

namespace ScoreWiz\FootballDataSdk\Exception;

class GetCompetitionStandingsTooManyRequestsException extends TooManyRequestsException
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
        parent::__construct('Request limit exceeded.');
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