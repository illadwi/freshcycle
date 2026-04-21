<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usersData = [
        [
            'name'=>'Kasir',
            'email'=>'kasir@gmail.com',
            'role'=>'kasir',
            'password'=>bcrypt('12345')
        ],
            
        ];

        foreach($usersData as $key => $val){
            User::create($val);
        }
    
    }
}
