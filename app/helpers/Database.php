<?php
namespace App\Helpers;

class Database {
    private $host;
    private $user;
    private $pass;
    private $db_name;
    private $conn;
    private $port;

    public function __construct() {
        // Use values from your working config.php
        $this->host    = "localhost";
        $this->user    = "root";
        $this->pass    = "";
        $this->db_name = "food_delivery";
        $this->port    = 3306; // Specify your MySQL port here
        $this->conn    = null;
    }

    // Create and return database connection
    public function connect() {
        if ($this->conn === null) {
            $this->conn = new \mysqli(
                $this->host, 
                $this->user, 
                $this->pass, 
                $this->db_name,
                $this->port
            );

            // Check connection
            if ($this->conn->connect_error) {
                die("Connection failed: " . $this->conn->connect_error);
            }

            // Set charset
            $this->conn->set_charset("utf8");
        }

        return $this->conn;
    }
}
