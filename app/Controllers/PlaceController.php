<?php

namespace App\Controllers;

use App\Models\PlaceModel;
use App\Models\CategoryModel;

class PlaceController extends BaseController
{
    public function create()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        $categoryModel = new CategoryModel();

        $data['categories'] = $categoryModel->findAll();

        return view('create_place', $data);
    }

    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $placeModel = new PlaceModel();

        // Handle foto upload
        $fotoName = null;
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads', $fotoName);
        }

        $placeModel->save([
            'category_id' => $this->request->getPost('category_id'),
            'nama_tempat' => $this->request->getPost('nama_tempat'),
            'alamat'      => $this->request->getPost('alamat'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'foto'        => $fotoName,
            'latitude'    => $this->request->getPost('latitude'),
            'longitude'   => $this->request->getPost('longitude'),
            'status'      => 'pending'
        ]);

$token = env('FONNTE_TOKEN');

$data = [
    'target'  => env('ADMIN_WA'),
    'message' => "📢 ADMIN ALERT\n\n".
             "Ada pengajuan tempat kuliner baru.\n\n".
             "🍽 Nama Tempat\n".
             $this->request->getPost('nama_tempat')."\n\n".
             "📍 Lokasi\n".
             $this->request->getPost('alamat')."\n\n".
             "⏳ Status\n".
             "Pending Approval\n\n".
             "Silakan cek menu Pending Places."
];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => [
        "Authorization: $token"
    ],
]);

curl_exec($curl);
curl_close($curl);

        return redirect()->to('/')
    ->with('success', 'Place submitted successfully! Your place is waiting for admin approval.');
    }

        public function edit($id)
    {
        $placeModel = new PlaceModel();
        $categoryModel = new CategoryModel();

        $data['place'] = $placeModel->find($id);
        $data['categories'] = $categoryModel->findAll();

        return view('edit_place', $data);
        
    }

public function update($id)
{
    if (session()->get('role') != 'admin') {
        return redirect()->to('/');
    }

    $placeModel = new PlaceModel();
    $place = $placeModel->find($id);

    // Handle foto upload (opsional)
    $fotoName = $place['foto']; // Gunakan foto lama jika tidak ada upload baru
    $foto = $this->request->getFile('foto');
    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        $fotoName = $foto->getRandomName();
        $foto->move(FCPATH . 'uploads', $fotoName);
    }

    $placeModel->update($id, [
        'category_id' => $this->request->getPost('category_id'),
        'nama_tempat' => $this->request->getPost('nama_tempat'),
        'alamat'      => $this->request->getPost('alamat'),
        'deskripsi'   => $this->request->getPost('deskripsi'),
        'foto'        => $fotoName,
        'latitude'    => $this->request->getPost('latitude'),
        'longitude'   => $this->request->getPost('longitude'),
    ]);

    return redirect()->to('/place/detail/'.$id)
        ->with('success', 'Place updated successfully.');
}

    public function delete($id)
    {
        $placeModel = new PlaceModel();

        $placeModel->delete($id);

        return redirect()->to('/')->with('success', 'Data berhasil dihapus');
    }

public function approve($id)
{
    if (session()->get('role') != 'admin') {
        return redirect()->to('/');
    }

    $placeModel = new PlaceModel();
    $place = $placeModel->find($id);

    $placeModel->update($id, [
        'status' => 'approved'
    ]);

    // Kirim notifikasi WhatsApp saat approve
    $token = env('FONNTE_TOKEN');

    $data = [
        'target'  => env('ADMIN_WA'),
        'message' => "✅ PLACE APPROVED\n\n".
                 "Tempat kuliner telah disetujui.\n\n".
                 "🍽 Nama Tempat\n".
                 ($place['nama_tempat'] ?? '-')."\n\n".
                 "📍 Alamat\n".
                 ($place['alamat'] ?? '-')."\n\n".
                 "Status: Approved ✅"
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            "Authorization: $token"
        ],
    ]);

    curl_exec($curl);
    curl_close($curl);

    return redirect()->to('/pending-places')
        ->with('success', 'Place approved successfully.');
}

    public function pending()
    {
        $placeModel = new PlaceModel();

        $data['places'] = $placeModel
            ->select('places.*, categories.nama_kategori')
            ->join('categories', 'categories.id = places.category_id')
            ->where('places.status', 'pending')
            ->findAll();

        return view('pending_places', $data);
    }

public function detail($id)
{
    $placeModel = new PlaceModel();
    $reviewModel = new \App\Models\ReviewModel();

    $place = $placeModel
        ->select('places.*, categories.nama_kategori')
        ->join('categories', 'categories.id = places.category_id')
        ->where('places.id', $id)
        ->first();

    if (!$place) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

$reviews = $reviewModel
    ->select('reviews.*, users.nama')
    ->join('users', 'users.id = reviews.user_id')
    ->where('place_id', $id)
    ->findAll();

    return view('detail_place', [
        'place'   => $place,
        'reviews' => $reviews
    ]);
}

    public function review($id)
    {
    $reviewModel = new \App\Models\ReviewModel();
    $placeModel = new PlaceModel();
    $place = $placeModel->find($id);

    $reviewModel->save([
        'user_id' => session()->get('user_id'),
        'place_id' => $id,
        'rating' => $this->request->getPost('rating'),
        'komentar' => $this->request->getPost('komentar')
    ]);

    $token = env('FONNTE_TOKEN');

    $data = [
        'target' => env('ADMIN_WA'),
        'message' => "📝 NEW REVIEW\n\n".
                 "Ada review baru untuk tempat kuliner.\n\n".
                 "🍽 Nama Tempat\n".
                 ($place['nama_tempat'] ?? '-')."\n\n".
                 "📍 Alamat\n".
                 ($place['alamat'] ?? '-')."\n\n".
                 "⭐ Rating: ".$this->request->getPost('rating')."/5\n".
                 "💬 Komentar: ".$this->request->getPost('komentar')
    ];

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            "Authorization: $token"
        ],
    ]);

    curl_exec($curl);
    curl_close($curl);

    return redirect()->to('/place/detail/'.$id)
        ->with('success', 'Review submitted successfully.');
    }

    

    public function about()
    {
        return view('about');
    }
}