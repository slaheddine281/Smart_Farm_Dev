<?php
require_once 'vendor/autoload.php';
use App\Kernel;
use App\Entity\EmployeeTask;
use App\Service\GoogleCalendarService;

$kernel = new Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();
$em = $container->get('doctrine.orm.entity_manager');
$googleService = $container->get(GoogleCalendarService::class);

$repo = $em->getRepository(EmployeeTask::class);
$task = $repo->findOneBy(['google_event_id' => null]);

if (!$task) {
    echo "No unsynced tasks found.\n";
    exit;
}

echo "Syncing task ID: " . $task->getId() . "...\n";
$googleEventId = $googleService->syncTask($task);

if ($googleEventId) {
    echo "SUCCESS! Google Event ID: $googleEventId\n";
    $task->setGoogleEventId($googleEventId);
    $em->flush();
} else {
    echo "FAILED! Check error logs.\n";
    if (!$googleService->isConnected()) {
        echo "Reason: Google Service is NOT connected.\n";
    }
}
