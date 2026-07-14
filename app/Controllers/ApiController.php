<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use CodeIgniter\RESTful\ResourceController;

class ApiController extends ResourceController
{
    public function places()
    {
        $placeModel = new PlaceModel();

        $places = $placeModel->findAll();

        return $this->respond($places);
    }
}