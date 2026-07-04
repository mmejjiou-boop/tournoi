<?php

namespace App\Controller\Api;

use App\Entity\Equipe;
use App\Repository\EquipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/equipes')]
class EquipeController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function index(EquipeRepository $equipeRepository): JsonResponse
    {
        $equipes = $equipeRepository->findAll();

        return $this->json($equipes);
    }

    #[Route('/{id}', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function show(Equipe $equipe): JsonResponse
    {
        return $this->json($equipe);
    }

    #[Route('', methods: ['POST'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nom'], $data['ville'], $data['categorie'])) {
            return $this->json([
                'error' => 'Champs manquants (nom, ville, categorie)'
            ], 400);
        }

        $equipe = new Equipe();
        $equipe->setNom($data['nom']);
        $equipe->setVille($data['ville']);
        $equipe->setCategorie($data['categorie']);
        $equipe->setDateInscription(new \DateTimeImmutable());

        $em->persist($equipe);
        $em->flush();

        return $this->json($equipe, 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function update(
        Equipe $equipe,
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) {
            $equipe->setNom($data['nom']);
        }

        if (isset($data['ville'])) {
            $equipe->setVille($data['ville']);
        }

        if (isset($data['categorie'])) {
            $equipe->setCategorie($data['categorie']);
        }

        $em->flush();

        return $this->json($equipe);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Equipe $equipe, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($equipe);
        $em->flush();

        return $this->json([
            'message' => 'Equipe supprimée'
        ], 200);
    }
}