namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Supplier
{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column(type: 'integer')]
private $id;

#[ORM\Column(type: 'string')]
private $businessName;

#[ORM\Column(type: 'string')]
private $contact;

#[ORM\Column(type: 'string')]
private $location;

public function getId(): ?int { return $this->id; }
public function getBusinessName(): ?string { return $this->businessName; }
public function setBusinessName(string $businessName): self { $this->businessName = $businessName; return $this; }
public function getContact(): ?string { return $this->contact; }
public function setContact(string $contact): self { $this->contact = $contact; return $this; }
public function getLocation(): ?string { return $this->location; }
public function setLocation(string $location): self { $this->location = $location; return $this; }
}
