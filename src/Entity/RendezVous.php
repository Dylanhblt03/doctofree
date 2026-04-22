<?php

namespace App\Entity;

use App\Repository\RendezVousRepository;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Symfony\Component\Serializer\Attribute\Groups;

#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['rendezVous:list']]
        ),
        new Get(
            normalizationContext: ['groups' => ['rendezVous:detail']]
        ),
    ]
)]
#[ORM\Entity(repositoryClass: RendezVousRepository::class)]
class RendezVous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?\DateTime $date_heure = null;

    #[ORM\Column]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?int $duree_minutes = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?string $statut = null;

    #[ORM\Column(length: 255)]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?string $motif = null;

    #[ORM\ManyToOne(inversedBy: 'rendezVouses')]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?Patient $patient = null;

    #[ORM\ManyToOne(inversedBy: 'rendezVouses')]
    #[Groups(['rendezVous:list', 'rendezVous:detail'])]
    private ?Medecin $medecin = null;

    #[ORM\OneToOne(mappedBy: 'rendez_vous')]
    #[Groups(['rendezVous:detail'])]
    private ?Consultation $consultation = null;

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

    public function getDureeMinutes(): ?int
    {
        return $this->duree_minutes;
    }

    public function setDureeMinutes(int $duree_minutes): static
    {
        $this->duree_minutes = $duree_minutes;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(string $motif): static
    {
        $this->motif = $motif;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    public function getMedecin(): ?Medecin
    {
        return $this->medecin;
    }

    public function setMedecin(?Medecin $medecin): static
    {
        $this->medecin = $medecin;

        return $this;
    }

    public function getConsultation(): ?Consultation
    {
        return $this->consultation;
    }

    public function setConsultation(?Consultation $consultation): static
    {
        $this->consultation = $consultation;

        return $this;
    }
}
