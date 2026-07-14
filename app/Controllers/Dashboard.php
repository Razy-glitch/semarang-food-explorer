<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\ReviewModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('role') != 'admin') {
            return redirect()->to('/');
        }

        $placeModel = new PlaceModel();
        $reviewModel = new ReviewModel();
        $userModel = new UserModel();

        // Tempat pending terbaru (limit 3)
        $pendingPlaces = $placeModel
            ->select('places.*, categories.nama_kategori')
            ->join('categories', 'categories.id = places.category_id')
            ->where('places.status', 'pending')
            ->orderBy('places.created_at', 'DESC')
            ->findAll(3);

        // Ulasan terbaru (limit 3)
        $recentReviews = $reviewModel
            ->select('reviews.*, users.nama as user_nama, places.nama_tempat as place_nama')
            ->join('users', 'users.id = reviews.user_id')
            ->join('places', 'places.id = reviews.place_id')
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll(3);

        $data = [
            'total_place' => $placeModel->countAll(),
            'total_review' => $reviewModel->countAll(),
            'total_user' => $userModel->countAll(),
            'pending_place' => $placeModel->where('status', 'pending')->countAllResults(),
            'pending_list' => $pendingPlaces,
            'recent_reviews' => $recentReviews
        ];

        return view('dashboard', $data);
    }
}