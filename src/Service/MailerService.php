<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class MailerService
{
    public function __construct(private MailerInterface $mailer)
    {
    }

    public function sendWelcomeEmail(User $user): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('no-reply@smartfarm.com', 'Smart Farm Support'))
            ->to((string) $user->getEmail())
            ->subject('Bienvenue chez Smart Farm !')
            ->htmlTemplate('emails/welcome.html.twig')
            ->context([
                'user' => $user,
            ]);

        $this->mailer->send($email);
    }

    public function sendBanEmailToUser(User $user): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('security@smartfarm.com', 'Smart Farm Security'))
            ->to((string) $user->getEmail())
            ->subject('Information importante concernant votre compte')
            ->htmlTemplate('emails/user_banned.html.twig')
            ->context([
                'user' => $user,
            ]);

        $this->mailer->send($email);
    }

    public function sendBanEmailToAdmin(User $bannedUser, User $admin): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('security@smartfarm.com', 'Smart Farm Security'))
            ->to('admin@smartfarm.com') // You can change this to $admin->getEmail() if needed
            ->subject('Notification : Utilisateur banni')
            ->htmlTemplate('emails/admin_ban_notification.html.twig')
            ->context([
                'bannedUser' => $bannedUser,
                'admin' => $admin,
            ]);

        $this->mailer->send($email);
    }

    public function sendPasswordResetCode(User $user, string $code): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('security@smartfarm.com', 'Smart Farm Security'))
            ->to((string) $user->getEmail())
            ->subject('Code de réinitialisation de mot de passe')
            ->htmlTemplate('emails/password_reset.html.twig')
            ->context([
                'user' => $user,
                'code' => $code,
            ]);

        $this->mailer->send($email);
    }
}

