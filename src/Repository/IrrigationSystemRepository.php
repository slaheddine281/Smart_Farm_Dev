<?php

namespace App\Repository;

use App\Entity\IrrigationSystem;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<IrrigationSystem>
 */
class IrrigationSystemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IrrigationSystem::class);
    }

    /**
     * @return IrrigationSystem[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('i')
            ->leftJoin('i.user', 'u')->addSelect('u')
            ->orderBy('i.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return IrrigationSystem[]
     */
    public function findByOwner(User $owner): array
    {
        return $this->createQueryBuilder('i')
            ->andWhere('i.user = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('i.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Liste des systèmes d’un propriétaire avec leurs capteurs sol (évite N+1).
     *
     * @return IrrigationSystem[]
     */
    public function findByOwnerWithSoilSensors(User $owner): array
    {
        return $this->createQueryBuilder('i')
            ->leftJoin('i.soilSensors', 's')->addSelect('s')
            ->andWhere('i.user = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('i.id', 'DESC')
            ->addOrderBy('s.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Recherche / filtres pour la liste admin (AJAX).
     *
     * @return IrrigationSystem[]
     */
    public function searchForAdmin(?string $search, string $sortBy, string $order, string $autoFilter = 'all'): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.user', 'u')->addSelect('u');

        if ($search !== null && '' !== trim($search)) {
            $term = '%'.mb_strtolower(trim($search)).'%';
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('LOWER(COALESCE(i.zone_name, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(i.status, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(u.email, \'\'))', ':q'),
                $qb->expr()->like('LOWER(COALESCE(u.username, \'\'))', ':q'),
                $qb->expr()->eq('i.id', ':idExact')
            ));
            $qb->setParameter('q', $term);
            $qb->setParameter('idExact', ctype_digit(trim($search)) ? (int) trim($search) : -1);
        }

        if ('1' === $autoFilter) {
            $qb->andWhere('i.automatic_mode = :true')->setParameter('true', true);
        } elseif ('0' === $autoFilter) {
            $qb->andWhere('(i.automatic_mode = :false OR i.automatic_mode IS NULL)')->setParameter('false', false);
        }

        $order = 'ASC' === strtoupper($order) ? 'ASC' : 'DESC';
        $sortMap = [
            'id' => 'i.id',
            'zone' => 'i.zone_name',
            'status' => 'i.status',
            'user' => 'u.email',
        ];
        $col = $sortMap[$sortBy] ?? 'i.id';
        $qb->orderBy($col, $order);

        return $qb->getQuery()->getResult();
    }

    /**
     * Indicateurs globaux (admin).
     *
     * @return array{total: int, automatic_on: int, with_owner: int, without_owner: int}
     */
    public function getAdminStatistics(): array
    {
        $total = (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $automaticOn = (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->where('i.automatic_mode = :t')
            ->setParameter('t', true)
            ->getQuery()
            ->getSingleScalarResult();

        $withOwner = (int) $this->createQueryBuilder('i')
            ->select('COUNT(i.id)')
            ->where('i.user IS NOT NULL')
            ->getQuery()
            ->getSingleScalarResult();

        return [
            'total' => $total,
            'automatic_on' => $automaticOn,
            'with_owner' => $withOwner,
            'without_owner' => max(0, $total - $withOwner),
        ];
    }

    //    /**
    //     * @return IrrigationSystem[] Returns an array of IrrigationSystem objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?IrrigationSystem
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
