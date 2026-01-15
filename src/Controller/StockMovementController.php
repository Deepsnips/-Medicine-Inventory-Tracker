<?php

namespace App\Controller;

use App\Entity\Batch;
use App\Entity\StockMovement;
use App\Form\StockMovementType;
use App\Repository\StockMovementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/stock-movement')]
class StockMovementController extends AbstractController
{
    #[Route('/', name: 'app_stock_movement_index', methods: ['GET'])]
    public function index(StockMovementRepository $stockMovementRepository): Response
    {
        return $this->render('stock_movement/index.html.twig', [
            'stock_movements' => $stockMovementRepository->findRecentMovements(100),
        ]);
    }

    #[Route('/new', name: 'app_stock_movement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $stockMovement = new StockMovement();
        $form = $this->createForm(StockMovementType::class, $stockMovement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle stock in
            if ($stockMovement->getType() === 'in') {
                // Create or update batch
                $batchNumber = $stockMovement->getBatchNumber();
                if ($batchNumber) {
                    $batch = $entityManager->getRepository(Batch::class)->findOneBy([
                        'batchNumber' => $batchNumber,
                        'medicine' => $stockMovement->getMedicine(),
                    ]);

                    if (!$batch) {
                        $batch = new Batch();
                        $batch->setBatchNumber($batchNumber);
                        $batch->setMedicine($stockMovement->getMedicine());
                        $batch->setQuantity(0);
                        // Set expiry date - you might want to add this to the form
                        $batch->setExpiryDate(new \DateTime('+1 year'));
                    }

                    $batch->setQuantity($batch->getQuantity() + $stockMovement->getQuantity());
                    $entityManager->persist($batch);
                    $stockMovement->setBatch($batch);
                }
            }

            // Handle stock out
            if ($stockMovement->getType() === 'out') {
                $batch = $stockMovement->getBatch();
                if ($batch) {
                    if ($batch->getQuantity() < $stockMovement->getQuantity()) {
                        $this->addFlash('error', 'Insufficient stock in batch.');
                        return $this->render('stock_movement/new.html.twig', [
                            'stock_movement' => $stockMovement,
                            'form' => $form,
                        ]);
                    }
                    $batch->setQuantity($batch->getQuantity() - $stockMovement->getQuantity());
                    $entityManager->persist($batch);
                }
            }

            $entityManager->persist($stockMovement);
            $entityManager->flush();

            $this->addFlash('success', 'Stock movement recorded successfully.');
            return $this->redirectToRoute('app_stock_movement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('stock_movement/new.html.twig', [
            'stock_movement' => $stockMovement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_stock_movement_show', methods: ['GET'])]
    public function show(StockMovement $stockMovement): Response
    {
        return $this->render('stock_movement/show.html.twig', [
            'stock_movement' => $stockMovement,
        ]);
    }
}
