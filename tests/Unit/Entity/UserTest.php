<?php

namespace App\Tests\Unit\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testUserEmailSetterAndGetter(): void
    {
        $user = new User();
        $user->setEmail('admin@smartfarm.tn');
        $this->assertEquals('admin@smartfarm.tn', $user->getEmail());
    }

    public function testUserRoleSetterAndGetter(): void
    {
        $user = new User();
        $user->setRole('ADMIN');
        $this->assertEquals('ADMIN', $user->getRole());
    }

    public function testUserUsernameSetterAndGetter(): void
    {
        $user = new User();
        $user->setUsername('admin_farm');
        $this->assertEquals('admin_farm', $user->getUsername());
    }

    public function testUserFieldsAreNullByDefault(): void
    {
        $user = new User();
        $this->assertNull($user->getId());
        $this->assertNull($user->getEmail());
        $this->assertNull($user->getRole());
    }
}
