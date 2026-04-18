<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class WhatsAppService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private LoggerInterface $logger,
        private string $accountSid,
        private string $authToken,
        private string $fromNumber
    ) {}

    public function sendWhatsAppMessage(string $to, string $message): bool
    {
        $url = sprintf('https://api.twilio.com/2010-04-01/Accounts/%s/Messages.json', $this->accountSid);

        try {
            $response = $this->httpClient->request('POST', $url, [
                'auth_basic' => [$this->accountSid, $this->authToken],
                'body' => [
                    'From' => $this->fromNumber,
                    'To' => 'whatsapp:' . $to,
                    'Body' => $message,
                ],
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode >= 200 && $statusCode < 300) {
                $this->logger->info(sprintf('WhatsApp message sent successfully to %s', $to));
                return true;
            }

            $this->logger->error(sprintf('Failed to send WhatsApp message to %s. Status code: %d. Response: %s', $to, $statusCode, $response->getContent(false)));
            return false;
        } catch (\Exception $e) {
            $this->logger->error(sprintf('Error sending WhatsApp message to %s: %s', $to, $e->getMessage()));
            return false;
        }
    }
}
