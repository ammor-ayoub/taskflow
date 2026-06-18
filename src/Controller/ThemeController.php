<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ThemeController extends AbstractController
{
    #[Route('/theme/{theme}/mode', name: 'app_theme_mode')]
    #[Route('/theme/mode', name: 'app_theme_mode')]
    public function index(?string $theme,Request $request): Response
    {
        $response = new Response();
        if($theme)
        {   
            $cookie = Cookie::create('theme', $theme);
            $response->headers->setCookie($cookie);
            $response->setContent('OK');
            $response->setStatusCode(Response::HTTP_OK);
            return $response;  
        }
        return $this->render('theme/index.html.twig', [
            'mode' => $request->cookies->get('theme','dark'),
        ]);
    }

}
