<?php

namespace App\Repository;

use App\Entity\Animal;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Animal>
 */
class AnimalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Animal::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function getAdminStatistics(): array
    {
        return [
            'total' => $this->count([]),
            'by_type' => $this->createQueryBuilder('a')
                ->select('a.type, COUNT(a.id) as count')
                ->groupBy('a.type')
                ->getQuery()
                ->getResult(),
            'sick' => $this->count(['health_status' => 'Malade']),
        ];
    }

    /**
     * @return Animal[]
     */
    public function searchAndSort(?string $search, string $sortBy, string $order): array
    {
        $qb = $this->createQueryBuilder('a');

        if ($search) {
            $orX = $qb->expr()->orX(
                $qb->expr()->like('a.type', ':s'),
                $qb->expr()->like('a.breed', ':s'),
                $qb->expr()->like('a.health_status', ':s')
            );

            if (is_numeric($search)) {
                $orX->add($qb->expr()->eq('a.id', ':id'));
                $qb->setParameter('id', (int)$search);
            }

            $qb->andWhere($orX)
               ->setParameter('s', '%' . $search . '%');
        }

        $allowedSorts = [
            'id' => 'a.id', 
            'type' => 'a.type', 
            'breed' => 'a.breed', 
            'health_status' => 'a.health_status', 
            'birthDate' => 'a.birth_date'
        ];
        $sort = $allowedSorts[$sortBy] ?? 'a.id';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        return $qb->orderBy($sort, $order)->getQuery()->getResult();
    }
}
