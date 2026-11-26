<?php

namespace App\Repository;

use App\Entity\Avis;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Avis>
 */
class AvisRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Avis::class);
    }

    /**
     * @return Avis[]
     */
    public function findAllOrderedByRecent(): array
    {
        return $this->createQueryBuilder('a')
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Répartition sentiment + note moyenne, groupée par catégorie.
     * @return array<string, array{positif:int, neutre:int, négatif:int, total:int, note_moyenne:float|null}>
     */
    public function statsParCategorie(): array
    {
        $avis = $this->findAllOrderedByRecent();
        $stats = [];

        foreach ($avis as $a) {
            $cat = $a->getCategorie();
            if (!isset($stats[$cat])) {
                $stats[$cat] = ['positif' => 0, 'neutre' => 0, 'négatif' => 0, 'total' => 0, 'somme_notes' => 0];
            }
            $stats[$cat]['total']++;
            $stats[$cat]['somme_notes'] += $a->getNote();
            if ($a->getSentiment()) {
                $stats[$cat][$a->getSentiment()]++;
            }
        }

        foreach ($stats as &$s) {
            $s['note_moyenne'] = $s['total'] > 0 ? round($s['somme_notes'] / $s['total'], 2) : null;
            unset($s['somme_notes']);
        }

        return $stats;
    }

    /**
     * @return Avis[]
     */
    public function findNegatifsPrioritaires(int $limit = 5): array
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.sentiment = :sentiment')
            ->setParameter('sentiment', 'négatif')
            ->orderBy('a.sentimentConfiance', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}