<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // 1. Tambah Category if not exists
        $categories = [
            [
                'id'          => '2',
                'name'        => 'Guru Pengawas',
                'description' => 'User dengan akses pengawas kelas.',
                'overseer'    => 1,
            ],
            [
                'id'          => '3',
                'name'        => 'Siswa X RPL 1',
                'description' => 'User dengan akses siswa regular.',
                'overseer'    => 0,
            ],
        ];

        foreach ($categories as $cat) {
            $check = $this->db->table('categories')->where('id', $cat['id'])->get()->getRow();
            if (!$check) {
                $this->db->table('categories')->insert($cat);
            }
        }

        // 2. Tambah Users
        $users = [
            [
                'id'          => '36df5610-d7a6-4c4f-9e7b-c99999999991',
                'name'        => 'Bapak Pengawas Demo',
                'username'    => 'pengawas',
                'password'    => password_hash('12345678', PASSWORD_DEFAULT),
                'category_id' => '2',
                'can_login'   => 1,
                'active'      => 1,
            ],
            [
                'id'          => '36df5610-d7a6-4c4f-9e7b-c99999999992',
                'name'        => 'Ananda Siswa Demo',
                'username'    => 'siswa',
                'password'    => password_hash('12345678', PASSWORD_DEFAULT),
                'category_id' => '3',
                'can_login'   => 1,
                'active'      => 1,
            ],
        ];

        foreach ($users as $user) {
            $check = $this->db->table('users')->where('username', $user['username'])->get()->getRow();
            if (!$check) {
                $this->db->table('users')->insert($user);
            }
        }

        // 3. Tambah dummy Attendance for 'siswa'
        $siswa_id = '36df5610-d7a6-4c4f-9e7b-c99999999992';
        $attendances = [
            ['user_id' => $siswa_id, 'status' => 'Hadir', 'checkin' => date('Y-m-d 07:01:00')],
            ['user_id' => $siswa_id, 'status' => 'Hadir', 'checkin' => date('Y-m-d 07:05:00', strtotime('-1 day'))],
            ['user_id' => $siswa_id, 'status' => 'Ijin', 'description' => 'Sakit', 'checkin' => date('Y-m-d 08:30:00', strtotime('-2 days'))],
        ];

        foreach ($attendances as $att) {
            $this->db->table('attendances')->insert($att);
        }
    }
}
