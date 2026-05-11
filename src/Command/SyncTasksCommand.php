<?php

namespace App\Command;

use App\Repository\EmployeeTaskRepository;
use App\Service\GoogleCalendarService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:sync-tasks',
    description: 'Sync all unsynced tasks to Google Calendar',
)]
class SyncTasksCommand extends Command
{
    public function __construct(
        private EmployeeTaskRepository $repository,
        private GoogleCalendarService $googleService,
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        if (!$this->googleService->isConnected()) {
            $io->error('Google Calendar is not connected. Please connect it first via the admin dashboard.');
            return Command::FAILURE;
        }

        $tasks = $this->repository->findBy(['google_event_id' => null]);
        
        if (empty($tasks)) {
            $io->success('All tasks are already synced.');
            return Command::SUCCESS;
        }

        $io->info(sprintf('Found %d tasks to sync.', count($tasks)));
        $count = 0;

        foreach ($tasks as $task) {
            $io->write(sprintf('Syncing task #%d... ', $task->getId()));
            $googleEventId = $this->googleService->syncTask($task);
            
            if ($googleEventId) {
                $task->setGoogleEventId($googleEventId);
                $this->entityManager->flush();
                $io->writeln('<info>OK</info>');
                $count++;
            } else {
                $io->writeln('<error>FAILED</error>');
            }
        }

        $io->success(sprintf('Successfully synced %d tasks.', $count));

        return Command::SUCCESS;
    }
}
