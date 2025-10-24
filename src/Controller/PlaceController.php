<?php

namespace App\Controller;

use App\Repository\PlaceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlaceController extends AbstractController
{
    #[Route('/place/{slug}', name: 'app_place_show')]
    public function show(string $slug, PlaceRepository $placeRepository): Response
    {
        $place = $placeRepository->findWithEquipments($slug);

        if (!$place) {
            throw $this->createNotFoundException('Place not found');
        }

        return $this->render('place/show.html.twig', [
            'place' => $place,
        ]);
    }

    #[Route('/place', name: 'app_place')]
    public function showAll(PlaceRepository $placeRepository): Response
    {
        $place = $placeRepository->findAll();

        if ($place) {
            return $this->render('place/venues.html.twig', [
                'place' => $place,
            ]);
        } else {
            throw $this->createNotFoundException('No places');
        }
    }
}
