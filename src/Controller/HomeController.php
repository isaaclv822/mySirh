<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
    
    #[IsGranted('IS_AUTHENTIFIEFD_FULLY', statusCode: 403)]
    #[Route('/profile', name: 'app_profile')]
    public function profile(): Response
    {
        return $this->render('home/votre_espace.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
}