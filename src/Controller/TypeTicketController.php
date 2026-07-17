<?php

namespace App\Controller;

use App\Entity\TypeTicket;
use App\Form\TypeTicketType;
use App\Repository\TypeTicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/type/ticket')]
final class TypeTicketController extends AbstractController
{
    #[Route(name: 'app_type_ticket_index', methods: ['GET', 'POST'])]
    public function index(Request $request,
                         TypeTicketRepository $typeTicketRepository,
                         EntityManagerInterface $entityManager): Response
    {
        $typeTicket = new TypeTicket();
        $form = $this->createForm(TypeTicketType::class, $typeTicket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($typeTicket);
            $entityManager->flush();

            return $this->redirectToRoute('app_type_ticket_index', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('type_ticket/index.html.twig', [
            'type_tickets' => $typeTicketRepository->findAll(),
            'type_ticket' => $typeTicket,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_type_ticket_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        TypeTicket $typeTicket,
        EntityManagerInterface $entityManager,
        TypeTicketRepository $typeTicketRepository
        ): Response
    {
        $form = $this->createForm(TypeTicketType::class, $typeTicket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_type_ticket_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('type_ticket/edit.html.twig', [
            'type_tickets' => $typeTicketRepository->findAll(),
            'type_ticket' => $typeTicket,
            'form' => $form,
        ]);
    }
}
