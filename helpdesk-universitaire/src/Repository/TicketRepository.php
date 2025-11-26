<?php

namespace App\Repository;

use App\Entity\Ticket;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ticket>
 */
class TicketRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ticket::class);
    }

    /**
     * @return Ticket[] Returns an array of Ticket objects
     */
    public function findByStudent(User $student): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.student = :student')
            ->setParameter('student', $student)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Ticket[] Returns an array of Ticket objects
     */
    public function findByTechnician(User $technician): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.assignedTechnician = :technician')
            ->setParameter('technician', $technician)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Ticket[] Returns an array of Ticket objects
     */
    public function findUnassigned(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.assignedTechnician IS NULL')
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Ticket[] Returns an array of Ticket objects
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('t')
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}

