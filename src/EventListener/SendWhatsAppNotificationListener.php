<?php

namespace App\EventListener;

use App\Event\TaskCreatedEvent;
use App\Service\WhatsAppService;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: TaskCreatedEvent::NAME, method: 'onTaskCreated')]
class SendWhatsAppNotificationListener
{
    public function __construct(
        private WhatsAppService $whatsappService
    ) {}

    public function onTaskCreated(TaskCreatedEvent $event): void
    {
        $task = $event->getTask();
        $employee = $task->getEmployee();

        if (!$employee || !$employee->getPhone()) {
            return;
        }

        $phone = $employee->getPhone();
        // Assume Tunisian numbers (8 digits) if no prefix is present
        if (strlen($phone) === 8 && is_numeric($phone)) {
            $phone = '+216' . $phone;
        }

        $message = sprintf(
            "👋 *Bonjour %s !*\n\n" .
            "🚜 *Nouvelle tâche assignée :*\n" .
            "📝 *Description :* %s\n" .
            "📅 *Date :* %s\n" .
            "⏰ *Horaires :* %s à %s\n\n" .
            "Bon courage pour votre mission ! 🌱",
            $employee->getFirstName(),
            $task->getTaskDescription(),
            $task->getTaskDate() ? $task->getTaskDate()->format('d/m/Y') : 'N/A',
            $task->getStartTime() ? $task->getStartTime()->format('H:i') : 'N/A',
            $task->getEndTime() ? $task->getEndTime()->format('H:i') : 'N/A'
        );

        $this->whatsappService->sendWhatsAppMessage($phone, $message);
    }
}
