<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LoginLogModel;
use App\Models\CulinaryLocationModel;
use App\Models\CategoryModel;

class AdminController extends BaseController
{
    public function users()
    {
        $userModel = new UserModel();
        $data = [
            'title' => 'Kelola Pengguna | GrandKuliner',
            'users' => $userModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/users', $data);
    }

    // --- Culinary Locations Management ---

    public function locations()
    {
        $locationModel = new CulinaryLocationModel();
        $data = [
            'title'     => 'Manage Assets | GrandKuliner',
            'locations' => $locationModel->select('culinary_locations.*, categories.name as category_name')
                                         ->join('categories', 'categories.id = culinary_locations.category_id')
                                         ->orderBy('created_at', 'DESC')
                                         ->findAll(),
        ];
        return view('admin/locations/index', $data);
    }

    public function addLocation()
    {
        $categoryModel = new CategoryModel();
        $data = [
            'title'      => 'Register New Asset | GrandKuliner',
            'categories' => $categoryModel->findAll(),
        ];
        return view('admin/locations/form', $data);
    }

    public function editLocation($id)
    {
        $locationModel = new CulinaryLocationModel();
        $categoryModel = new CategoryModel();
        
        $location = $locationModel->find($id);
        if (!$location) return redirect()->to('/admin/locations')->with('error', 'Asset not found.');

        $data = [
            'title'      => 'Refine Asset Details | GrandKuliner',
            'location'   => $location,
            'categories' => $categoryModel->findAll(),
        ];
        return view('admin/locations/form', $data);
    }

    public function saveLocation()
    {
        $locationModel = new CulinaryLocationModel();
        $id = $this->request->getPost('id');

        $data = [
            'category_id'   => $this->request->getPost('category_id'),
            'name'          => $this->request->getPost('name'),
            'description'   => $this->request->getPost('description'),
            'address'       => $this->request->getPost('address'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'status'        => $this->request->getPost('status') ?: 'approved',
        ];

        // Handle Photo
        $file = $this->request->getFile('photo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/locations', $newName);
            $data['photo'] = $newName;
        }

        if ($id) {
            $locationModel->update($id, $data);
            $message = 'Data tempat makanan berhasil diperbarui.';
        } else {
            $locationModel->insert($data);
            $message = 'Data tempat makanan berhasil ditambahkan.';
        }

        return redirect()->to('/admin/locations')->with('success', $message);
    }

    public function deleteLocation($id)
    {
        $locationModel = new CulinaryLocationModel();
        $locationModel->delete($id);
        return redirect()->to('/admin/locations')->with('success', 'Data tempat makanan berhasil dihapus.');
    }

    public function loginLogs()
    {
        $loginLogModel = new LoginLogModel();
        
        $data = [
            'title' => 'Riwayat Login | RasaLokal',
            'logs'  => $loginLogModel->select('login_logs.*, users.username, users.role')
                                     ->join('users', 'users.id = login_logs.user_id')
                                     ->orderBy('login_at', 'DESC')
                                     ->findAll(),
        ];

        return view('admin/login_logs', $data);
    }

    public function deleteUser($id)
    {
        $userModel = new UserModel();
        
        // Jangan hapus diri sendiri
        if ($id == session()->get('id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $userModel->delete($id);
        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function promoteUser($id)
    {
        $userModel = new UserModel();
        $userModel->update($id, ['role' => 'admin']);
        return redirect()->back()->with('success', 'User berhasil dipromosikan menjadi Admin.');
    }

    public function deleteReview($id)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $reviewModel->delete($id);
        return redirect()->back()->with('success', 'Komentar berhasil dihapus oleh Admin.');
    }
}
