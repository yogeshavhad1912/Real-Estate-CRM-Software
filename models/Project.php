<?php
require_once "config/config.php";

class Project {

    private $conn;

    public function __construct() {
        $this->conn = $GLOBALS['conn'];
    }

    public function insertProject($data, $file) {

        $project_name = $data['project_name'];
        $location = $data['location'];
        $price = $data['price'];
        $status = $data['status'];

        $config = "";
        if(isset($data['config'])){
            $config = implode(",", $data['config']);
        }

        $doc_name = $file['document']['name'];
        $tmp_name = $file['document']['tmp_name'];

        if($doc_name != ""){
            move_uploaded_file($tmp_name, "uploads/".$doc_name);
        }

        $sql = "INSERT INTO projects(project_name,location,configuration,price,document,status)
                VALUES('$project_name','$location','$config','$price','$doc_name','$status')";

        return $this->conn->query($sql);
    }

    public function getAllProjects() {
        return $this->conn->query("SELECT * FROM projects");
    }
}
