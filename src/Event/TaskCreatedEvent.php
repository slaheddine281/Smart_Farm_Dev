<?php

namespace App\Event;

use App\Entity\EmployeeTask;
use Symfony\Contracts\EventDispatcher\Event;

class TaskCreatedEvent extends Event
{
    public const NAME = 'task.created';

    public function __construct(
        private EmployeeTask $task
    ) {}

    public function getTask(): EmployeeTask
    {
        return $this->task;
    }
}
