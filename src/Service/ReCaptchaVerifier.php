<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ReCaptchaVerifier
{
    private HttpClientInterface $httpClient;
    private string $secretKey;

    public function __construct(HttpClientInterface $httpClient, string $secretKey)
    {
        $this->httpClient = $httpClient;
        $this->secretKey = $secretKey;
    }

    public function verify(?string $response): bool
    {
        if (null === $response || empty($response)) {
            return false;
        }

        try {
            $verifyResponse = $this->httpClient->request('POST', 'https://www.google.com/recaptcha/api/siteverify', [
                'body' => [
                    'secret' => $this->secretKey,
                    'response' => $response,
                ],
            ]);

            $content = $verifyResponse->toArray();

            // v2 returns only success: true/false, no score
            return $content['success'] ?? false;
        } catch (\Exception $e) {
            return false;
        }
    }
}
