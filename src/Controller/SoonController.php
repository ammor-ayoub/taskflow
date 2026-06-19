<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SoonController extends AbstractController
{
    #[Route('/soon/{page}', name: 'app_soon')]
    public function index(string $page): Response
    {
        if (!$this->getAccessDecision(['ROLE_ADMIN'])) {
            throw $this->createAccessDeniedException();
        }
        return $this->render('soon/index.html.twig', [
            'controller_name' => 'SoonController',
            'page' => $page
        ]);
    }
}
