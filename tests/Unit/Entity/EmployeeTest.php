<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Employee;
use PHPUnit\Framework\TestCase;

class EmployeeTest extends TestCase
{
    public function testEmployeeFirstNameSetterAndGetter(): void
    {
        $employee = new Employee();
        $employee->setFirstName('Ahmed');
        $this->assertEquals('Ahmed', $employee->getFirstName());
    }

    public function testEmployeeLastNameAndPositionSetterAndGetter(): void
    {
        $employee = new Employee();
        $employee->setLastName('Ben Ali');
        $employee->setPosition('agriculteur');
        $this->assertEquals('Ben Ali', $employee->getLastName());
        $this->assertEquals('agriculteur', $employee->getPosition());
    }

    public function testEmployeeTasksCollectionIsEmptyByDefault(): void
    {
        $employee = new Employee();
        $this->assertCount(0, $employee->getEmployeeTasks());
        $this->assertTrue($employee->getEmployeeTasks()->isEmpty());
    }

    public function testEmployeeFieldsAreNullByDefault(): void
    {
        $employee = new Employee();
        $this->assertNull($employee->getId());
        $this->assertNull($employee->getFirstName());
        $this->assertNull($employee->getPhone());
    }
}
