<?php
/**
 * Model class representing an animal.
 * Linked to an Owner via ownerId.
 */
class Animal {
    private $id;
    private $name;
    private $type;
    private $ownerId;

    public function __construct($id = null, $name = '', $type = '', $ownerId = null) {
        $this->id = $id;
        $this->name = $name;
        $this->type = $type;
        $this->ownerId = $ownerId;
    }

    // Getters and Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; }

    public function getType() { return $this->type; }
    public function setType($type) { $this->type = $type; }

    public function getOwnerId() { return $this->ownerId; }
    public function setOwnerId($ownerId) { $this->ownerId = $ownerId; }

    public function __toString() {
        return "Animal{id=$this->id, name='$this->name', type='$this->type', ownerId=$this->ownerId}";
    }
}
?>