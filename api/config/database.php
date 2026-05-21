<?php
 
class Database
{
    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "hospital_db_008";
    private $port = 3307;

    public $conn;

    public function connect()
    {
        $this->conn = mysqli_connect
        (
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            $this->port
        );

        if(!$this->conn)
            {
                die("DB Connection Failed");
                // die(mysqli_connect_error());
            } 
        return $this->conn;
       
    }
}
?>