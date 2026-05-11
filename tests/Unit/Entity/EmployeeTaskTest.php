<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Employee;
use App\Entity\EmployeeTask;
use PHPUnit\Framework\TestCase;

class EmployeeTaskTest extends TestCase
{
    public function testEmployeeTaskDescriptionSetterAndGetter(): void
    {
        $task = new EmployeeTask();
        $task->setTaskDescription('Arroser les champs');
        $this->assertEquals('Arroser les champs', $task->getTaskDescription());
    }

    public function testEmployeeTaskDurationAndRatingSetterAndGetter(): void
    {
        $task = new EmployeeTask();
        $task->setDurationHours(3.5);
        $task->setRating(4.0);
        $this->assertEquals(3.5, $task->getDurationHours());
        $this->assertEquals(4.0, $task->getRating());
    }

    public function testEmployeeTaskLinkedToEmployee(): void
    {
        $employee = new Employee();
        $employee->setFirstName('Sami');
        $task = new EmployeeTask();
        $task->setEmployee($employee);
        $this->assertSame($employee, $task->getEmployee());
    }

    public function testEmployeeTaskFieldsAreNullByDefault(): void
    {
        $task = new EmployeeTask();
        $this->assertNull($task->getId());
        $this->assertNull($task->getTaskDescription());
        $this->assertNull($task->getRating());
    }
}
