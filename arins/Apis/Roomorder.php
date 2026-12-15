<?php

namespace Arins\Apis;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use RuntimeException;
use UnexpectedValueException;

class Roomorder implements RoomorderInterface
{
    protected $client;
    protected $requestFactory;
    protected $endpoint;

    public function __construct(ClientInterface $client, RequestFactoryInterface $requestFactory)
    {
        $endpoint = config('services.meetroom.url');
        if (!is_string($endpoint) || trim($endpoint) === '') {
            throw new RuntimeException('MEETROOM_URL is not configured.');
        }

        $this->client = $client;
        $this->requestFactory = $requestFactory;
        $this->endpoint = $endpoint;
    }

    public function getDashboardData()
    {
        // $request = $this->requestFactory->createRequest('GET', $this->endpoint);
        $request = $this->requestFactory->createRequest('GET', $this->endpoint);
        $response = $this->client->sendRequest($request);

        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            throw new RuntimeException(
                'Meetroom endpoint returned HTTP '.$response->getStatusCode().'.'
            );
        }

        $body = (string) $response->getBody();
        $data = json_decode($body);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new UnexpectedValueException(
                'Meetroom endpoint returned invalid JSON: '.json_last_error_msg()
            );
        }

        return $data;
    }

}
