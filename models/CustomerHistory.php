<?php
class CustomerHistory {
  private $conn;

  public function __construct($db){
    $this->conn = $db;
  }

  public function add($data){

    $customer_id = $data['customer_id'];
    $user_id     = $data['user_id'];
    $comment     = $data['comment'];
    $status      = $data['customer_status'];
    $follow_date = $data['follow_up_date'];

    $sql = "INSERT INTO customer_history
            (customer_id, user_id, comment, customer_status, follow_up_date)
            VALUES
            ('$customer_id', '$user_id', '$comment', '$status', '$follow_date')";

    return $this->conn->query($sql);
  }
}
