<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\Foreach_;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        $superadmins=[[
            'name'     => 'superadmin',
            'email'    => 'superadmin@gmail.com',
            'password' => Hash::make('password123'), // Ganti password yang aman
        ],[
            'name'     => 'supanigga',
            'email'    => 'supanigga@gmail.com',
            'password' => Hash::make('password123'), // Ganti password yang aman
        ]
        ];

        Foreach ($superadmins as $SuperAdmin) 
        {
            SuperAdmin::updateOrCreate(
                [
                    'email' => $SuperAdmin['email']

                ],[
                    'name' => $SuperAdmin['name'],
                    'password' => $SuperAdmin['password'],
                    'role' => $SuperAdmin['role'],
                ]
                );
        }
            
        


    }
}