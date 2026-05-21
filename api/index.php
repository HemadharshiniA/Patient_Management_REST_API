<?php

require_once "config/database.php";
require_once "middlewares/JsonMiddleware.php";
require_once "models/Patient.php";
require_once "controllers/PatientController.php";

//middleware runs
Json_Mid::middle();  //static access

//db
$database = new Database();

$db = $database->connect();  //obj access

//model
$patientModel = new Patient($db);

//controller
$controller = new PatientController($patientModel);

//request method
$request=isset($_GET['request']) ? $_GET['request'] : '';

$request = trim($request,'/');
$url = explode('/',$request);   //url to array

//routing
$method = $_SERVER['REQUEST_METHOD'];

if($url[0] == "patients")
    {
    // GET /patients
    if($method == "GET" && count($url) == 1){

        $controller->index();
    }

    // GET /patients/1
    elseif($method == "GET" && count($url) == 2){

        $controller->show($url[1]);
    }

    // POST /patients
    elseif($method == "POST"){

        $controller->create();
    }

    // PUT /patients/1
    elseif($method == "PUT" && count($url) == 2){

        $controller->update($url[1]);
    }

    // DELETE /patients/1
    elseif($method == "DELETE" && count($url) == 2){

        $controller->delete($url[1]);
    }

    else {

        http_response_code(404);

        echo json_encode([
            "status" => false,
            "message" => "Route not found"
        ]);
    }
}

?>