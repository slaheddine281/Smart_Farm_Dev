<?php

namespace App\Repository;

use App\Entity\EmployeeTask;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EmployeeTask>
 */
class EmployeeTaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmployeeTask::class);
    }

    /**
     * Retourne toutes les tâches avec option de filtrage.
     *
     * @return EmployeeTask[]
     */
    public function findAllWithFilters(?string $query = null, ?string $position = null): array
    {
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.employee', 'e')
            ->addSelect('e');

        if ($query) {
            $qb->andWhere('e.first_name LIKE :q OR e.last_name LIKE :q OR t.task_description LIKE :q')
               ->setParameter('q', '%' . $query . '%');
        }

        if ($position) {
            $qb->andWhere('e.position = :pos')
               ->setParameter('pos', $position);
        }

        return $qb->orderBy('t.task_date', 'DESC')->getQuery()->getResult();
    }

    /**
     * @return EmployeeTask[]
     */
    public function findAllWithEmployee(): array
    {
        return $this->findAllWithFilters();
    }

    /**
     * Calcule le total des heures assignées à un employé pour une date donnée.
     */
    public function getTotalHoursByEmployeeAndDate(\App\Entity\Employee $employee, \DateTimeInterface $date, ?int $excludeTaskId = null): float
    {
        $qb = $this->createQueryBuilder('t')
            ->select('SUM(t.duration_hours)')
            ->where('t.employee = :employee')
            ->andWhere('t.task_date = :date')
            ->setParameter('employee', $employee)
            ->setParameter('date', $date->format('Y-m-d'));

        if ($excludeTaskId) {
            $qb->andWhere('t.id != :excludeId')
               ->setParameter('excludeId', $excludeTaskId);
        }

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * Retourne les statistiques de performance pour tous les employés.
     */
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getGlobalPerformanceStats(): array
    {
        return $this->createQueryBuilder('t')
            ->select('e.id, e.first_name, e.last_name, e.position')
            ->addSelect('SUM(t.duration_hours) as total_hours')
            ->addSelect('COUNT(t.id) as task_count')
            ->addSelect('AVG(t.duration_hours) as avg_hours_per_task')
            ->join('t.employee', 'e')
            ->groupBy('e.id')
            ->orderBy('total_hours', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les heures travaillées par jour pour un graphique (ex: 7 derniers jours).
     */
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getHoursPerDayForCharts(?int $limitDays = 7): array
    {
        $dateLimit = new \DateTime("-{$limitDays} days");

        return $this->createQueryBuilder('t')
            ->select('t.task_date, SUM(t.duration_hours) as total_hours')
            ->where('t.task_date >= :limit')
            ->setParameter('limit', $dateLimit->format('Y-m-d'))
            ->groupBy('t.task_date')
            ->orderBy('t.task_date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les tâches pour une plage de dates (calendrier).
     */
    /**
     * @return EmployeeTask[]
     */
    public function findByDateRange(\DateTimeInterface $start, \DateTimeInterface $end): array
    {
        return $this->createQueryBuilder('t')
            ->leftJoin('t.employee', 'e')
            ->addSelect('e')
            ->where('t.task_date >= :start')
            ->andWhere('t.task_date <= :end')
            ->setParameter('start', $start->format('Y-m-d'))
            ->setParameter('end', $end->format('Y-m-d'))
            ->getQuery()
            ->getResult();
    }
}
