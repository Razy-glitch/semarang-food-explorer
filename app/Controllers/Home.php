<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\ReviewModel;

class Home extends BaseController
{
    public function index()
    {
        $placeModel = new PlaceModel();
        $reviewModel = new ReviewModel();

        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $placeModel->like('nama_tempat', $keyword);
        }

$places = $placeModel
    ->select('places.*, categories.nama_kategori')
    ->join('categories', 'categories.id = places.category_id')
    ->where('status', 'approved')
    ->findAll();

        foreach ($places as $key => $place) {
            $places[$key]['reviews'] = $reviewModel
                ->where('place_id', $place['id'])
                ->findAll();
        }

        return view('home', [
            'places' => $places
        ]);
    }
}