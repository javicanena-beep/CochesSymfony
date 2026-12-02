<?php

namespace App\Entity;

use App\Repository\VentaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: VentaRepository::class)]
class Venta
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'El precio es obligatorio.')]
    #[Assert\Positive(message: 'El precio debe ser superior a cero.')]
    private ?float $precio = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'El comprador es obligatorio.')]
    private ?string $comprador = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La fecha de venta es obligatoria.')]
    private ?\DateTime $fechaVenta = null;

    #[ORM\ManyToOne(inversedBy: 'ventas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Coche $coche = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrecio(): ?float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): static
    {
        $this->precio = $precio;

        return $this;
    }

    public function getComprador(): ?string
    {
        return $this->comprador;
    }

    public function setComprador(string $comprador): static
    {
        $this->comprador = $comprador;

        return $this;
    }

    public function getFechaVenta(): ?\DateTime
    {
        return $this->fechaVenta;
    }

    public function setFechaVenta(\DateTime $fechaVenta): static
    {
        $this->fechaVenta = $fechaVenta;

        return $this;
    }

    public function getCoche(): ?Coche
    {
        return $this->coche;
    }

    public function setCoche(?Coche $coche): static
    {
        $this->coche = $coche;

        return $this;
    }

    #[Assert\Callback]
    public function validarFechaVenta(ExecutionContextInterface $context): void
    {
        if (
            $this->fechaVenta !== null
            && $this->coche?->getFechaCompra() !== null
            && $this->fechaVenta < $this->coche->getFechaCompra()
        ) {
            $context->buildViolation('La fecha de venta no puede ser anterior a la fecha de compra.')
                ->atPath('fechaVenta')
                ->addViolation();
        }
    }
}
