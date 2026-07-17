<?php

namespace App\Controller;

use App\Entity\Statuses;
use App\Form\StatusesType;
use App\Repository\StatusesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/statuses')]
final class StatusesController extends AbstractController
{
    #[Route(name: 'app_statuses_index', methods: ['GET','POST'])]
    public function index(
        Request $request,
        StatusesRepository $statusesRepository,
        EntityManagerInterface $entityManager,
    ): Response
    {
        $status = new Statuses();
        $form = $this->createForm(StatusesType::class, $status);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($status);
            $entityManager->flush();

            return $this->redirectToRoute('app_statuses_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('statuses/index.html.twig', [
            'statuses' => $statusesRepository->findAll(),
            'status' => $status,
            'form' => $form
        ]);
    }

    #[Route('/{id}/edit', name: 'app_statuses_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Statuses $status, 
        EntityManagerInterface $entityManager,
        StatusesRepository $statusesRepository
        ): Response
    {
        $form = $this->createForm(StatusesType::class, $status);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_statuses_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('statuses/edit.html.twig', [
            'statuses' => $statusesRepository->findAll(),
            'status' => $status,
            'form' => $form,
        ]);
    }
}
