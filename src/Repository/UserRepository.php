<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * @return User[]
     */
    public function findBySearchAndSort(?string $search, ?string $sortBy = 'id', ?string $order = 'ASC'): array
    {
        return $this->getQueryBySearchAndSort($search, $sortBy, $order)->getQuery()->getResult();
    }

    public function getQueryBySearchAndSort(?string $search, ?string $sortBy = 'id', ?string $order = 'ASC'): \Doctrine\ORM\QueryBuilder
    {
        $qb = $this->createQueryBuilder('u');

        if ($search) {
            $qb->andWhere('u.username LIKE :search OR u.email.email LIKE :search')
               ->setParameter('search', '%' . $search . '%');
        }

        $validFields = ['id', 'username', 'email', 'role'];
        if (in_array($sortBy, $validFields)) {
            $qb->orderBy('u.' . $sortBy, $order === 'DESC' ? 'DESC' : 'ASC');
        }

        return $qb;
    }

}
