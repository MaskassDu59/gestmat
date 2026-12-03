<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MaterielRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(MaterielRepository $materielRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'total' => $materielRepository->count([]),
        ]);
    }

    #[Route('/accueil', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->redirectToRoute('app_home');
    }
}
