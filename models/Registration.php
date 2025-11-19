<?php
/**
 * Model class representing a registration (check-in) transaction.
 * Generates no_form automatically.
 */
class Registration {
    private $noForm;
    private $animalId;
    private $packageCode;
    private $checkInDate;
    private $duration;
    private $roomNo;

    public function __construct($noForm = '', $animalId = null, $packageCode = '', $checkInDate = '', $duration = 0, $roomNo = '') {
        $this->noForm = $noForm;
        $this->animalId = $animalId;
        $this->packageCode = $packageCode;
        $this->checkInDate = $checkInDate;
        $this->duration = $duration;
        $this->roomNo = $roomNo;
    }

    // Getters and Setters
    public function getNoForm() { return $this->noForm; }
    public function setNoForm($noForm) { $this->noForm = $noForm; }

    public function getAnimalId() { return $this->animalId; }
    public function setAnimalId($animalId) { $this->animalId = $animalId; }

    public function getPackageCode() { return $this->packageCode; }
    public function setPackageCode($packageCode) { $this->packageCode = $packageCode; }

    public function getCheckInDate() { return $this->checkInDate; }
    public function setCheckInDate($checkInDate) { $this->checkInDate = $checkInDate; }

    public function getDuration() { return $this->duration; }
    public function setDuration($duration) { $this->duration = $duration; }

    public function getRoomNo() { return $this->roomNo; }
    public function setRoomNo($roomNo) { $this->roomNo = $roomNo; }

    public function __toString() {
        return "Registration{noForm='$this->noForm', animalId=$this->animalId, packageCode='$this->packageCode', checkInDate='$this->checkInDate', duration=$this->duration, roomNo='$this->roomNo'}";
    }
}
?>