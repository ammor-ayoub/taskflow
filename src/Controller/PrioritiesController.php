<?php

namespace App\Controller;

use App\Entity\Priorities;
use App\Form\PrioritiesType;
use App\Repository\PrioritiesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/priorities')]
final class PrioritiesController extends AbstractController
{
    #[Route(name: 'app_priorities_index', methods: ['GET', 'POST'])]
    public function index(
        PrioritiesRepository $prioritiesRepository,
        Request $request,
        EntityManagerInterface $entityManager
        ): Response
    {
        $priority = new Priorities();
        $form = $this->createForm(PrioritiesType::class, $priority);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($priority);
            $entityManager->flush();

            return $this->redirectToRoute('app_priorities_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('priorities/index.html.twig', [
            'priorities' => $prioritiesRepository->findAll(),
            'priority' => $priority,
            'form' => $form
        ]);
    }


    #[Route('/{id}/edit', name: 'app_priorities_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request, 
        Priorities $priority, 
        EntityManagerInterface $entityManager,
        PrioritiesRepository $prioritiesRepository
        ): Response
    {
        $form = $this->createForm(PrioritiesType::class, $priority);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_priorities_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('priorities/edit.html.twig', [
            'priorities' => $prioritiesRepository->findAll(),
            'priority' => $priority,
            'form' => $form,
        ]);
    }

}
