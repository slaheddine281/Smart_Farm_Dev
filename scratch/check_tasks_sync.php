<?php
require_once 'vendor/autoload.php';
use App\Kernel;
use App\Entity\EmployeeTask;

$kernel = new Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();
$em = $container->get('doctrine.orm.entity_manager');

$repo = $em->getRepository(EmployeeTask::class);
$tasks = $repo->findAll();

echo "Total tasks: " . count($tasks) . "\n";
foreach ($tasks as $task) {
    echo "ID: " . $task->getId() . " | Google Event ID: " . ($task->getGoogleEventId() ?: 'NULL') . "\n";
}
