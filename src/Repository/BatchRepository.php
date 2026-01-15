<?php

namespace App\Repository;

use App\Entity\Batch;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Batch>
 */
class BatchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Batch::class);
    }

    /**
     * @return Batch[] Returns an array of expired batches
     */
    public function findExpiredBatches(): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.expiryDate < :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('b.expiryDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Batch[] Returns batches expiring within specified days
     */
    public function findExpiringSoonBatches(int $days = 30): array
    {
        $now = new \DateTime();
        $threshold = new \DateTime("+{$days} days");

        return $this->createQueryBuilder('b')
            ->andWhere('b.expiryDate >= :now')
            ->andWhere('b.expiryDate <= :threshold')
            ->setParameter('now', $now)
            ->setParameter('threshold', $threshold)
            ->orderBy('b.expiryDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
