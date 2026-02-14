<?php
class Customer {
  private $conn;

  public function __construct($db){
    $this->conn = $db;
  }

  public function add($data){
    $sql = "INSERT INTO customers 
    (name,address,phone,interested,location,status)
    VALUES(
      '{$data['name']}',
      '{$data['address']}',
      '{$data['phone']}',
      '{$data['interested']}',
      '{$data['location']}',
      '{$data['status']}'
    )";
    return $this->conn->query($sql);
  }

  public function getAll(){
    return $this->conn->query("SELECT * FROM customers");
  }
}
