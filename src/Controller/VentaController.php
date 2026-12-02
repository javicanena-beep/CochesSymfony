<?php

namespace App\Controller;

use App\Entity\Venta;
use App\Form\VentaType;
use App\Repository\VentaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/venta')]
final class VentaController extends AbstractController
{
    #[Route(name: 'app_venta_index', methods: ['GET'])]
    public function index(VentaRepository $ventaRepository): Response
    {
        return $this->render('venta/index.html.twig', [
            'ventas' => $ventaRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_venta_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $ventum = new Venta();
        $form = $this->createForm(VentaType::class, $ventum);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $coche = $ventum->getCoche();
            if ($coche === null || !$coche->isDisponible() || $coche->getCompras()->isEmpty()) {
                $this->addFlash('error', 'Solo se puede vender un coche disponible que haya sido comprado.');

                return $this->redirectToRoute('app_venta_new');
            }

            $coche->setDisponible(false);

            $entityManager->persist($ventum);
            $entityManager->flush();

            $this->addFlash('success', 'Venta registrada correctamente.');

            return $this->redirectToRoute('app_venta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('venta/new.html.twig', [
            'ventum' => $ventum,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_venta_show', methods: ['GET'])]
    public function show(Venta $ventum): Response
    {
        return $this->render('venta/show.html.twig', [
            'ventum' => $ventum,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_venta_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Venta $ventum, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VentaType::class, $ventum, ['edicion' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_venta_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('venta/edit.html.twig', [
            'ventum' => $ventum,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_venta_delete', methods: ['POST'])]
    public function delete(Request $request, Venta $ventum, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$ventum->getId(), $request->getPayload()->getString('_token'))) {
            $coche = $ventum->getCoche();
            if (
                $coche === null
                || $coche->isDisponible()
                || $coche->getVentas()->count() !== 1
                || $coche->getCompras()->count() !== 1
            ) {
                $this->addFlash('error', 'No se puede eliminar esta venta porque forma parte del historial del coche.');

                return $this->redirectToRoute('app_venta_index');
            }

            $coche->setDisponible(true);
            $entityManager->remove($ventum);
            $entityManager->flush();
            $this->addFlash('success', 'Venta eliminada y coche marcado como disponible.');
        }

        return $this->redirectToRoute('app_venta_index', [], Response::HTTP_SEE_OTHER);
    }
}
