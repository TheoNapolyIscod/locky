<?php

namespace App\Controller;

use App\Repository\PrestationRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        PrestationRepository $prestationRepository,
        UserRepository $userRepository
    ): Response {
        // 10 dernières prestations
        $prestations = $prestationRepository->findLastPrestations(10);

        // Dernier utilisateur inscrit
        $lastUser = $userRepository->findLastRegisteredUser();

        return $this->render('home/index.html.twig', [
            'prestations' => $prestations,
            'lastUser' => $lastUser,
        ]);
    }
}