<?php

namespace App\Controller;

use App\Repository\AvisRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

// Accès restreint aux utilisateurs connectés via access_control dans config/packages/security.yaml
class SentimentController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $chatbotApiUrl,
    ) {
    }

    #[Route('/avis-clients', name: 'app_avis_clients')]
    public function index(AvisRepository $avisRepository): Response
    {
        $baseUrl = rtrim(str_replace('/chat', '', $this->chatbotApiUrl), '/');

        // Source 1 : historique (dataset Excel d'origine, servi par Flask)
        $historique = null;
        try {
            $response = $this->httpClient->request('GET', $baseUrl . '/sentiment/global', ['timeout' => 10]);
            $data = $response->toArray(false);
            if (!isset($data['error'])) {
                $historique = $data;
            }
        } catch (\Throwable $e) {
            // service indisponible, on continue avec les avis en direct seulement
        }

        // Source 2 : avis déposés en direct dans l'application (base MySQL)
        $statsLiveParCategorie = $avisRepository->statsParCategorie();
        $negatifsLive = $avisRepository->findNegatifsPrioritaires(5);
        $totalLive = count($avisRepository->findAllOrderedByRecent());

        if ($historique === null && $totalLive === 0) {
            return $this->render('sentiment/index.html.twig', [
                'available' => false,
                'reason' => "Aucun avis disponible pour le moment (service d'analyse hors ligne et aucun avis déposé dans l'application).",
            ]);
        }

        // Fusion des 2 sources, catégorie par catégorie
        $categories = array_unique(array_merge(
            array_keys($historique['par_categorie'] ?? []),
            array_keys($statsLiveParCategorie)
        ));

        $parCategorie = [];
        foreach ($categories as $cat) {
            $h = $historique['par_categorie'][$cat] ?? ['positif' => 0, 'neutre' => 0, 'négatif' => 0, 'total' => 0, 'note_moyenne' => null];
            $l = $statsLiveParCategorie[$cat] ?? ['positif' => 0, 'neutre' => 0, 'négatif' => 0, 'total' => 0, 'note_moyenne' => null];

            $total = $h['total'] + $l['total'];
            $sommeNotes = ($h['note_moyenne'] ?? 0) * $h['total'] + ($l['note_moyenne'] ?? 0) * $l['total'];

            $parCategorie[$cat] = [
                'positif' => $h['positif'] + $l['positif'],
                'neutre' => $h['neutre'] + $l['neutre'],
                'négatif' => $h['négatif'] + $l['négatif'],
                'total' => $total,
                'note_moyenne' => $total > 0 ? round($sommeNotes / $total, 2) : null,
            ];
        }

        // Totaux globaux (recalculés depuis le détail par catégorie, garantit la cohérence)
        $global = ['positif' => 0, 'neutre' => 0, 'négatif' => 0, 'total' => 0];
        $sommeNotesGlobal = 0;
        foreach ($parCategorie as $c) {
            $global['positif'] += $c['positif'];
            $global['neutre'] += $c['neutre'];
            $global['négatif'] += $c['négatif'];
            $global['total'] += $c['total'];
            $sommeNotesGlobal += ($c['note_moyenne'] ?? 0) * $c['total'];
        }
        $global['note_moyenne'] = $global['total'] > 0 ? round($sommeNotesGlobal / $global['total'], 2) : null;

        // Avis négatifs prioritaires : fusion historique + direct, triés par confiance
        $avisNegatifs = array_merge(
            $historique['avis_negatifs_prioritaires'] ?? [],
            array_map(fn ($a) => [
                'Nom_Produit' => $a->getProduitNom(),
                'Commentaire' => $a->getCommentaire(),
                'Note' => $a->getNote(),
                'confiance' => $a->getSentimentConfiance() ?? 0,
            ], $negatifsLive)
        );
        usort($avisNegatifs, fn ($a, $b) => $b['confiance'] <=> $a['confiance']);
        $avisNegatifs = array_slice($avisNegatifs, 0, 5);

        return $this->render('sentiment/index.html.twig', [
            'available' => true,
            'global' => $global,
            'parCategorie' => $parCategorie,
            'avisNegatifs' => $avisNegatifs,
            'totalLive' => $totalLive,
        ]);
    }
}