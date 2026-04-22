<?php

namespace App\Entity;

use App\Repository\ConsultationRepository;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['consultation:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['consultation:detail']]
        ),
    ]
)]
#[ORM\Entity(repositoryClass: ConsultationRepository::class)]
class Consultation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['consultation:list', 'consultation:detail', 'rendezVous:detail'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['consultation:list', 'consultation:detail', 'rendezVous:detail'])]
    private ?\DateTime $date_heure = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['consultation:detail'])]
    private ?string $anamnese = null;

    #[ORM\Column(length: 255)]
    #[Groups(['consultation:list', 'consultation:detail', 'rendezVous:detail'])]
    private ?string $diagnostic = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['consultation:detail'])]
    private ?string $notes = null;

    #[ORM\OneToOne(inversedBy: 'consultation')]
    #[Groups(['consultation:detail'])]
    private ?RendezVous $rendez_vous = null;

    #[ORM\OneToOne(mappedBy: 'consultation')]
    #[Groups(['consultation:detail'])]
    private ?Ordonnance $ordonnance = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateHeure(): ?\DateTime
    {
        return $this->date_heure;
    }

    public function setDateHeure(\DateTime $date_heure): static
    {
        $this->date_heure = $date_heure;

        return $this;
    }

    public function getAnamnese(): ?string
    {
        return $this->anamnese;
    }

    public function setAnamnese(?string $anamnese): static
    {
        $this->anamnese = $anamnese;

        return $this;
    }

    public function getDiagnostic(): ?string
    {
        return $this->diagnostic;
    }

    public function setDiagnostic(string $diagnostic): static
    {
        $this->diagnostic = $diagnostic;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

    public function getRendezVous(): ?RendezVous
    {
        return $this->rendez_vous;
    }

    public function setRendezVous(?RendezVous $rendez_vous): static
    {
        $this->rendez_vous = $rendez_vous;

        return $this;
    }

    public function getOrdonnance(): ?Ordonnance
    {
        return $this->ordonnance;
    }

    public function setOrdonnance(?Ordonnance $ordonnance): static
    {
        $this->ordonnance = $ordonnance;

        return $this;
    }
}
