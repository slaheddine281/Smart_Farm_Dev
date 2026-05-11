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
use App\Service\FaceAnalyzer;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\JsonResponse;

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
    public function index(Request $request, UserRepository $userRepository, PaginatorInterface $paginator): Response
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

        $search = (string) $request->query->get('search');
        $sortBy = (string) $request->query->get('sortBy', 'username');
        $order = (string) $request->query->get('order', 'ASC');
        $page = $request->query->getInt('page', 1);

        $queryBuilder = $userRepository->getQueryBySearchAndSort($search, $sortBy, $order);
        
        $pagination = $paginator->paginate(
            $queryBuilder,
            $page,
            5 // Items per page
        );

        $stats = [
            'total' => $userRepository->count([]),
            'admins' => $userRepository->count(['role' => 'ROLE_ADMIN']),
            'banned' => $userRepository->count(['isBanned' => true]),
        ];

        return $this->render('user/index.html.twig', [
            'users' => $pagination,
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
        $search = (string) $request->query->get('search');
        $sortBy = (string) $request->query->get('sortBy', 'username');
        $order = (string) $request->query->get('order', 'ASC');

        $users = $userRepository->findBySearchAndSort($search, $sortBy, $order);

        return $this->render('user/_table_body.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $userPasswordHasher, \App\Service\ReCaptchaVerifier $reCaptchaVerifier, \App\Service\MailerService $mailerService, FaceAnalyzer $faceAnalyzer): Response
    {
        $user = new User();
        
        $isFrontObj = !$this->isGranted('ROLE_ADMIN');
        if ($isFrontObj) {
            $user->setRole('ROLE_USER');
        }

        $form = $this->createForm(UserType::class, $user, [
            'is_front' => $isFrontObj
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Check Google ReCaptcha
            $recaptchaResponse = (string) $request->request->get('g-recaptcha-response');
            if (!$reCaptchaVerifier->verify($recaptchaResponse)) {
                $this->addFlash('danger', 'La vérification ReCaptcha a échoué. Veuillez réessayer.');
                return $this->render('user/new.html.twig', [
                    'user' => $user,
                    'form' => $form->createView(),
                ]);
            }

            // Gestion de l'upload de la photo
            $photoFile = $form->get('photo_professionelle')->getData();
            if ($photoFile instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
                $originalFilename = pathinfo($photoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = preg_replace('/[^a-zA-Z0-9]/', '-', $originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$photoFile->guessExtension();
                
                try {
                    /** @var string $uploadDir */
                    $uploadDir = $this->getParameter('photos_directory');
                    $photoFile->move($uploadDir, $newFilename);
                    $fullPath = $uploadDir.'/'.$newFilename;
                    
                    // --- FACE++ ANALYSIS ---
                    $faceResult = $faceAnalyzer->analyzeFace($fullPath);
                    
                    if (!$faceResult['is_human']) {
                        // Supprimer la photo si ce n'est pas un humain
                        unlink($fullPath);
                        $this->addFlash('danger', 'La photo ne semble pas contenir un visage humain valide.');
                        
                        $template = $this->isGranted('ROLE_ADMIN') ? 'user/new.html.twig' : 'user/register_front.html.twig';
                        return $this->render($template, [
                            'user' => $user,
                            'form' => $form->createView(),
                        ]);
                    }

                    // Stocker les infos Face++ dans l'entité
                    $user->setAge((int)$faceResult['age']);
                    $user->setEmotion($this->translateEmotion((string)$faceResult['emotion']));
                    $user->setPhotoProfessionelle($newFilename);
                    
                    $this->addFlash('success', sprintf(
                        'Compte créé avec succès ! Analyse faciale : %d ans, État : %s',
                        $user->getAge(),
                        $user->getEmotion()
                    ));

                    
                } catch (FileException $e) {
                    // Gérer l'erreur si nécessaire
                }
            } else {
                // Photo obligatoire pour la détection
                if (!$this->isGranted('ROLE_ADMIN')) {
                    $this->addFlash('danger', 'La photo est obligatoire pour l\'inscription.');
                    return $this->render('user/register_front.html.twig', [
                        'user' => $user,
                        'form' => $form->createView(),
                    ]);
                }
            }

            // Hash the password
            $plainPassword = $user->getPlainPassword();
            if ($plainPassword) {
                $user->setPassword_hash($userPasswordHasher->hashPassword($user, $plainPassword));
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

        $template = $this->isGranted('ROLE_ADMIN') ? 'user/new.html.twig' : 'user/register_front.html.twig';
        return $this->render($template, [
            'user' => $user,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/analyze-face-snapshot', name: 'app_user_face_analyze_snapshot', methods: ['POST'])]
    public function analyzeFaceSnapshot(Request $request, FaceAnalyzer $faceAnalyzer): JsonResponse
    {
        $photoFile = $request->files->get('photo');
        if (!$photoFile instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
            return new JsonResponse(['error' => 'Pas de fichier envoyé.'], Response::HTTP_BAD_REQUEST);
        }

        $tempPath = $photoFile->getPathname();
        $result = $faceAnalyzer->analyzeFace($tempPath);

        if ($result['is_human']) {
            $result['emotion_translated'] = $this->translateEmotion((string)$result['emotion']);
        }

        return new JsonResponse($result);
    }

    private function translateEmotion(string $emotion): string
    {
        $map = [
            'anger' => 'Enervé(e)',
            'disgust' => 'Dégoûté(e)',
            'fear' => 'Effrayé(e)',
            'happiness' => 'Heureux(se)',
            'neutral' => 'Neutre',
            'sadness' => 'Triste',
            'surprise' => 'Surpris(e)'
        ];
        return $map[$emotion] ?? $emotion;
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
            $plainPassword = $user->getPlainPassword();
            if ($plainPassword) {
                $user->setPassword_hash($userPasswordHasher->hashPassword($user, $plainPassword));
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

        if ($this->isCsrfTokenValid('delete'.$user->getId(), (string) $request->request->get('_token'))) {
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

        if ($this->isCsrfTokenValid('ban'.$user->getId(), (string) $request->request->get('_token'))) {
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
        if ($this->isCsrfTokenValid('unban'.$user->getId(), (string) $request->request->get('_token'))) {
            $user->setIsBanned(false);
            $entityManager->flush();
            $this->addFlash('success', 'Utilisateur réactivé avec succès.');
        } else {
            $this->addFlash('danger', 'Jeton CSRF invalide.');
        }
        return $this->redirectToRoute('app_user_index');
    }
}

