<?php

namespace App\Controller\Admin;

use App\Entity\SoilSensor;
use App\Form\SoilSensorType;
use App\Repository\IrrigationSystemRepository;
use App\Repository\SoilSensorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/soil-sensor')]
#[IsGranted('ROLE_ADMIN')]
class SoilSensorController extends AbstractController
{
    #[Route('', name: 'app_admin_soil_sensor_index', methods: ['GET'])]
    public function index(SoilSensorRepository $soilSensorRepository): Response
    {
        return $this->render('admin/soil_sensor/index.html.twig', [
            'soil_sensors' => $soilSensorRepository->searchForAdmin(null, 'id', 'DESC', 'all'),
            'stats' => $soilSensorRepository->getAdminStatistics(),
        ]);
    }

    #[Route('/search-ajax', name: 'app_admin_soil_sensor_search_ajax', methods: ['GET'])]
    public function searchAjax(Request $request, SoilSensorRepository $soilSensorRepository): Response
    {
        $search = (string) $request->query->get('search');
        $sortBy = (string) $request->query->get('sortBy', 'id');
        $order = (string) $request->query->get('order', 'DESC');
        $linked = (string) $request->query->get('linked', 'all');
        if (!\in_array($linked, ['all', '0', '1'], true)) {
            $linked = 'all';
        }
        if (!\in_array($sortBy, ['id', 'location', 'irrigation', 'owner'], true)) {
            $sortBy = 'id';
        }
        if (!\in_array(strtoupper($order), ['ASC', 'DESC'], true)) {
            $order = 'DESC';
        }

        $list = $soilSensorRepository->searchForAdmin($search !== '' ? $search : null, $sortBy, $order, $linked);

        return $this->render('admin/soil_sensor/_table_body.html.twig', [
            'soil_sensors' => $list,
        ]);
    }

    #[Route('/new', name: 'app_admin_soil_sensor_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $entity = new SoilSensor();
        $form = $this->createForm(SoilSensorType::class, $entity, [
            'irrigation_query_builder' => static fn ($er) => $er->createQueryBuilder('i')
                ->orderBy('i.zone_name', 'ASC'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($entity);
            $em->flush();
            $this->addFlash('success', 'Capteur enregistré.');

            return $this->redirectToRoute('app_admin_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/soil_sensor/new.html.twig', [
            'soil_sensor' => $entity,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_soil_sensor_show', methods: ['GET'])]
    public function show(SoilSensor $soilSensor): Response
    {
        return $this->render('admin/soil_sensor/show.html.twig', [
            'soil_sensor' => $soilSensor,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_soil_sensor_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        SoilSensor $soilSensor,
        EntityManagerInterface $em,
        IrrigationSystemRepository $irrigationSystemRepository,
    ): Response {
        $form = $this->createForm(SoilSensorType::class, $soilSensor, [
            'irrigation_query_builder' => static fn ($er) => $er->createQueryBuilder('i')
                ->orderBy('i.zone_name', 'ASC'),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Modifications enregistrées.');

            return $this->redirectToRoute('app_admin_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('admin/soil_sensor/edit.html.twig', [
            'soil_sensor' => $soilSensor,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_soil_sensor_delete', methods: ['POST'])]
    public function delete(Request $request, SoilSensor $soilSensor, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$soilSensor->getId(), (string) $request->request->get('_token'))) {
            $em->remove($soilSensor);
            $em->flush();
            $this->addFlash('success', 'Supprimé.');
        }

        return $this->redirectToRoute('app_admin_soil_sensor_index', [], Response::HTTP_SEE_OTHER);
    }
}
