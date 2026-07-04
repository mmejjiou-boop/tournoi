<?php

namespace App\Controller\Api;

use App\Entity\Tournoi;
use App\Repository\TournoiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/tournois')]
class TournoiController extends AbstractController
{
    #[Route('', name: 'app_api_tournoi_index', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function index(TournoiRepository $tournoiRepository): JsonResponse
    {
        $tournois = $tournoiRepository->findAll();

        $data = [];

        foreach ($tournois as $tournoi) {
            $data[] = [
                'id' => $tournoi->getId(),
                'nom' => $tournoi->getNom(),
                'lieu' => $tournoi->getLieu(),
                'date_debut' => $tournoi->getDateDebut()?->format('Y-m-d'),
                'date_fin' => $tournoi->getDateFin()?->format('Y-m-d'),
            ];
        }

        return $this->json($data);
    }

    #[Route('/{id}', name: 'app_api_tournoi_show', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function show(Tournoi $tournoi): JsonResponse
    {
        return $this->json([
            'id' => $tournoi->getId(),
            'nom' => $tournoi->getNom(),
            'lieu' => $tournoi->getLieu(),
            'date_debut' => $tournoi->getDateDebut()?->format('Y-m-d'),
            'date_fin' => $tournoi->getDateFin()?->format('Y-m-d'),
        ]);
    }

    #[Route('', name: 'app_api_tournoi_create', methods: ['POST'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nom'], $data['lieu'], $data['date_debut'], $data['date_fin'])) {
            return $this->json(['error' => 'Données manquantes'], 400);
        }

        $tournoi = new Tournoi();
        $tournoi->setNom($data['nom']);
        $tournoi->setLieu($data['lieu']);
        $tournoi->setDateDebut(new \DateTime($data['date_debut']));
        $tournoi->setDateFin(new \DateTime($data['date_fin']));

        $em->persist($tournoi);
        $em->flush();

        return $this->json([
            'message' => 'Tournoi créé avec succès',
            'id' => $tournoi->getId()
        ], 201);
    }

    #[Route('/{id}', name: 'app_api_tournoi_update', methods: ['PUT'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function update(Tournoi $tournoi, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) {
            $tournoi->setNom($data['nom']);
        }

        if (isset($data['lieu'])) {
            $tournoi->setLieu($data['lieu']);
        }

        if (isset($data['date_debut'])) {
            $tournoi->setDateDebut(new \DateTime($data['date_debut']));
        }

        if (isset($data['date_fin'])) {
            $tournoi->setDateFin(new \DateTime($data['date_fin']));
        }

        $em->flush();

        return $this->json(['message' => 'Tournoi mis à jour']);
    }

    #[Route('/{id}', name: 'app_api_tournoi_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Tournoi $tournoi, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($tournoi);
        $em->flush();

        return $this->json(['message' => 'Tournoi supprimé']);
    }
}