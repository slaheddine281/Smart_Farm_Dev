<?php

namespace App\Repository;

use App\Entity\SoilSensor;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SoilSensor>
 */
class SoilSensorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SoilSensor::class);
    }

    /**
     * @return SoilSensor[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.irrigationSystem', 'i')->addSelect('i')
            ->leftJoin('i.user', 'u')->addSelect('u')
            ->orderBy('s.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Capteurs liés aux systèmes d'irrigation d'un utilisateur.
     *
     * @return SoilSensor[]
     */
    public function findByOwner(User $owner): array
    {
        return $this->createQueryBuilder('s')
            ->join('s.irrigationSystem', 'i')->addSelect('i')
            ->andWhere('i.user = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('s.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche / filtres pour la liste admin (AJAX).
     *
     * @return SoilSensor[]
     */
    public function searchForAdmin(?string $search, string $sortBy, string $order, string $linkedFilter = 'all'): array
    {
        $qb = $this->createQueryBuilder('s')
            ->leftJoin('s.irrigationSystem', 'i')->addSelect('i')
            ->leftJoin('i.user', 'u')->addSelect('u');

        if ($search !== null && '' !== trim($search)) {
            $term = '%'.mb_strtolower(trim($search)).'%';
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('LOWER(COALESCE(s.location, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(i.zone_name, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(u.email, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(u.username, \'\'))', ':q'),
                $qb->expr()->eq('s.id', ':idExact')
            ));
            $qb->setParameter('q', $term);
            $qb->setParameter('idExact', ctype_digit(trim($search)) ? (int) trim($search) : -1);
        }

        if ('1' === $linkedFilter) {
            $qb->andWhere('s.irrigationSystem IS NOT NULL');
        } elseif ('0' === $linkedFilter) {
            $qb->andWhere('s.irrigationSystem IS NULL');
        }

        $order = 'ASC' === strtoupper($order) ? 'ASC' : 'DESC';
        $sortMap = [
            'id' => 's.id',
            'location' => 's.location',
            'irrigation' => 'i.zone_name',
            'owner' => 'u.email',
        ];
        $col = $sortMap[$sortBy] ?? 's.id';
        $qb->orderBy($col, $order);

        return $qb->getQuery()->getResult();
    }

    /**
     * @return array{total: int, linked: int, orphan: int}
     */
    public function getAdminStatistics(): array
    {
        $total = (int) $this->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $linked = (int) $this->createQueryBuilder('s')
            ->select('COUNT(s.id)')
            ->where('s.irrigationSystem IS NOT NULL')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total' => $total,
            'linked' => $linked,
            'orphan' => max(0, $total - $linked),
        ];
    }

    //    /**
    //     * @return SoilSensor[] Returns an array of SoilSensor objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?SoilSensor
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
