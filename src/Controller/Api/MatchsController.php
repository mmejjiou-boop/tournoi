<?php

namespace App\Controller\Api;

use App\Entity\Matchs;
use App\Exception\BusinessException;
use App\Repository\EquipeRepository;
use App\Repository\MatchsRepository;
use App\Repository\TournoiRepository;
use App\Service\MatchsManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/matchs')]
class MatchsController extends AbstractController
{
    #[Route('', name: 'app_api_match_index', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function index(MatchsRepository $repository): JsonResponse
    {
        return $this->json(array_map([$this, 'normalize'], $repository->findAll()));
    }

    #[Route('/{id}', name: 'app_api_match_show', methods: ['GET'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function show(?Matchs $match): JsonResponse
    {
        if (!$match) {
            return $this->json(['erreur' => 'Match introuvable.'], Response::HTTP_NOT_FOUND);
        }

        return $this->json($this->normalize($match));
    }

    #[Route('', name: 'app_api_match_create', methods: ['POST'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function create(
        Request $request,
        MatchsManager $manager,
        TournoiRepository $tournoiRepository,
        EquipeRepository $equipeRepository,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];

        $tournoi = $tournoiRepository->find($data['tournoiId'] ?? 0);
        $equipe1 = $equipeRepository->find($data['equipe1Id'] ?? 0);
        $equipe2 = $equipeRepository->find($data['equipe2Id'] ?? 0);

        if (!$tournoi || !$equipe1 || !$equipe2) {
            return $this->json(['erreur' => 'Tournoi ou équipe introuvable.'], Response::HTTP_BAD_REQUEST);
        }

        if (empty($data['dateHeure'])) {
            return $this->json(['erreur' => 'La date et heure sont obligatoires.'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $match = $manager->creerMatch($tournoi, $equipe1, $equipe2, new \DateTime($data['dateHeure']));
        } catch (BusinessException $e) {
            return $this->json(['erreur' => $e->getMessage()], Response::HTTP_CONFLICT);
        }

        return $this->json($this->normalize($match), Response::HTTP_CREATED);
    }

    #[Route('/{id}/resultat', name: 'app_api_match_resultat', methods: ['PUT'])]
    #[IsGranted('ROLE_ORGANISATEUR')]
    public function resultat(?Matchs $match, Request $request, MatchsManager $manager): JsonResponse
    {
        if (!$match) {
            return $this->json(['erreur' => 'Match introuvable.'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        if (!isset($data['scoreEquipe1'], $data['scoreEquipe2'])) {
            return $this->json(['erreur' => 'Les deux scores sont obligatoires.'], Response::HTTP_BAD_REQUEST);
        }

        try {
            $match = $manager->enregistrerResultat($match, (int) $data['scoreEquipe1'], (int) $data['scoreEquipe2']);
        } catch (BusinessException $e) {
            return $this->json(['erreur' => $e->getMessage()], Response::HTTP_CONFLICT);
        }

        return $this->json($this->normalize($match));
    }

    #[Route('/{id}', name: 'app_api_match_delete', methods: ['DELETE'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(?Matchs $match, EntityManagerInterface $em): JsonResponse
    {
        if (!$match) {
            return $this->json(['erreur' => 'Match introuvable.'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($match);
        $em->flush();

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }

    private function normalize(Matchs $match): array
    {
        return [
            'id' => $match->getId(),
            'dateHeure' => $match->getDateHeure()?->format('Y-m-d H:i'),
            'termine' => $match->isTermine(),
            'scoreEquipe1' => $match->getScoreEquipe1(),
            'scoreEquipe2' => $match->getScoreEquipe2(),
            'tournoi' => [
                'id' => $match->getTournoi()?->getId(),
                'nom' => $match->getTournoi()?->getNom(),
            ],
            'equipe1' => [
                'id' => $match->getEquipe1()?->getId(),
                'nom' => $match->getEquipe1()?->getNom(),
            ],
            'equipe2' => [
                'id' => $match->getEquipe2()?->getId(),
                'nom' => $match->getEquipe2()?->getNom(),
            ],
        ];
    }
}