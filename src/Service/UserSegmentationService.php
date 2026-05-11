<?php

namespace App\Service;

use App\Repository\UserRepository;
use Phpml\Clustering\KMeans;

class UserSegmentationService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Segments users into k clusters using K-Means algorithm.
     * 
     * Features used:
     * 1. Age
     * 2. Number of logins (user logs)
     * 3. Number of irrigation systems
     * 
     * @param int $clustersNumber Number of clusters (k)
     * @return array<int, array<string, mixed>> The clusters with their assigned users
     */
    public function segmentUsers(int $clustersNumber = 3): array
    {
        $users = $this->userRepository->findAll();
        
        if (count($users) < $clustersNumber) {
            return []; // Not enough users to cluster
        }

        $samples = [];
        $userMap = [];

        foreach ($users as $index => $user) {
            // Extract features
            // Feature 1: Age (default to 30 if null to avoid throwing off the model too much)
            $age = $user->getAge() ?? 30;
            
            // Feature 2: Number of logins
            $loginCount = $user->getUserLogs()->count();
            
            // Feature 3: Number of irrigation systems owned
            $irrigationCount = $user->getIrrigationSystems()->count();

            $samples[] = [$age, $loginCount, $irrigationCount];
            $userMap[$index] = $user;
        }

        // Initialize KMeans
        $kmeans = new KMeans($clustersNumber);
        
        // Cluster the data
        /** @var array<int, array<int, array<int, float|int>>> $clusters */
        $clusters = $kmeans->cluster($samples);

        /** @var array<int, array<string, mixed>> $result */
        $result = [];
        foreach ($clusters as $clusterId => $clusterSamples) {
            $result[$clusterId] = [
                'name' => 'Groupe ' . ($clusterId + 1),
                'users' => [],
                'stats' => $this->calculateClusterStats($clusterSamples)
            ];

            // Map samples back to users
            foreach ($clusterSamples as $sample) {
                // Find the original index of this sample to get the user
                $originalIndex = array_search($sample, $samples, true);
                if ($originalIndex !== false) {
                    $result[$clusterId]['users'][] = $userMap[$originalIndex];
                }
            }
        }

        // Sort clusters by some metric to name them consistently if needed
        // Here we just return them as Group 1, 2, 3
        return $result;
    }

    /**
     * @param array<int, array<int, float|int>> $clusterSamples
     * @return array{avg_age: float, avg_logins: float, avg_irrigation: float, count?: int}
     */
    private function calculateClusterStats(array $clusterSamples): array
    {
        if (empty($clusterSamples)) {
            return ['avg_age' => 0.0, 'avg_logins' => 0.0, 'avg_irrigation' => 0.0];
        }

        $count = count($clusterSamples);
        $sumAge = 0;
        $sumLogins = 0;
        $sumIrrigation = 0;

        foreach ($clusterSamples as $sample) {
            $sumAge += $sample[0];
            $sumLogins += $sample[1];
            $sumIrrigation += $sample[2];
        }

        return [
            'avg_age' => round($sumAge / $count, 1),
            'avg_logins' => round($sumLogins / $count, 1),
            'avg_irrigation' => round($sumIrrigation / $count, 1),
            'count' => $count
        ];
    }
}
