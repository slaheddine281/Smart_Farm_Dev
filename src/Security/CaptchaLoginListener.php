<?php

namespace App\Security;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class CaptchaLoginListener implements EventSubscriberInterface
{
    private $router;
    private $requestStack;
    private $reCaptchaVerifier;

    public function __construct(RouterInterface $router, RequestStack $requestStack, \App\Service\ReCaptchaVerifier $reCaptchaVerifier)
    {
        $this->router = $router;
        $this->requestStack = $requestStack;
        $this->reCaptchaVerifier = $reCaptchaVerifier;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => [['onKernelRequest', 20]],
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        // Match the login check path by URL and method (route attribute may not be set yet)
        $loginPath = $this->router->generate('app_login');
        if ($request->getPathInfo() !== $loginPath || !$request->isMethod('POST')) {
            return;
        }

        if (!$request->hasSession()) {
            return;
        }

        $recaptchaResponse = $request->request->get('g-recaptcha-response');

        if (!$this->reCaptchaVerifier->verify($recaptchaResponse)) {
            $request->getSession()->getFlashBag()->add('danger', 'La vérification reCAPTCHA a échoué. Veuillez réessayer.');
            $response = new RedirectResponse($loginPath);
            $event->setResponse($response);
        }
    }
}
