<?php 
    // Suppress warnings to prevent JSON corruption
    error_reporting(E_ERROR);
    
    class database{
        private $servername='localhost';
        private $username='root';
        private $password='';
        private $dbname='staff_attendence';
        private $result=array();
        public $mysqli='';
        public $error='';
        
        // ការភ្ជាប់ទៅកាន់ Database
        public function __construct(){
            $this->mysqli = @new mysqli($this->servername,$this->username,$this->password,$this->dbname);
            
            // Check connection without displaying warnings
            if ($this->mysqli->connect_error) {
                $this->error = 'Database connection failed: ' . $this->mysqli->connect_error;
                // Attempt connection without database to create it if needed
                $temp_mysqli = @new mysqli($this->servername,$this->username,$this->password);
                if ($temp_mysqli && !$temp_mysqli->connect_error) {
                    $temp_mysqli->query("CREATE DATABASE IF NOT EXISTS `{$this->dbname}`");
                    $temp_mysqli->close();
                    // Try reconnecting
                    $this->mysqli = @new mysqli($this->servername,$this->username,$this->password,$this->dbname);
                    if ($this->mysqli->connect_error) {
                        $this->error = 'Database creation/connection failed. Please ensure MySQL is running and credentials are correct.';
                    } else {
                        $this->error = '';
                    }
                } else {
                    $this->error = 'Cannot connect to MySQL server. Please check your database credentials.';
                }
            }
        }
        
        // ការផ្ដាច់ Connect Database
        public function __destruct(){
            if ($this->mysqli && is_object($this->mysqli)) {
                @$this->mysqli->close();
            }
        }
    }
    
    // Helper function to create and check database connection
    function getDatabase() {
        $db = new Database();
        if ($db->error) {
            exit(json_encode(['error' => $db->error]));
        }
        return $db;
    }