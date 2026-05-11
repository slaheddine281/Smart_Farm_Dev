<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Service\EmailService;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Service\PdfService;

class PaymentController extends AbstractController
{
    #[Route('/payment/checkout/{id}', name: 'app_payment_checkout')]
    public function checkout(Commande $commande): Response
    {
        /** @var string $stripeSecretKey */
        $stripeSecretKey = $this->getParameter('stripe_secret_key') ?? '';
        Stripe::setApiKey($stripeSecretKey);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => 'Commande #' . $commande->getId() . ' - Smart Farm',
                    ],
                    'unit_amount' => (int)((float)$commande->getTotalPrix() * 100), // En centimes
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $this->generateUrl('app_payment_success', ['id' => $commande->getId()], UrlGeneratorInterface::ABSOLUTE_URL),
            'cancel_url' => $this->generateUrl('app_payment_cancel', ['id' => $commande->getId()], UrlGeneratorInterface::ABSOLUTE_URL),
        ]);

        $url = $session->url;
        if (!$url) {
            throw new \RuntimeException('Stripe checkout URL is missing.');
        }
        return $this->redirect($url, 303);
    }

    #[Route('/payment/success/{id}', name: 'app_payment_success')]
    public function success(Commande $commande, EntityManagerInterface $em, EmailService $emailService): Response
    {
        $commande->setStatut('Payée');
        $em->flush();

        // Envoyer l'email de confirmation
        try {
            $emailService->sendPaymentConfirmation($commande);
            $this->addFlash('success', 'Paiement réussi ! Un email de confirmation a été envoyé.');
        } catch (\Exception $e) {
            $this->addFlash('warning', 'Paiement réussi, mais l\'envoi de l\'email a échoué.');
        }

        return $this->redirectToRoute('app_payment_receipt', ['id' => $commande->getId()]);
    }

    #[Route('/payment/receipt/{id}', name: 'app_payment_receipt')]
    public function receipt(Commande $commande): Response
    {
        return $this->render('payment/receipt.html.twig', [
            'commande' => $commande,
        ]);
    }

    #[Route('/payment/receipt/{id}/pdf', name: 'app_payment_receipt_pdf')]
    public function receiptPdf(Commande $commande, PdfService $pdfService): Response
    {
        $html = $this->renderView('payment/receipt_pdf.html.twig', [
            'commande' => $commande,
        ]);

        $pdfContent = $pdfService->generatePdf($html);

        return new Response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="recu_paiement_' . $commande->getId() . '.pdf"',
        ]);
    }

    #[Route('/payment/cancel/{id}', name: 'app_payment_cancel')]
    public function cancel(Commande $commande): Response
    {
        $this->addFlash('error', 'Le paiement a été annulé.');
        return $this->redirectToRoute('app_home');
    }
}
