<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Category};
use Illuminate\Support\Str;


class InitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        User::updateOrCreate(['email'=>'admin@dinas.go.id'],[
        'name'=>'Admin Dinas','password'=>Hash::make('Admin#123'),'role'=>'admin'
        ]);
        User::updateOrCreate(['email'=>'kepala@dinas.go.id'],[
        'name'=>'Kepala Dinas','password'=>Hash::make('Kepala#123'),'role'=>'kepala_dinas'
        ]);
        User::updateOrCreate(['email'=>'pengadu@contoh.id'],[
        'name'=>'Pengadu Contoh','password'=>Hash::make('Pengadu#123'),'role'=>'pengadu'
        ]);

        foreach (['Jaringan','Email','Aplikasi','Hardware','Lainnya'] as $c){
            Category::firstOrCreate(['slug' => Str::slug($c)], ['name' => $c]);
        }
    }
}
