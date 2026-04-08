<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\UserModel;
use App\Models\ScheduleModel;
use App\Models\SubcategoryOverseerModel;

class Category extends BaseController
{
    protected $categoryModel;
    protected $userModel;
    protected $scheduleModel;
    protected $schedulModel;
    protected $subcategoryOverseerModel;

    public function __construct() 
    {
        $this->categoryModel = new CategoryModel();
        $this->userModel = new UserModel();
        $this->scheduleModel = new ScheduleModel();
        $this->schedulModel = new ScheduleModel();
        $this->subcategoryOverseerModel = new SubcategoryOverseerModel();
    }

    public function index()
    {
    $data['title'] = "Daftar Kelas";
    $data['subtitle'] = "Kelas";

        $id = session('user_id');

        if(session('user_role') == 'admin') {
            $data['category'] = $this->categoryModel
                ->select('categories.*, count(u.id) as total')
                ->join('users u','categories.id = u.category_id','left')
                ->where('categories.id !=', '1')
                ->where('categories.overseer !=', '1')
                ->orderBy('categories.name', 'asc')
                ->groupBy('categories.id')
                ->findAll();
        } else {
            $data['category'] = $this->subcategoryOverseerModel
                ->select('categories.*,count(u.id) as total')
                ->join('categories','subcategory_overseer.category_id = categories.id')
                ->join('users u','categories.id = u.category_id','left')
                ->orderBy('categories.name', 'asc')
                ->groupBy('categories.id')
                ->where('subcategory_overseer.user_id',$id)
                ->findAll();
        }

        return view('pages/category/list',$data);
    }

    public function detail($id)
    {
        $category = $this->categoryModel
            ->find($id);

        if (!$category || $id == "1") {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $user = $this->userModel
            ->select("users.*, COALESCE(attendances.status, 'Tidak Hadir') as status")
            ->where('category_id',$id)
            ->join('attendances', 'users.id = attendances.user_id AND DATE(attendances.created_at) = CURDATE()', 'Left')
            ->orderBy('name','asc')
            ->findAll();

        $jadwal = $this->scheduleModel
            ->where('category_id',$id)
            ->findAll();

        $dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
    
        usort($jadwal, function ($a, $b) use ($dayOrder) {
            return array_search($a['day'], $dayOrder) - array_search($b['day'], $dayOrder);
        });

        $data['title'] =  'Detail Kelas - '.$category['name'];
        $data['subtitle'] = "Kelas";
        $data['category'] = $category;
        $data['user'] = $user;
        $data['jadwal'] = $jadwal;
        $data['jadwal1'] = $jadwal;

        return view('pages/category/show',$data);
    }

    public function add()
    {
    $data['title'] = "Tambah Kelas";
    $data['subtitle'] = "Kelas";

        $data['pengawas'] = $this->userModel
            ->select('users.name as name, users.id as id')
            ->join('categories', 'categories.id = users.category_id', 'left')
            ->where('categories.overseer', '1')
            ->orderBy('users.name','ASC')
            ->findAll();

        return view('pages/category/add',$data);
    }

    public function edit($id)
    {
        $data['category'] = $this->categoryModel
            ->find($id);
        
        if (!$data['category']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

    $data['title'] = 'Ubah Kelas';
    $data['subtitle'] = 'Kelas';

        $data['pengawas'] = $this->userModel
            ->select('users.name as name, users.id as id')
            ->join('categories', 'categories.id = users.category_id', 'left')
            ->where('categories.overseer', '1')
            ->orderBy('users.name','ASC')
            ->findAll();

        return view('pages/category/edit',$data);
    }

    public function addpost()
    {
        $validation_rules = [
            'name' => [
                'rules' => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required' => 'Nama harus diisi.',
                    'min_length' => 'Nama harus memiliki minimal 3 karakter.',
                    'max_length' => 'Nama tidak boleh lebih dari 50 karakter.',
                ]
            ],
            'description' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Deskripsi harus diisi.',
                    'min_length' => 'Deskripsi harus memiliki minimal 3 karakter.',
                    'max_length' => 'Deskripsi tidak boleh lebih dari 255 karakter.',
                ]
            ]    
        ];

        if (!$this->validate($validation_rules)) {
            session()->setFlashdata('errname',$this->validator->getError('name'));
            session()->setFlashdata('errdesc',$this->validator->getError('description'));
            if ($this->validator->listErrors()) {
                session()->setFlashdata('error','Gagal Menyimpan Data!');
            }
            return redirect()->back()->withInput();
        }

        $id = uniqid();

        $data = [
            'id' => $id,
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),            
        ];

        if($this->categoryModel->insert($data)) {
            return redirect()->to('category/detail/'.$id)->with('success', 'Kelas berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Gagal Menyimpan Data!');
        }
        
    }

    public function editpost($id)
    {
        $category = $this->categoryModel
            ->find($id);

         if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $validation_rules = [
            'name' => [
                'rules' => 'required|min_length[3]|max_length[50]',
                'errors' => [
                    'required' => 'Nama harus diisi.',
                    'min_length' => 'Nama harus memiliki minimal 3 karakter.',
                    'max_length' => 'Nama tidak boleh lebih dari 50 karakter.',
                ]
            ],
            'description' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Deskripsi harus diisi.',
                    'min_length' => 'Deskripsi harus memiliki minimal 3 karakter.',
                    'max_length' => 'Deskripsi tidak boleh lebih dari 255 karakter.',
                ]
            ]    
        ];

        if (!$this->validate($validation_rules)) {
            session()->setFlashdata('errname',$this->validator->getError('name'));
            session()->setFlashdata('errdesc',$this->validator->getError('description'));
            if ($this->validator->listErrors()) {
                session()->setFlashdata('error','Gagal Menyimpan Data!');
            }
            return redirect()->back()->withInput();
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),            
        ];

        if($this->categoryModel->update($id, $data)) {
            return redirect()->to('category/detail/'.$id)->with('success', 'Kelas berhasil diubah.');
        } else {
            return redirect()->back()->with('error', 'Gagal Menyimpan Data!');
        }

    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        
        if($this->categoryModel->where('id',$id)->delete()) {
            return redirect()->to('category')->with('success', 'Kelas berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Gagal Menghapus Kelas!');
        }
    }

}
