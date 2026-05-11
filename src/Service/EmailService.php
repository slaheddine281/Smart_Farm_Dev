<?php

namespace App\Service;

use App\Entity\Commande;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class EmailService
{
    private MailerInterface $mailer;

    public function __construct(MailerInterface $mailer)
    {
        $this->mailer = $mailer;
    }

    public function sendPaymentConfirmation(Commande $commande): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('no-reply@smartfarm.com', 'Smart Farm Support'))
            ->to($commande->getVisiteur_email() ?? 'support@smartfarm.com')
            ->subject('Confirmation de paiement - Commande #' . $commande->getId())
            ->htmlTemplate('emails/payment_confirmation.html.twig')
            ->context([
                'commande' => $commande,
            ]);

        $this->mailer->send($email);
    }
}
