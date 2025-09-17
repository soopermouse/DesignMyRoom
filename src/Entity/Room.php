namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Room
{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: 'integer')]
private $id;

#[ORM\ManyToOne(targetEntity: User::class)]
#[ORM\JoinColumn(nullable: false)]
private $user;

#[ORM\Column(type: 'string')]
private $photoUrl;

#[ORM\Column(type: 'json')]
private $dimensions;

public function getId(): ?int { return $this->id; }
public function getUser(): ?User { return $this->user; }
public function setUser(?User $user): self { $this->user = $user; return $this; }
public function getPhotoUrl(): ?string { return $this->photoUrl; }
public function setPhotoUrl(string $photoUrl): self { $this->photoUrl = $photoUrl; return $this; }
public function getDimensions(): ?array { return $this->dimensions; }
public function setDimensions(array $dimensions): self { $this->dimensions = $dimensions; return $this; }
}
