<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SecurityController extends AbstractController
{
    #[Route(path: '/forgot-password', name: 'app_forgot_password', methods: ['GET', 'POST'])]
    public function forgotPassword(
        \Symfony\Component\HttpFoundation\Request $request,
        \App\Repository\UserRepository $userRepository,
        \Doctrine\ORM\EntityManagerInterface $entityManager,
        \App\Service\MailerService $mailerService
    ): Response {
        if ($request->isMethod('POST')) {
            $email = (string) $request->request->get('email');
            $user = $userRepository->findOneBy(['email.email' => $email]);

            if ($user) {
                // Generate 6 digit code
                $code = (string) random_int(100000, 999999);
                $user->setVerificationCode($code);
                $entityManager->flush();

                // Send Email
                try {
                    $mailerService->sendPasswordResetCode($user, $code);
                    $this->addFlash('success', 'Un code de vérification a été envoyé à votre adresse email.');
                    return $this->redirectToRoute('app_reset_password_verify', ['email' => $email]);
                } catch (\Exception $e) {
                    $this->addFlash('danger', 'Erreur lors de l\'envoi de l\'email.');
                }
            } else {
                $this->addFlash('danger', 'Aucun utilisateur trouvé avec cet email.');
            }
        }

        return $this->render('security/forgot_password.html.twig');
    }

    #[Route(path: '/reset-password/verify', name: 'app_reset_password_verify', methods: ['GET', 'POST'])]
    public function verifyCode(
        \Symfony\Component\HttpFoundation\Request $request,
        \App\Repository\UserRepository $userRepository,
        \Doctrine\ORM\EntityManagerInterface $entityManager,
        \Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface $passwordHasher
    ): Response {
        $email = (string) ($request->query->get('email') ?? $request->request->get('email'));
        
        if ($request->isMethod('POST')) {
            $code = (string) $request->request->get('code');
            $newPassword = (string) $request->request->get('password');
            $user = $userRepository->findOneBy(['email.email' => $email, 'verification_code' => $code]);

            if ($user) {
                if (strlen($newPassword) < 6) {
                    $this->addFlash('danger', 'Le mot de passe doit faire au moins 6 caractères.');
                } else {
                    $user->setPassword_hash($passwordHasher->hashPassword($user, $newPassword));
                    $user->setVerificationCode(null); // Clear code
                    $entityManager->flush();

                    $this->addFlash('success', 'Votre mot de passe a été réinitialisé avec succès.');
                    return $this->redirectToRoute('app_login');
                }
            } else {
                $this->addFlash('danger', 'Code de vérification invalide.');
            }
        }

        return $this->render('security/reset_password_verify.html.twig', [
            'email' => $email
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
