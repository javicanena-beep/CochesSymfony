<?php

namespace App\Controller;

use App\Entity\Compra;
use App\Form\CompraType;
use App\Repository\CompraRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/compra')]
final class CompraController extends AbstractController
{
    #[Route(name: 'app_compra_index', methods: ['GET'])]
    public function index(CompraRepository $compraRepository): Response
    {
        return $this->render('compra/index.html.twig', [
            'compras' => $compraRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_compra_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $compra = new Compra();
        $form = $this->createForm(CompraType::class, $compra);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $coche = $compra->getCoche();
            if ($coche === null || $coche->isDisponible()) {
                $this->addFlash('error', 'No se puede registrar una compra de un coche que ya está disponible.');

                return $this->redirectToRoute('app_compra_new');
            }

            $coche->setDisponible(true);

            $entityManager->persist($compra);
            $entityManager->flush();

            $this->addFlash('success', 'Compra registrada correctamente.');

            return $this->redirectToRoute('app_compra_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('compra/new.html.twig', [
            'compra' => $compra,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_compra_show', methods: ['GET'])]
    public function show(Compra $compra): Response
    {
        return $this->render('compra/show.html.twig', [
            'compra' => $compra,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_compra_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Compra $compra, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CompraType::class, $compra, ['edicion' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_compra_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('compra/edit.html.twig', [
            'compra' => $compra,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_compra_delete', methods: ['POST'])]
    public function delete(Request $request, Compra $compra, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$compra->getId(), $request->getPayload()->getString('_token'))) {
            $coche = $compra->getCoche();
            if (
                $coche === null
                || !$coche->isDisponible()
                || $coche->getCompras()->count() !== 1
                || $coche->getVentas()->count() !== 0
            ) {
                $this->addFlash('error', 'No se puede eliminar esta compra porque forma parte del historial del coche.');

                return $this->redirectToRoute('app_compra_index');
            }

            $coche->setDisponible(false);
            $entityManager->remove($compra);
            $entityManager->flush();
            $this->addFlash('success', 'Compra eliminada y coche marcado como no disponible.');
        }

        return $this->redirectToRoute('app_compra_index', [], Response::HTTP_SEE_OTHER);
    }
}
