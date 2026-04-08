<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\SubcategoryOverseerModel;

class Guardian extends BaseController
{
    protected $categoryModel;
    protected $userModel;
    protected $subcategoryOverseerModel;

    public function __construct() 
    {
        $this->categoryModel = new CategoryModel();
        $this->userModel = new UserModel();
        $this->subcategoryOverseerModel = new SubcategoryOverseerModel();
    }

    public function index()
    {
        $data['title'] = "Daftar Wali Kelas";
        $data['subtitle'] = "Wali Kelas";

        $data['guardians'] = $this->subcategoryOverseerModel
            ->select('subcategory_overseer.*, categories.name as category_name, users.name as user_name')
            ->join('categories', 'categories.id = subcategory_overseer.category_id')
            ->join('users', 'users.id = subcategory_overseer.user_id')
            ->findAll();

        $data['categories'] = $this->categoryModel->where('id !=', '1')->orderBy('name', 'ASC')->findAll();
        
        return view('pages/guardian/list', $data);
    }

    public function addpost()
    {
        if (session('user_role') != 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $name = $this->request->getPost('name');
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $category_id = $this->request->getPost('category_id');

        if (!$name || !$username || !$password || !$category_id) {
            return redirect()->back()->with('error', 'Semua data harus diisi.')->withInput();
        }

        // Check if username already exists
        $userExists = $this->userModel->where('username', $username)->first();
        if ($userExists) {
            return redirect()->back()->with('error', 'Username sudah digunakan.')->withInput();
        }

        // Find any category with overseer=1 to assign the role of Pengawas/Wali Kelas
        $overseerCategory = $this->categoryModel->where('overseer', '1')->first();
        $primaryCatId = $overseerCategory ? $overseerCategory['id'] : '1';

        helper('uuidv4');
        $newUserId = uuidv4();

        $userData = [
            'id' => $newUserId,
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'category_id' => $primaryCatId,
            'can_login' => '1',
            'active' => '1',
        ];

        if ($this->userModel->insert($userData)) {
            $linkData = [
                'category_id' => $category_id,
                'user_id' => $newUserId
            ];
            $this->subcategoryOverseerModel->insert($linkData);
            
            return redirect()->back()->with('success', 'Wali Kelas berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan Wali Kelas.')->withInput();
        }
    }

    public function delete()
    {
        if (session('user_role') != 'admin') {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $id = $this->request->getPost('id');
        if ($this->subcategoryOverseerModel->delete($id)) {
            return redirect()->back()->with('success', 'Wali Kelas berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus Wali Kelas.');
        }
    }
}
