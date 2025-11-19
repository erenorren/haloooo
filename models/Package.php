<?php
/**
 * Model class representing a service package.
 * Includes code, name, and price.
 */
class Package {
    private $code;
    private $name;
    private $price;

    public function __construct($code = '', $name = '', $price = 0.0) {
        $this->code = $code;
        $this->name = $name;
        $this->price = $price;
    }

    // Getters and Setters
    public function getCode() { return $this->code; }
    public function setCode($code) { $this->code = $code; }

    public function getName() { return $this->name; }
    public function setName($name) { $this->name = $name; }

    public function getPrice() { return $this->price; }
    public function setPrice($price) { $this->price = $price; }

    public function __toString() {
        return "Package{code='$this->code', name='$this->name', price=$this->price}";
    }
}
?>