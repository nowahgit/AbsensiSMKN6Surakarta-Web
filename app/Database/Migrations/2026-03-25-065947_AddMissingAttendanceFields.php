<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMissingAttendanceFields extends Migration
{
    public function up()
    {
        $this->forge->addColumn('attendances', [
            'terlambat' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
                'null'       => true,
                'default'    => 0,
                'after'      => 'checkout'
            ],
            'pulcep' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'unsigned'   => true,
                'null'       => true,
                'default'    => 0,
                'after'      => 'terlambat'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('attendances', ['terlambat', 'pulcep']);
    }
}
