namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Design
{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: 'integer')]
private $id;

#[ORM\ManyToOne(targetEntity: Room::class)]
#[ORM\JoinColumn(nullable: false)]
private $room;

#[ORM\Column(type: 'string')]
private $renderingUrl;

#[ORM\Column(type: 'json')]
private $furnitureList;

#[ORM\Column(type: 'string')]
private $colorScheme;

#[ORM\Column(type: 'float')]
private $estimatedCost;

public function getId(): ?int { return $this->id; }
public function getRoom(): ?Room { return $this->room; }
public function setRoom(?Room $room): self { $this->room = $room; return $this; }
public function getRenderingUrl(): ?string { return $this->renderingUrl; }
public function setRenderingUrl(string $renderingUrl): self { $this->renderingUrl = $renderingUrl; return $this; }
public function getFurnitureList(): ?array { return $this->furnitureList; }
public function setFurnitureList(array $furnitureList): self { $this->furnitureList = $furnitureList; return $this; }
public function getColorScheme(): ?string { return $this->colorScheme; }
public function setColorScheme(string $colorScheme): self { $this->colorScheme = $colorScheme; return $this; }
public function getEstimatedCost(): ?float { return $this->estimatedCost; }
public function setEstimatedCost(float $estimatedCost): self { $this->estimatedCost = $estimatedCost; return $this; }
}
