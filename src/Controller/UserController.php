<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user')]
class UserController extends AbstractController
{
    #[Route('/after-login', name: 'app_after_login')]
    public function afterLogin(): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_dash');
        }
        return $this->redirectToRoute('app_profile');
    }

    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response
    {
        /** @var User|null $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }
        return $this->redirectToRoute('app_user_show', ['id' => $user->getId()]);
    }

    #[Route('/', name: 'app_user_index', methods: ['GET'])]
    public function index(Request $request, UserRepository $userRepository): Response
    {
        // Admin sees all, User sees self (if logged in)
        if (!$this->isGranted('ROLE_ADMIN')) {
            /** @var User|null $loggedUser */
            $loggedUser = $this->getUser();
            if ($loggedUser) {
                return $this->redirectToRoute('app_user_show', ['id' => $loggedUser->getId()]);
            }
            return $this->redirectToRoute('app_home');
        }

        $search = $request->query->get('search');
        $sortBy = $request->query->get('sortBy', 'username');
        $order = $request->query->get('order', 'ASC');

        $users = $userRepository->findBySearchAndSort($search, $sortBy, $order);

        $stats = [
            'total' => $userRepository->count([]),
            'admins' => $userRepository->count(['role' => 'ROLE_ADMIN']),
            'banned' => $userRepository->count(['isBanned' => true]),
        ];

        return $this->render('user/index.html.twig', [
            'users' => $users,
            'search' => $search,
            'sortBy' => $sortBy,
            'order' => $order,
            'stats' => $stats,
        ]);
    }

    #[Route('/search-ajax', name: 'app_user_search_ajax', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function searchAjax(Request $request, UserRepository $userRepository): Response
    {
        $search = $request->query->get('search');
        $sortBy = $request->query->get('sortBy', 'username');
        $order = $request->query->get('order', 'ASC');

        $users = $userRepository->findBySearchAndSort($search, $sortBy, $order);

        return $this->render('user/_table_body.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher, \App\Service\ReCaptchaVerifier $reCaptchaVerifier, \App\Service\MailerService $mailerService): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Check Google ReCaptcha
            $recaptchaResponse = $request->request->get('g-recaptcha-response');
            if (!$reCaptchaVerifier->verify($recaptchaResponse)) {
                $this->addFlash('danger', 'La vérification ReCaptcha a échoué. Veuillez réessayer.');
                return $this->render('user/new.html.twig', [
                    'user' => $user,
                    'form' => $form->createView(),
                ]);
            }

            // Gestion de l'upload de la photo
            $photoFile = $form->get('photo_professionelle')->getData();
            if ($photoFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = preg_replace('/[^a-zA-Z0-9]/', '-', $originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();
                
                try {
                    $photoFile->move(
                        $this->getParameter('photos_directory'),
                        $newFilename
                    );
                    $user->setPhotoProfessionelle($newFilename);
                } catch (FileException $e) {
                    // Gérer l'erreur si nécessaire
                }
            }

            // Hash the password
            if ($user->getPlainPassword()) {
                $user->setPassword_hash($userPasswordHasher->hashPassword($user, $user->getPlainPassword()));
            }

            $entityManager->persist($user);
            $entityManager->flush();

            // Send Welcome Email
            try {
                $mailerService->sendWelcomeEmail($user);
            } catch (\Exception $e) {
                // Silently log or handle mailer errors
            }

            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
            }
            return $this->redirectToRoute('app_login', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/new.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        // Owner or Admin check
        if ($this->getUser() !== $user && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher): Response
    {
        // Owner or Admin check
        if ($this->getUser() !== $user && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(UserType::class, $user, ['is_edit' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($user->getPlainPassword()) {
                $user->setPassword_hash($userPasswordHasher->hashPassword($user, $user->getPlainPassword()));
            }
            $entityManager->flush();

            if ($this->isGranted('ROLE_ADMIN')) {
                return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
            }
            return $this->redirectToRoute('app_profile', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_user_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
            return $this->redirectToRoute('app_user_index');
        }

        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Échec de la suppression : Jeton CSRF invalide.');
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/ban', name: 'app_user_ban', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function ban(Request $request, User $user, EntityManagerInterface $entityManager, \App\Service\MailerService $mailerService): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas vous bannir vous-même.');
            return $this->redirectToRoute('app_user_index');
        }

        if ($this->isCsrfTokenValid('ban'.$user->getId(), $request->request->get('_token'))) {
            $user->setIsBanned(true);
            $entityManager->flush();

            // Send Ban Emails
            try {
                $mailerService->sendBanEmailToUser($user);
                /** @var User $loggedAdmin */
                $loggedAdmin = $this->getUser();
                $mailerService->sendBanEmailToAdmin($user, $loggedAdmin);
            } catch (\Exception $e) {
            }

            $this->addFlash('success', 'Utilisateur banni avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide.');
        }
        return $this->redirectToRoute('app_user_index');
    }

    #[Route('/{id}/unban', name: 'app_user_unban', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function unban(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('unban'.$user->getId(), $request->request->get('_token'))) {
            $user->setIsBanned(false);
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur réactivé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide.');
        }
        return $this->redirectToRoute('app_user_index');
    }
}
