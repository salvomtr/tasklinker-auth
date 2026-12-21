<?php

namespace App\Controller;

use App\Repository\ProjetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProjetRepository $projetRepository): Response
    {
        // Le chef de projet voit tous les projets, les autres seulement les leurs
        if ($this->isGranted('ROLE_ADMIN')) {
            $projets = $projetRepository->findNonArchives();
        } else {
            $projets = $projetRepository->findNonArchivesByEmploye($this->getUser());
        }

        return $this->render('home/index.html.twig', [
            'projets' => $projets,
        ]);
    }
}
