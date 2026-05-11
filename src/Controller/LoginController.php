<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Repository\UserRepository;
use App\Service\FaceAnalyzer;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;


use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/login/biometric', name: 'app_login_biometric', methods: ['POST'])]
    public function bioLogin(
        Request $request, 
        UserRepository $userRepository, 
        UserPasswordHasherInterface $passwordHasher,
        FaceAnalyzer $faceAnalyzer, 
        Security $security,
        ParameterBagInterface $params,
        MailerInterface $mailer
    ): JsonResponse {
        $email = (string) $request->request->get('email');
        $password = (string) $request->request->get('password');
        $photoFile = $request->files->get('photo');

        if (!$email || !$password || !$photoFile) {
            return new JsonResponse(['error' => 'Email, mot de passe et photo requis.'], Response::HTTP_BAD_REQUEST);
        }


        $user = $userRepository->findOneBy(['email.email' => $email]);
        if (!$user) {
            return new JsonResponse(['error' => 'Aucun utilisateur trouvé avec cet email.'], Response::HTTP_NOT_FOUND);
        }

        if ($user->isBanned()) {
            return new JsonResponse(['error' => 'votre compte est eté bané veuiller consulter l\'admin'], Response::HTTP_FORBIDDEN);
        }

        if (!$passwordHasher->isPasswordValid($user, $password)) {
            return new JsonResponse(['error' => 'Mot de passe incorrect.'], Response::HTTP_UNAUTHORIZED);
        }


        if (!$user->getPhotoProfessionelle()) {
            return new JsonResponse(['error' => 'Aucune photo professionnelle enregistrée pour ce compte. Veuillez utiliser le mot de passe.'], Response::HTTP_BAD_REQUEST);
        }

        /** @var string $projectDir */
        $projectDir = $params->get('kernel.project_dir');
        $storedPhotoPath = $projectDir . '/public/uploads/photos/' . $user->getPhotoProfessionelle();
        if (!file_exists($storedPhotoPath)) {
            return new JsonResponse(['error' => 'Fichier photo introuvable côté serveur.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $tempWebcamPath = $photoFile->getPathname();

        // Compare faces
        $compareResult = $faceAnalyzer->compareFaces($storedPhotoPath, $tempWebcamPath);

        $confidence = isset($compareResult['confidence']) ? round($compareResult['confidence']) : 0;

        if ($confidence > 75) {
            // Log user in
            $security->login($user, 'form_login', 'main');

            return new JsonResponse([
                'success' => true, 
                'message' => '✅ Identification réussie ! (Confiance: ' . $confidence . '%)',
                'redirect' => $this->generateUrl('app_after_login')
            ]);
        }

        // Si la reconnaissance échoue (Confiance trop faible)
        try {
            $alertEmail = (new Email())
                ->from(new Address('ayadislah86@gmail.com', 'Smart Farm Security'))
                ->to((string) $user->getEmail())
                ->subject('🚨 ALERTE SÉCURITÉ : Tentative d\'accès à votre compte')
                ->html('
                    <div style="font-family: sans-serif; color: #333; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
                        <h2 style="color: #dc3545;">Attention !</h2>
                        <p>Une tentative de connexion biométrique a échoué sur votre compte Smart Farm.</p>
                        <p style="background: #fff3f3; padding: 10px; border-left: 5px solid #dc3545;">
                            <strong>Message :</strong> Quelqu\'un tente de se connecter à votre compte. La photo de cette personne est jointe à cet email.
                        </p>
                        <hr>
                        <p style="font-size: 0.9em; color: #666;">Si c\'était vous, ignorez ce message. Sinon nous vous conseillons de changer votre mot de passe immédiatement.</p>
                    </div>
                ')
                ->attachFromPath($tempWebcamPath, 'intrus.jpg', 'image/jpeg');

            $mailer->send($alertEmail);
        } catch (\Exception $e) {
            /** @var string $projectDir */
            $projectDir = $params->get('kernel.project_dir');
            file_put_contents($projectDir . '/var/log/email_error.log', date('[Y-m-d H:i:s] ') . $e->getMessage() . "\n", FILE_APPEND);
        }

        return new JsonResponse([
            'error' => '❌ Visage Incompatible (' . $confidence . '%). L\'accès a été refusé et une alerte email a été envoyée.'
        ], Response::HTTP_UNAUTHORIZED);
    }
}

