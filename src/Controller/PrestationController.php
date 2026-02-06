<?php

namespace App\Controller;

use App\Entity\Prestation;
use App\Form\PrestationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PrestationController extends AbstractController
{
    #[Route('/prestation/new', name: 'app_prestation_new')]
    public function new(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $prestation = new Prestation();

        // date automatique
        $prestation->setCreatedAt(new \DateTimeImmutable());

        $form = $this->createForm(PrestationType::class, $prestation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($prestation);
            $em->flush();

            return $this->redirectToRoute('app_home');
        }

        return $this->render('prestation/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/prestation/{id}', name: 'app_prestation_show')]
    public function show(Prestation $prestation): Response
    {
        return $this->render('prestation/show.html.twig', [
            'prestation' => $prestation,
        ]);
    }
}