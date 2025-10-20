<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LikedController extends AbstractController
{
    #[Route('/liked', name: 'app_liked')]
    public function index(): Response
    {
        return $this->render('liked/index.html.twig', [
            'controller_name' => 'LikedController',
        ]);
    }
}
