<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use App\Entity\IrrigationSystem;
use Psr\Log\LoggerInterface;

class SmartIrrigationService
{
    private HttpClientInterface $httpClient;
    private LoggerInterface $logger;
    // Remplacez par votre propre clé d'API si nécessaire
    private string $apiKey = 'bd5e378503939ddaee76f12ad7a97608'; 

    public function __construct(HttpClientInterface $httpClient, LoggerInterface $logger)
    {
        $this->httpClient = $httpClient;
        $this->logger = $logger;
    }

    /**
     * Analyse les données météo et l'humidité du sol pour recommander l'irrigation
     * @return array<string, mixed>
     */
    public function analyzeAndPredict(IrrigationSystem $system): array
    {
        $lat = (float) ($system->getLatitude() ?? 36.8065); // Tunis par défaut
        $lon = (float) ($system->getLongitude() ?? 10.1815);

        // 1. Récupérer les données météo (OpenWeatherMap)
        $weatherData = $this->getWeatherData($lat, $lon);
        
        $willRain = false;
        $rainProbability = 0;
        
        if ($weatherData) {
            // Vérifier s'il va pleuvoir aujourd'hui
            $weatherMain = strtolower($weatherData['weather'][0]['main'] ?? '');
            if (in_array($weatherMain, ['rain', 'drizzle', 'thunderstorm'])) {
                $willRain = true;
                $rainProbability = 80;
            }
        }

        // 2. Analyser les capteurs de sol associés (IA prédictive basique)
        $avgHumidity = 0;
        $sensors = $system->getSoilSensors();
        if (count($sensors) > 0) {
            $totalHumidity = 0;
            foreach ($sensors as $sensor) {
                // Si on a une propriété d'humidité
                if (method_exists($sensor, 'getSoilMoisture')) {
                    $totalHumidity += $sensor->getSoilMoisture();
                }
            }
            $avgHumidity = $totalHumidity / count($sensors);
        } else {
            // Humidité par défaut pour la démo
            $avgHumidity = rand(30, 60);
        }

        // 3. Logique métier avancée (Système Expert / IA basique)
        $decision = 'Irriguer';
        $reason = "L'humidité du sol est faible ($avgHumidity%) et aucune pluie n'est prévue.";
        $duration = 30; // minutes

        if ($willRain) {
            $decision = 'Ne pas irriguer';
            $reason = "Des précipitations sont prévues dans la zone. Économie d'eau activée.";
            $duration = 0;
        } elseif ($avgHumidity > 60) {
            $decision = 'Ne pas irriguer';
            $reason = "Le niveau d'humidité du sol est déjà optimal ($avgHumidity%).";
            $duration = 0;
        } elseif ($avgHumidity > 40 && $avgHumidity <= 60) {
            $decision = 'Irrigation modérée';
            $reason = "L'humidité est acceptable ($avgHumidity%), mais un maintien est recommandé.";
            $duration = 15;
        }

        return [
            'decision' => $decision,
            'reason' => $reason,
            'recommended_duration_minutes' => $duration,
            'weather_forecast' => $weatherData ? ($weatherData['weather'][0]['description'] ?? 'Inconnu') : 'Inconnu',
            'current_temp' => $weatherData ? ($weatherData['main']['temp'] ?? null) : null,
            'soil_humidity' => $avgHumidity,
            'will_rain' => $willRain,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getWeatherData(float $lat, float $lon): ?array
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                "https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lon}&appid={$this->apiKey}&units=metric&lang=fr"
            );

            if ($response->getStatusCode() === 200) {
                return $response->toArray();
            }
        } catch (\Exception $e) {
            $this->logger->error('Erreur API Météo : ' . $e->getMessage());
        }

        return null;
    }
}
