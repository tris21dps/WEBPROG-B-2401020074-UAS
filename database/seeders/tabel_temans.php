<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\facades\DB;

class tabel_temans extends Seeder
{
    public function run(): void
    {
        DB::table('temans')->insert([
            'nama'=>'bli man',
            'alamat'=>'jl kenari',
            'kota'=>'denpasar',
            'telpon'=>'0823355677',
            'created_at'=>now(),
            'updated_at'=>now(),

        ]);
    }
}