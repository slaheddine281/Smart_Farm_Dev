<?php

namespace App\Service;

use App\Entity\Animal;
use Endroid\QrCode\Builder\BuilderInterface;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class AnimalHealthAiService
{
    private UrlGeneratorInterface $router;
    private BuilderInterface $qrBuilder;

    public function __construct(UrlGeneratorInterface $router, BuilderInterface $qrBuilder)
    {
        $this->router = $router;
        $this->qrBuilder = $qrBuilder;
    }

    /**
     * Génère un code QR pour la fiche de l'animal.
     */
    public function generateAnimalQrCode(Animal $animal): string
    {
        // On génère l'URL absolue vers la page de l'animal
        $url = $this->router->generate('app_animal_show', ['id' => $animal->getId()], UrlGeneratorInterface::ABSOLUTE_URL);

        // On crée le QR Code
        $result = $this->qrBuilder->build(
            size: 300,
            margin: 10,
            writer: new PngWriter(),
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High
        );

        // Retourne le QR code sous forme d'URI de données (Data URI) pour affichage direct en HTML
        return $result->getDataUri();
    }

    /**
     * Algorithme prédictif (IA basique) pour l'alimentation et la santé
     * @return array<string, mixed>
     */
    public function predictDietAndHealth(Animal $animal): array
    {
        // Calculer l'âge approximatif
        $ageYears = 0;
        if ($animal->getBirthDate()) {
            $now = new \DateTime();
            $ageYears = $now->diff($animal->getBirthDate())->y;
        }

        $type = strtolower($animal->getType() ?? 'inconnu');
        $breed = $animal->getBreed() ?? 'Standard';

        $calories = 2000;
        $recommendation = "Alimentation standard recommandée.";
        $healthRisk = "Faible";

        // Moteur de règles métier avancé (Simulation IA)
        switch ($type) {
            case 'vache':
            case 'bovin':
                $calories = 15000 + ($ageYears * 500);
                $recommendation = "Pâturage riche en trèfle, supplément calcium recommandé.";
                if ($ageYears > 8) {
                    $healthRisk = "Moyen (Surveiller les articulations)";
                }
                break;
            case 'mouton':
            case 'ovin':
                $calories = 3000 + ($ageYears * 100);
                $recommendation = "Fourrage sec, accès libre à la pierre à sel.";
                if ($animal->getHealthStatus() === 'Malade') {
                    $healthRisk = "Élevé (Isoler du troupeau)";
                }
                break;
            case 'poule':
            case 'volaille':
                $calories = 300;
                $recommendation = "Graines concassées, apport en protéines pour la ponte.";
                break;
            default:
                $calories = 2000;
                $recommendation = "Ration d'entretien standard.";
                break;
        }

        // Si l'état actuel de santé est faible ou malade, l'IA ajuste
        $status = strtolower($animal->getHealthStatus() ?? '');
        if (in_array($status, ['malade', 'blessé'])) {
            $recommendation .= " URGENT : Ajouter un supplément vitaminé et consulter le vétérinaire.";
            $calories = $calories * 1.2; // Besoin de plus d'énergie pour guérir
            $healthRisk = "Élevé (Intervention requise)";
        } elseif (in_array($status, ['faible', 'moyen'])) {
            $healthRisk = "Moyen (Surveillance recommandée)";
            $calories = $calories * 1.1;
        }

        return [
            'predicted_calories_kcal' => $calories,
            'diet_recommendation' => $recommendation,
            'health_risk_assessment' => $healthRisk,
            'calculated_age_years' => $ageYears,
            'ai_confidence' => rand(85, 98) . '%' // Simulation d'un score de confiance IA
        ];
    }
}

