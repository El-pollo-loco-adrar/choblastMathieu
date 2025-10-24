<?php

namespace App\Controller\Api;

use App\Controller\AbstractController;
use App\Service\SecurityService;

class ApiController extends AbstractController
{
    private readonly SecurityService $securityService;
    public function index() {
        //Tableau de data
        $data = ['data'=>"test", "author"=>"wil"];

        //Entête HTTP
        header("Content-Type: text/json; charset=utf8");
        header("Access-Control-Allow-Origin: localhost");
        $this->jsonResponse($data);
    }

    public function post() {
        $json = file_get_contents('php://input');
        $data= json_decode($json, true);
        

        $this->jsonResponse($data);
    }

    public function put(){
        $json = file_get_contents('php://input');
        $data= json_decode($json, true);

        $this->jsonResponse(['Retour'=>["email"]?? 'autre']);
    }
}