<?php
/**
 * Model class representing a return (check-out) transaction.
 */
class ReturnTransaction {
    private $noKov;
    private $registrationNoForm;
    private $discount;
    private $dp;
    private $total;
    private $returnDate;

    public function __construct($noKov = '', $registrationNoForm = '', $discount = 0.0, $dp = 0.0, $total = 0.0, $returnDate = '') {
        $this->noKov = $noKov;
        $this->registrationNoForm = $registrationNoForm;
        $this->discount = $discount;
        $this->dp = $dp;
        $this->total = $total;
        $this->returnDate = $returnDate;
    }

    // Getters and Setters
    public function getNoKov() { return $this->noKov; }
    public function setNoKov($noKov) { $this->noKov = $noKov; }

    public function getRegistrationNoForm() { return $this->registrationNoForm; }
    public function setRegistrationNoForm($registrationNoForm) { $this->registrationNoForm = $registrationNoForm; }

    public function getDiscount() { return $this->discount; }
    public function setDiscount($discount) { $this->discount = $discount; }

    public function getDp() { return $this->dp; }
    public function setDp($dp) { $this->dp = $dp; }

    public function getTotal() { return $this->total; }
    public function setTotal($total) { $this->total = $total; }

    public function getReturnDate() { return $this->returnDate; }
    public function setReturnDate($returnDate) { $this->returnDate = $returnDate; }

    public function __toString() {
        return "ReturnTransaction{noKov='$this->noKov', registrationNoForm='$this->registrationNoForm', discount=$this->discount, dp=$this->dp, total=$this->total, returnDate='$this->returnDate'}";
    }
}
?>