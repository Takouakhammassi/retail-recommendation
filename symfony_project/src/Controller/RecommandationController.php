<?php

namespace App\Controller;

use App\Entity\Avis;
use App\Entity\User;
use App\Repository\AvisRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

// Accès restreint aux utilisateurs connectés via access_control dans config/packages/security.yaml
class RecommandationController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $chatbotApiUrl,
    ) {
    }

    #[Route('/recommandations', name: 'app_recommandations')]
    public function index(AvisRepository $avisRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        $mesAvis = $avisRepository->findByUser($user);
        $produitsInteret = array_map(fn (Avis $a) => $a->getProduitId(), $mesAvis);

        $baseUrl = rtrim(str_replace('/chat', '', $this->chatbotApiUrl), '/');

        try {
            $response = $this->httpClient->request('POST', $baseUrl . '/recommandations', [
                'json' => ['produits_ids' => $produitsInteret, 'top_n' => 8],
                'timeout' => 10,
            ]);
            $data = $response->toArray(false);
        } catch (\Throwable $e) {
            $data = null;
        }

        if ($data === null || isset($data['error'])) {
            return $this->render('recommandation/index.html.twig', [
                'available' => false,
                'reason' => $data['error'] ?? "Impossible de contacter le service de recommandation.",
            ]);
        }

        return $this->render('recommandation/index.html.twig', [
            'available' => true,
            'recommandations' => $data['recommandations'],
            'personnalise' => $data['personnalise'],
            'nombreAvisDeposes' => count($mesAvis),
        ]);
    }
}
