<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();

        $password = Hash::make('supriyo');

        $users = [
            [
                'name' => 'Supriyo Naskar',
                'email' => 'supriyo@saamparkschool.com',
                'username' => 'supriyo',
                'password' => $password,
                'user_type' => 'super_admin',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10001',
                'address' => 'Salt Lake Sector V, Kolkata, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Admin Supriyo',
                'email' => 'admin@admin.com',
                'username' => 'admin',
                'password' => $password,
                'user_type' => 'admin',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10002',
                'address' => 'New Town, Kolkata, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Ananya Chatterjee',
                'email' => 'teacher@teacher.com',
                'username' => 'teacher',
                'password' => $password,
                'user_type' => 'teacher',
                'photo' => asset('images/avatars/teacher_f.jpg'),
                'phone' => '+91 98300 10003',
                'address' => 'Ballygunge, Kolkata, West Bengal',
                'gender' => 'Female',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Subhashis Sen',
                'email' => 'parent@parent.com',
                'username' => 'parent',
                'password' => $password,
                'user_type' => 'parent',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10004',
                'address' => 'Lake Town, Kolkata, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Rohan Deshmukh',
                'email' => 'accountant@accountant.com',
                'username' => 'accountant',
                'password' => $password,
                'user_type' => 'accountant',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10005',
                'address' => 'Howrah, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            // Additional Realistic Teachers
            [
                'name' => 'Rajesh Verma',
                'email' => 'rajesh.verma@saamparkschool.com',
                'username' => 'rverma',
                'password' => $password,
                'user_type' => 'teacher',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10006',
                'address' => 'Behala, Kolkata, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Priya Nair',
                'email' => 'priya.nair@saamparkschool.com',
                'username' => 'pnair',
                'password' => $password,
                'user_type' => 'teacher',
                'photo' => asset('images/avatars/teacher_f.jpg'),
                'phone' => '+91 98300 10007',
                'address' => 'Gariahat, Kolkata, West Bengal',
                'gender' => 'Female',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            // Additional Realistic Parents
            [
                'name' => 'Meera Mukherjee',
                'email' => 'meera.mukherjee@saamparkschool.com',
                'username' => 'mmukherjee',
                'password' => $password,
                'user_type' => 'parent',
                'photo' => asset('images/avatars/teacher_f.jpg'),
                'phone' => '+91 98300 10008',
                'address' => 'Dum Dum, Kolkata, West Bengal',
                'gender' => 'Female',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
            [
                'name' => 'Arvind Patel',
                'email' => 'arvind.patel@saamparkschool.com',
                'username' => 'apatel',
                'password' => $password,
                'user_type' => 'parent',
                'photo' => asset('images/avatars/admin.jpg'),
                'phone' => '+91 98300 10009',
                'address' => 'Park Street, Kolkata, West Bengal',
                'gender' => 'Male',
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ],
        ];

        DB::table('users')->insert($users);
    }
}
