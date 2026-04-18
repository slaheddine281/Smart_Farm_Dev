<?php

namespace App\Repository;

use App\Entity\Employee;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }

    /**
     * Retourne tous les employés avec option de filtrage et tri.
     *
     * @return Employee[]
     */
    public function findAllWithFilters(?string $query = null, ?string $position = null, string $sort = 'id', string $direction = 'DESC'): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.employeeTasks', 't')
            ->addSelect('t');

        if ($query) {
            $qb->andWhere('e.first_name LIKE :q OR e.last_name LIKE :q')
               ->setParameter('q', '%' . $query . '%');
        }

        if ($position) {
            $qb->andWhere('e.position = :pos')
               ->setParameter('pos', $position);
        }

        $validSortFields = ['first_name', 'last_name', 'position', 'id'];
        $sortField = in_array($sort, $validSortFields) ? 'e.' . $sort : 'e.id';
        $qb->orderBy($sortField, $direction === 'ASC' ? 'ASC' : 'DESC');

        return $qb->getQuery()->getResult();
    }

    public function findAllWithTasks(): array
    {
        return $this->findAllWithFilters();
    }
}
