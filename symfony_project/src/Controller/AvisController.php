<?php

namespace App\Controller;

use App\Entity\Avis;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

// Accès restreint aux utilisateurs connectés via access_control dans config/packages/security.yaml
class AvisController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $chatbotApiUrl,
    ) {
    }

    private function baseUrl(): string
    {
        return rtrim(str_replace('/chat', '', $this->chatbotApiUrl), '/');
    }

    #[Route('/avis-clients/nouveau', name: 'app_avis_nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        try {
            $response = $this->httpClient->request('GET', $this->baseUrl() . '/produits', ['timeout' => 10]);
            $produits = $response->toArray(false);
        } catch (\Throwable $e) {
            $produits = [];
        }

        return $this->render('avis/nouveau.html.twig', [
            'produits' => $produits,
            'produitsDisponibles' => count($produits) > 0,
        ]);
    }

    #[Route('/avis-clients/nouveau', name: 'app_avis_creer', methods: ['POST'])]
    public function creer(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $produitId = trim((string) $request->request->get('produit_id'));
        $produitNom = trim((string) $request->request->get('produit_nom'));
        $categorie = trim((string) $request->request->get('categorie'));
        $note = (int) $request->request->get('note');
        $commentaire = trim((string) $request->request->get('commentaire'));

        if ($produitId === '' || $produitNom === '' || $note < 1 || $note > 5 || mb_strlen($commentaire) < 5) {
            $this->addFlash('error', 'Merci de choisir un produit, une note (1 à 5), et de rédiger un commentaire (5 caractères minimum).');
            return $this->redirectToRoute('app_avis_nouveau');
        }

        $avis = new Avis();
        $avis->setUser($user);
        $avis->setProduitId($produitId);
        $avis->setProduitNom($produitNom);
        $avis->setCategorie($categorie ?: 'Non renseignée');
        $avis->setNote($note);
        $avis->setCommentaire($commentaire);

        // Analyse de sentiment à la volée via Flask — best effort : si le service
        // est indisponible, l'avis est quand même enregistré, juste sans sentiment.
        try {
            $response = $this->httpClient->request('POST', $this->baseUrl() . '/sentiment', [
                'json' => ['text' => $commentaire],
                'timeout' => 10,
            ]);
            $data = $response->toArray(false);
            if (!isset($data['error'])) {
                $avis->setSentiment($data['sentiment']);
                $avis->setSentimentConfiance($data['confiance']);
            }
        } catch (\Throwable $e) {
            // sentiment reste null, pas bloquant
        }

        $entityManager->persist($avis);
        $entityManager->flush();

        $this->addFlash('success', 'Merci pour votre avis !' . ($avis->getSentiment() ? '' : ' (analyse de sentiment momentanément indisponible, avis bien enregistré)'));

        return $this->redirectToRoute('app_avis_clients');
    }
}