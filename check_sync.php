<?php
require_once 'vendor/autoload.php';
$kernel = new App\Kernel('dev', true);
$kernel->boot();
$container = $kernel->getContainer();
$em = $container->get('doctrine')->getManager();
$tasks = $em->getRepository(App\Entity\EmployeeTask::class)->findBy([], ['id' => 'DESC'], 5);
echo "STATUT DES DERNIÈRES TÂCHES :\n";
foreach ($tasks as $t) {
    echo "ID: " . $t->getId() . " | GoogleID: " . ($t->getGoogleEventId() ?: "VIDE") . " | Desc: " . $t->getTaskDescription() . "\n";
}
echo "TERMINE.\n";
