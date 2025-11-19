<?php
/**
 * Model class representing an owner of a pet.
 * Encapsulates owner data with private attributes and public getters/setters.
 */
class Owner {
    private $id;
    private $name;
    private $phone;

    public function __construct($id = null, $name = '', $phone = '') {
        $this->id = $id;
        $this->name = $name;
        $this->phone = $phone;
    }

    // Getters and Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; }

    public function getPhone() { return $this->phone; }
    public function setPhone($phone) { $this->phone = $phone; }

    public function __toString() {
        return "Owner{id=$this->id, name='$this->name', phone='$this->phone'}";
    }
}
?>