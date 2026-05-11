<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\Multipart\FormDataPart;



class FaceAnalyzer
{
    private HttpClientInterface $client;
    private string $apiKey;
    private string $apiSecret;

    public function __construct(HttpClientInterface $client, ParameterBagInterface $params)
    {
        $this->client = $client;
        /** @var string $apiKey */
        $apiKey = $params->get('app.facepp_api_key');
        $this->apiKey = $apiKey;
        /** @var string $apiSecret */
        $apiSecret = $params->get('app.facepp_api_secret');
        $this->apiSecret = $apiSecret;
    }

    /**
     * @return array<string, mixed>
     */
    public function analyzeFace(string $imagePath): array
    {
        try {
            $formData = new FormDataPart([
                'api_key' => $this->apiKey,
                'api_secret' => $this->apiSecret,
                'return_attributes' => 'age,emotion',
                'image_file' => DataPart::fromPath($imagePath),
            ]);


            $response = $this->client->request('POST', 'https://api-us.faceplusplus.com/facepp/v3/detect', [
                'headers' => $formData->getPreparedHeaders()->toArray(),
                'body' => $formData->bodyToIterable(),
            ]);

            $data = $response->toArray();

            
            if (isset($data['faces']) && count($data['faces']) > 0) {
                $face = $data['faces'][0]['attributes'];
                $emotion = $face['emotion'];
                
                // Get most dominant emotion
                arsort($emotion);
                $primaryEmotion = key($emotion);

                return [
                    'is_human' => true,
                    'age' => $face['age']['value'],
                    'emotion' => $primaryEmotion,
                    'all_emotions' => $emotion
                ];
            }

            // Log error for debugging
            error_log('Face++ No faces detected or error: ' . json_encode($data));
            return ['is_human' => false, 'error' => $data['error_message'] ?? 'No face found'];
        } catch (\Exception $e) {
            error_log('Face++ Exception: ' . $e->getMessage());
            return ['is_human' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function compareFaces(string $imagePath1, string $imagePath2): array
    {
        try {
            $formData = new FormDataPart([
                'api_key' => $this->apiKey,
                'api_secret' => $this->apiSecret,
                'image_file1' => DataPart::fromPath($imagePath1),
                'image_file2' => DataPart::fromPath($imagePath2),
            ]);

            $response = $this->client->request('POST', 'https://api-us.faceplusplus.com/facepp/v3/compare', [
                'headers' => $formData->getPreparedHeaders()->toArray(),
                'body' => $formData->bodyToIterable(),
            ]);

            $data = $response->toArray();

            if (isset($data['confidence'])) {
                return [
                    'match' => true,
                    'confidence' => $data['confidence'],
                    'thresholds' => $data['thresholds'] ?? []
                ];
            }

            return ['match' => false, 'error' => $data['error_message'] ?? 'Erreur inconnue lors de la comparaison'];
        } catch (\Exception $e) {
            error_log('Face++ Compare Exception: ' . $e->getMessage());
            return ['match' => false, 'error' => $e->getMessage()];
        }
    }
}


