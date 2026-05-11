<?php

namespace App\Controller;

use App\Entity\IrrigationSystem;
use App\Entity\SoilSensor;
use App\Entity\User;
use App\Form\SoilSensorType;
use App\Repository\SoilSensorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/capteur-sol')]
#[IsGranted('ROLE_USER')]
class SoilSensorController extends AbstractController
{
    #[Route('', name: 'app_soil_sensor_index', methods: ['GET'])]
    public function index(SoilSensorRepository $soilSensorRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('soil_sensor/index.html.twig', [
            'soil_sensors' => $soilSensorRepository->findByOwner($user),
        ]);
    }

    #[Route('/new', name: 'app_soil_sensor_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $entity = new SoilSensor();
        $preIrrigationId = $request->query->getInt('irrigation');
        if ($preIrrigationId > 0) {
            $preIrr = $em->getRepository(IrrigationSystem::class)->find($preIrrigationId);
            if ($preIrr && $preIrr->getUser() === $user) {
                $entity->setIrrigationSystem($preIrr);
            }
        }

        $form = $this->createForm(SoilSensorType::class, $entity, [
            'irrigation_query_builder' => static function ($er) use ($user) {
                return $er->createQueryBuilder('i')
                    ->andWhere('i.user = :u')
                    ->setParameter('u', $user)
                    ->orderBy('i.zone_name', 'ASC');
            },
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $sys = $entity->getIrrigationSystem();
            if ($sys && $sys->getUser() !== $user && !$this->isGranted('ROLE_ADMIN')) {
                throw $this->createAccessDeniedException();
            }
            $em->persist($entity);
            $em->flush();
            $this->addFlash('success', 'Capteur enregistré.');

            return $this->redirectToRoute('app_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('soil_sensor/new.html.twig', [
            'soil_sensor' => $entity,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_soil_sensor_show', methods: ['GET'])]
    public function show(SoilSensor $soilSensor): Response
    {
        $this->denyAccessUnlessOwner($soilSensor);

        return $this->render('soil_sensor/show.html.twig', [
            'soil_sensor' => $soilSensor,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_soil_sensor_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, SoilSensor $soilSensor, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessOwner($soilSensor);

        /** @var User $user */
        $user = $this->getUser();

        $form = $this->createForm(SoilSensorType::class, $soilSensor, [
            'irrigation_query_builder' => static function ($er) use ($user) {
                return $er->createQueryBuilder('i')
                    ->andWhere('i.user = :u')
                    ->setParameter('u', $user)
                    ->orderBy('i.zone_name', 'ASC');
            },
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $sys = $soilSensor->getIrrigationSystem();
            if ($sys && $sys->getUser() !== $user && !$this->isGranted('ROLE_ADMIN')) {
                throw $this->createAccessDeniedException();
            }
            $em->flush();
            $this->addFlash('success', 'Modifications enregistrées.');

            return $this->redirectToRoute('app_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('soil_sensor/edit.html.twig', [
            'soil_sensor' => $soilSensor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_soil_sensor_delete', methods: ['POST'])]
    public function delete(Request $request, SoilSensor $soilSensor, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessOwner($soilSensor);

        if ($this->isCsrfTokenValid('delete'.$soilSensor->getId(), (string) $request->request->get('_token'))) {
            $em->remove($soilSensor);
            $em->flush();
            $this->addFlash('success', 'Supprimé.');
        }

        return $this->redirectToRoute('app_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
    }

    private function denyAccessUnlessOwner(SoilSensor $soilSensor): void
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return;
        }
        /** @var User|null $user */
        $user = $this->getUser();
        $sys = $soilSensor->getIrrigationSystem();
        if (!$user || !$sys || $sys->getUser() !== $user) {
            throw $this->createAccessDeniedException();
        }
    }
}
