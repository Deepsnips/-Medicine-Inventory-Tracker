<?php

namespace App\Controller;

use App\Entity\Batch;
use App\Form\BatchType;
use App\Repository\BatchRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/batch')]
class BatchController extends AbstractController
{
    #[Route('/', name: 'app_batch_index', methods: ['GET'])]
    public function index(BatchRepository $batchRepository): Response
    {
        return $this->render('batch/index.html.twig', [
            'batches' => $batchRepository->findAll(),
        ]);
    }

    #[Route('/expired', name: 'app_batch_expired', methods: ['GET'])]
    public function expired(BatchRepository $batchRepository): Response
    {
        return $this->render('batch/expired.html.twig', [
            'batches' => $batchRepository->findExpiredBatches(),
        ]);
    }

    #[Route('/expiring-soon', name: 'app_batch_expiring_soon', methods: ['GET'])]
    public function expiringSoon(BatchRepository $batchRepository): Response
    {
        return $this->render('batch/expiring_soon.html.twig', [
            'batches' => $batchRepository->findExpiringSoonBatches(30),
        ]);
    }

    #[Route('/new', name: 'app_batch_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $batch = new Batch();
        $form = $this->createForm(BatchType::class, $batch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($batch);
            $entityManager->flush();

            $this->addFlash('success', 'Batch created successfully.');
            return $this->redirectToRoute('app_batch_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('batch/new.html.twig', [
            'batch' => $batch,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_batch_show', methods: ['GET'])]
    public function show(Batch $batch): Response
    {
        return $this->render('batch/show.html.twig', [
            'batch' => $batch,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_batch_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Batch $batch, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(BatchType::class, $batch);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Batch updated successfully.');
            return $this->redirectToRoute('app_batch_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('batch/edit.html.twig', [
            'batch' => $batch,
            'form' => $form,
        ]);
    }
}
