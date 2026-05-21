<?php

class Patient
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    //Get all Patients

    public function getAllPatients()
    {
        $sql = "SELECT * FROM patients ORDER BY id DESC";
        $result = mysqli_query($this->conn,$sql);
        $patients = [];

        while($row = mysqli_fetch_assoc($result))
            {
                $patients[] = $row;
            }

        return $patients;
    }

    //Get Patient by id

    public function getPatientById($id)
    {
        $sql = "SELECT * FROM patients WHERE id = $id";
        $result = mysqli_query($this->conn,$sql);
        return mysqli_fetch_assoc($result);
    }

    //Create Patient

    public function createPatient($data)
    {
        $name = $data['name'];
        $age = $data['age'];
        $gender = $data['gender'];
        $phone = $data['phone'];

        $sql = "INSERT INTO patients(name,age,gender,phone) VALUES('$name','$age','$gender','$phone')";
        return mysqli_query($this->conn,$sql);
    }

    //Update Patient

    public function updatePatient($id,$data)
    {
        $name = $data['name'];
        $age = $data['age'];
        $gender = $data['gender'];
        $phone = $data['phone'];

        $sql = "UPDATE patients 
                SET name = '$name',
                age = '$age',
                gender = '$gender',
                phone = '$phone'
                WHERE id = $id ";

        return mysqli_query($this->conn,$sql);
    }

    //Delete Patient

    public function deletePatient($id)
    {
        $sql = "DELETE FROM patients WHERE id = $id";

        return mysqli_query($this->conn,$sql);
    }
}

?>