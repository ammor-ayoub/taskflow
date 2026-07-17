<?php

namespace App\Controller;

use App\Entity\Departments;
use App\Form\DepartmentsType;
use App\Repository\DepartmentsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/departments')]
final class DepartmentsController extends AbstractController
{
    #[Route(name: 'app_departments_index', methods: ['GET', 'POST'])]
    public function index(
        DepartmentsRepository $departmentsRepository,
        Request $request,
        EntityManagerInterface $entityManager
        ): Response
    {
        $department = new Departments();
        $form = $this->createForm(DepartmentsType::class, $department);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($department);
            $entityManager->flush();

            return $this->redirectToRoute('app_departments_index', [], Response::HTTP_SEE_OTHER);
        }
        return $this->render('departments/index.html.twig', [
            'departments' => $departmentsRepository->findAll(),
            'department' => $department,
            'form' => $form
        ]);
    }

    #[Route('/{id}/edit', name: 'app_departments_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Departments $department,
        EntityManagerInterface $entityManager,
        DepartmentsRepository $departmentsRepository
        ): Response
    {
        $form = $this->createForm(DepartmentsType::class, $department);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_departments_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('departments/edit.html.twig', [
            'departments' => $departmentsRepository->findAll(),
            'department' => $department,
            'form' => $form,
        ]);
    }
}
