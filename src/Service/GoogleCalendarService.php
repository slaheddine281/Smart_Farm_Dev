<?php

namespace App\Service;

use App\Entity\EmployeeTask;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class GoogleCalendarService
{
    private Client $client;
    private string $tokenPath;

    public function __construct(ParameterBagInterface $params)
    {
        $this->client = new Client();
        
        // SSL Workaround for local Windows/XAMPP environments
        // This bypasses the certificate verification to avoid cURL error 60
        $httpClient = new \GuzzleHttp\Client(['verify' => false]);
        $this->client->setHttpClient($httpClient);

        $this->client->setApplicationName('Smart Farm Management');
        $this->client->setScopes(Calendar::CALENDAR_EVENTS);
        /** @var string $clientId */
        $clientId = $params->get('app.google_client_id');
        /** @var string $clientSecret */
        $clientSecret = $params->get('app.google_client_secret');
        /** @var string $redirectUri */
        $redirectUri = $params->get('app.google_redirect_uri');

        $this->client->setClientId($clientId);
        $this->client->setClientSecret($clientSecret);
        $this->client->setRedirectUri($redirectUri);
        $this->client->setAccessType('offline');
        $this->client->setPrompt('select_account consent');

        /** @var string $projectDir */
        $projectDir = $params->get('kernel.project_dir');
        $this->tokenPath = $projectDir . '/var/google_token.json';
        
        if (file_exists($this->tokenPath)) {
            try {
                $content = file_get_contents($this->tokenPath);
                $accessToken = $content ? json_decode($content, true) : null;
                if ($accessToken) {
                    $this->client->setAccessToken($accessToken);

                    if ($this->client->isAccessTokenExpired()) {
                        if ($this->client->getRefreshToken()) {
                            $this->client->fetchAccessTokenWithRefreshToken($this->client->getRefreshToken());
                            file_put_contents($this->tokenPath, json_encode($this->client->getAccessToken()));
                        }
                    }
                }
            } catch (\Throwable $e) {
                // If refresh fails, we just don't set the token.
                // The application will continue to work, but Google Calendar sync will be disabled.
                error_log("Google Calendar Refresh Error: " . $e->getMessage());
                // Do not call setAccessToken(null) as it triggers an InvalidArgumentException
            }
        }
    }

    public function getAuthUrl(): string
    {
        return $this->client->createAuthUrl();
    }

    public function authenticate(string $code): void
    {
        $accessToken = $this->client->fetchAccessTokenWithAuthCode($code);
        $this->client->setAccessToken($accessToken);
        file_put_contents($this->tokenPath, json_encode($accessToken));
    }

    public function isConnected(): bool
    {
        return !empty($this->client->getAccessToken()) && !$this->client->isAccessTokenExpired();
    }

    public function syncTask(EmployeeTask $task): ?string
    {
        error_log("Syncing task ID: " . $task->getId());
        if (!$this->isConnected()) {
            return null;
        }

        $service = new Calendar($this->client);
        
        $employee = $task->getEmployee();
        $title = sprintf("[%s] %s", 
            $employee ? $employee->getFirstName() . ' ' . $employee->getLastName() : 'Ferme',
            $task->getTaskDescription()
        );

        $eventData = [
            'summary' => $title,
            'description' => $task->getTaskDescription() . "\n\nDurée estimée: " . $task->getDurationHours() . "h",
            'start' => $this->createEventDateTime($task, true),
            'end' => $this->createEventDateTime($task, false),
        ];

        try {
            if ($task->getGoogleEventId()) {
                // Update existing event
                $event = $service->events->get('primary', $task->getGoogleEventId());
                $event->setSummary($eventData['summary']);
                $event->setDescription($eventData['description']);
                $event->setStart($eventData['start']);
                $event->setEnd($eventData['end']);
                
                $updatedEvent = $service->events->update('primary', $task->getGoogleEventId(), $event);
                return $updatedEvent->getId();
            } else {
                // Create new event
                $event = new Event($eventData);
                $createdEvent = $service->events->insert('primary', $event);
                return $createdEvent->getId();
            }
        } catch (\Exception $e) {
            error_log("Google Sync Error: " . $e->getMessage());
            return null;
        }
    }

    public function deleteTask(string $googleEventId): bool
    {
        if (!$this->isConnected()) {
            return false;
        }

        $service = new Calendar($this->client);
        try {
            $service->events->delete('primary', $googleEventId);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function createEventDateTime(EmployeeTask $task, bool $isStart): EventDateTime
    {
        $taskDate = $task->getTaskDate();
        $dateStr = $taskDate ? $taskDate->format('Y-m-d') : (new \DateTime())->format('Y-m-d');
        
        // Par défaut, si pas d'heure, 08:00 pour le début, 09:00 pour la fin
        $timeStr = $isStart ? '08:00:00' : '09:00:00';

        if ($task->getStartTime()) {
            $timeStr = $task->getStartTime()->format('H:i:s');
        }

        if (!$isStart) {
            if ($task->getEndTime()) {
                $timeStr = $task->getEndTime()->format('H:i:s');
            } else {
                // Calcul basé sur la durée si l'heure de fin est vide
                $start = $task->getStartTime() ? clone $task->getStartTime() : new \DateTime('08:00:00');
                if ($start instanceof \DateTime) {
                    $duration = $task->getDurationHours() ?? 1;
                    $start->modify('+' . round($duration * 60) . ' minutes');
                }
                $timeStr = $start->format('H:i:s');
            }
        }

        return new EventDateTime([
            'dateTime' => $dateStr . 'T' . $timeStr,
            'timeZone' => 'Africa/Tunis', // À ajuster selon le local de la ferme
        ]);
    }
}
