<?php

namespace App\Tests\Unit\Service;

use App\Entity\User;
use App\Service\UserService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserServiceTest extends TestCase
{
    public function testCreateUserReturnsCorrectEmail(): void
    {
        $emMock = $this->createMock(EntityManagerInterface::class);
        $emMock->method('persist'); $emMock->method('flush');
        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);
        $hasherMock->method('hashPassword')->willReturn('hashed_pass');

        $service = new UserService($emMock, $hasherMock);
        $user = $service->createUser('farmer@smartfarm.tn', 'farmer01', 'secret', 'USER');

        $this->assertEquals('farmer@smartfarm.tn', $user->getEmail());
        $this->assertEquals('farmer01', $user->getUsername());
    }

    public function testCreateUserStoresHashedPassword(): void
    {
        $emMock = $this->createMock(EntityManagerInterface::class);
        $emMock->method('persist'); $emMock->method('flush');
        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);
        $hasherMock->method('hashPassword')->willReturn('$2y$hashed_value');

        $service = new UserService($emMock, $hasherMock);
        $user = $service->createUser('user@farm.tn', 'user01', 'monpass');

        $this->assertEquals('$2y$hashed_value', $user->getPasswordHash());
        $this->assertNotEquals('monpass', $user->getPasswordHash());
    }

    public function testCreateUserRoleIsSetCorrectly(): void
    {
        $emMock = $this->createMock(EntityManagerInterface::class);
        $emMock->method('persist'); $emMock->method('flush');
        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);
        $hasherMock->method('hashPassword')->willReturn('hash');

        $service = new UserService($emMock, $hasherMock);
        $user = $service->createUser('admin@farm.tn', 'admin01', 'pass', 'ADMIN');

        $this->assertEquals('ADMIN', $user->getRole());
    }

    public function testDeleteUserCallsRemoveAndFlush(): void
    {
        $user = new User();
        $user->setEmail('todelete@farm.tn');

        $emMock = $this->createMock(EntityManagerInterface::class);
        $emMock->expects($this->once())->method('remove')->with($user);
        $emMock->expects($this->once())->method('flush');
        $hasherMock = $this->createMock(UserPasswordHasherInterface::class);

        $service = new UserService($emMock, $hasherMock);
        $service->deleteUser($user);
        $this->assertTrue(true);
    }
}
