<?php

namespace App\Repository;

use App\Entity\Medicine;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Medicine>
 */
class MedicineRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Medicine::class);
    }

    /**
     * @return Medicine[] Returns an array of Medicine objects with low stock
     */
    public function findLowStockMedicines(): array
    {
        $medicines = $this->findAll();
        $lowStockMedicines = [];

        foreach ($medicines as $medicine) {
            if ($medicine->isLowStock()) {
                $lowStockMedicines[] = $medicine;
            }
        }

        return $lowStockMedicines;
    }
}
