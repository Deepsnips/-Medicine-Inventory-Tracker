<?php

namespace App\Controller;

use App\Repository\BatchRepository;
use App\Repository\MedicineRepository;
use App\Repository\StockMovementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        MedicineRepository $medicineRepository,
        BatchRepository $batchRepository,
        StockMovementRepository $stockMovementRepository
    ): Response {
        $medicines = $medicineRepository->findAll();
        $lowStockMedicines = $medicineRepository->findLowStockMedicines();
        $expiredBatches = $batchRepository->findExpiredBatches();
        $expiringSoonBatches = $batchRepository->findExpiringSoonBatches(30);
        $recentMovements = $stockMovementRepository->findRecentMovements(10);

        return $this->render('dashboard/index.html.twig', [
            'medicines' => $medicines,
            'lowStockMedicines' => $lowStockMedicines,
            'expiredBatches' => $expiredBatches,
            'expiringSoonBatches' => $expiringSoonBatches,
            'recentMovements' => $recentMovements,
        ]);
    }
}
