<?php

namespace App\Entity;

use App\Repository\AvisRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AvisRepository::class)]
class Avis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(length: 20)]
    private ?string $produitId = null;

    #[ORM\Column(length: 150)]
    private ?string $produitNom = null;

    #[ORM\Column(length: 100)]
    private ?string $categorie = null;

    #[ORM\Column]
    private ?int $note = null; // 1 à 5

    #[ORM\Column(type: Types::TEXT)]
    private ?string $commentaire = null;

    // Renseignés automatiquement à la soumission, via l'API Flask /sentiment
    #[ORM\Column(length: 10, nullable: true)]
    private ?string $sentiment = null; // 'positif' | 'neutre' | 'négatif' | null si le service était indisponible

    #[ORM\Column(nullable: true)]
    private ?float $sentimentConfiance = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;
        return $this;
    }

    public function getProduitId(): ?string
    {
        return $this->produitId;
    }

    public function setProduitId(string $produitId): static
    {
        $this->produitId = $produitId;
        return $this;
    }

    public function getProduitNom(): ?string
    {
        return $this->produitNom;
    }

    public function setProduitNom(string $produitNom): static
    {
        $this->produitNom = $produitNom;
        return $this;
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getNote(): ?int
    {
        return $this->note;
    }

    public function setNote(int $note): static
    {
        $this->note = $note;
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(string $commentaire): static
    {
        $this->commentaire = $commentaire;
        return $this;
    }

    public function getSentiment(): ?string
    {
        return $this->sentiment;
    }

    public function setSentiment(?string $sentiment): static
    {
        $this->sentiment = $sentiment;
        return $this;
    }

    public function getSentimentConfiance(): ?float
    {
        return $this->sentimentConfiance;
    }

    public function setSentimentConfiance(?float $sentimentConfiance): static
    {
        $this->sentimentConfiance = $sentimentConfiance;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}