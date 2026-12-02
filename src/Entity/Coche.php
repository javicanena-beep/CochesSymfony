<?php

namespace App\Entity;

use App\Repository\CocheRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: CocheRepository::class)]
#[UniqueEntity(fields: ['matricula'], message: 'Ya existe un coche con esa matrícula.')]
class Coche
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    #[Assert\NotBlank(message: 'La matrícula es obligatoria.')]
    private ?string $matricula = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La fecha de ITV es obligatoria.')]
    private ?\DateTime $itv = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'La antigüedad es obligatoria.')]
    #[Assert\PositiveOrZero(message: 'La antigüedad no puede ser negativa.')]
    private ?int $anios = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La fecha de compra es obligatoria.')]
    private ?\DateTime $fechaCompra = null;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank(message: 'El color es obligatorio.')]
    private ?string $color = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imagen = null;

    #[ORM\Column]
    private ?bool $disponible = null;

    /**
     * @var Collection<int, Compra>
     */
    #[ORM\OneToMany(targetEntity: Compra::class, mappedBy: 'coche')]
    private Collection $compras;

    /**
     * @var Collection<int, Venta>
     */
    #[ORM\OneToMany(targetEntity: Venta::class, mappedBy: 'coche')]
    private Collection $ventas;

    public function __construct()
    {
        $this->compras = new ArrayCollection();
        $this->ventas = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricula(): ?string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): static
    {
        $this->matricula = $matricula;

        return $this;
    }

    public function getItv(): ?\DateTime
    {
        return $this->itv;
    }

    public function setItv(\DateTime $itv): static
    {
        $this->itv = $itv;

        return $this;
    }

    public function getAnios(): ?int
    {
        return $this->anios;
    }

    public function setAnios(int $anios): static
    {
        $this->anios = $anios;

        return $this;
    }

    public function getFechaCompra(): ?\DateTime
    {
        return $this->fechaCompra;
    }

    public function setFechaCompra(\DateTime $fechaCompra): static
    {
        $this->fechaCompra = $fechaCompra;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(?string $imagen): static
    {
        $this->imagen = $imagen;

        return $this;
    }

    public function isDisponible(): ?bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }

    /**
     * @return Collection<int, Compra>
     */
    public function getCompras(): Collection
    {
        return $this->compras;
    }

    public function addCompra(Compra $compra): static
    {
        if (!$this->compras->contains($compra)) {
            $this->compras->add($compra);
            $compra->setCoche($this);
        }

        return $this;
    }

    public function removeCompra(Compra $compra): static
    {
        if ($this->compras->removeElement($compra)) {
            // set the owning side to null (unless already changed)
            if ($compra->getCoche() === $this) {
                $compra->setCoche(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Venta>
     */
    public function getVentas(): Collection
    {
        return $this->ventas;
    }

    public function addVenta(Venta $venta): static
    {
        if (!$this->ventas->contains($venta)) {
            $this->ventas->add($venta);
            $venta->setCoche($this);
        }

        return $this;
    }

    public function removeVenta(Venta $venta): static
    {
        if ($this->ventas->removeElement($venta)) {
            // set the owning side to null (unless already changed)
            if ($venta->getCoche() === $this) {
                $venta->setCoche(null);
            }
        }

        return $this;
    }

    #[Assert\Callback]
    public function validarFechaCompra(ExecutionContextInterface $context): void
    {
        if ($this->fechaCompra === null) {
            return;
        }

        foreach ($this->ventas as $venta) {
            if ($venta->getFechaVenta() !== null && $venta->getFechaVenta() < $this->fechaCompra) {
                $context->buildViolation('La fecha de compra no puede ser posterior a una venta registrada.')
                    ->atPath('fechaCompra')
                    ->addViolation();
                break;
            }
        }
    }

    public function __toString(): string
{
    return $this->matricula ?? '';
}
}
