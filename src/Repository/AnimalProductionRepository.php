<?php

namespace App\Repository;

use App\Entity\AnimalProduction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AnimalProduction>
 */
class AnimalProductionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AnimalProduction::class);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getProductionTrends(int $days = 30): array
    {
        $startDate = (new \DateTime())->modify("-$days days");

        return $this->createQueryBuilder('p')
            ->select('p.production_date, SUM(p.quantity) as total_quantity')
            ->where('p.production_date >= :start')
            ->setParameter('start', $startDate)
            ->groupBy('p.production_date')
            ->orderBy('p.production_date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return AnimalProduction[]
     */
    public function searchAndSort(?string $search, string $sortBy, string $order): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.animal', 'a')
            ->addSelect('a');

        if ($search) {
            $orX = $qb->expr()->orX(
                $qb->expr()->like('p.production_type', ':s'),
                $qb->expr()->like('a.type', ':s')
            );

            if (is_numeric($search)) {
                $orX->add($qb->expr()->eq('p.id', ':id'));
                $qb->setParameter('id', (int)$search);
            }

            $qb->andWhere($orX)
               ->setParameter('s', '%' . $search . '%');
        }

        $allowedSorts = [
            'id' => 'p.id', 
            'date' => 'p.production_date', 
            'type' => 'p.production_type', 
            'quantity' => 'p.quantity',
            'animal' => 'a.type'
        ];
        $sort = $allowedSorts[$sortBy] ?? 'p.production_date';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

        return $qb->orderBy($sort, $order)->getQuery()->getResult();
    }

    //    /**
    //     * @return AnimalProduction[] Returns an array of AnimalProduction objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?AnimalProduction
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
