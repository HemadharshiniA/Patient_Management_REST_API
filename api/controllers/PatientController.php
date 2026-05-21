<?php

require_once "../api/helpers/Response.php";

class PatientController
{
    private $patient;

    public function __construct($patient)
    {
        $this->patient = $patient;
    }

    //Get all
    public function index()
    {
        $data = $this->patient->getAllPatients();

        Response::send(true,"Patient Records fetched successfully...!!",$data,200);
    }

    //Get Single Record
    public function show($id)
    {
        $data = $this->patient->getPatientById($id);

        if($data)
            {
                Response::send(true,"Patient found..!!",$data,200);
            }
            else{
                Response::send(false,"Patient not found..!!",[],404);
            }
    }

    //Create
    public function create()
    {
        $data = json_decode(file_get_contents("php://input"),true);  //converts JSON into PHP array

        if(empty($data['name']))
            {
                Response::send(false,"Name is required",[],400);
                return;
            }

            $result = $this->patient->createPatient($data);

            if($result)
                {
                    Response::send(true,"Patient Added..!!",[],201);

                }
            else{
                Response::send(false,"Failed to add patient",[],400);

            }
    }

    //Update
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"),true);
        
        $result = $this->patient->updatePatient($id,$data);

        if($result)
            {
                Response::send(true,"Patient record updated",[],200);
            }
        else{
            Response::send(false,"Failed to update patient",[],400);
        }
    }

    //Delete
    public function delete($id)
    {
        $result = $this->patient->deletePatient($id);

        if($result)
            {
              Response::send(true,"Patient record deleted",[],200);   
            }
        else{
             Response::send(false,"Failed to delete patient",[],400);
        }
    }
}

?>