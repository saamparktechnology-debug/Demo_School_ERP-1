<?php
namespace Database\Seeders;

use App\Models\Section;
use App\Models\StudentRecord;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentRecordsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('student_records')->delete();

        $parents = User::where('user_type', 'parent')->orderBy('id')->pluck('id')->all();
        $mainParentId = $parents[0] ?? null;

        $sections = Section::with('my_class')->where('name', 'A')->orderBy('my_class_id')->get();
        $class10Sec = $sections->last();

        $password = Hash::make('supriyo');

        // Primary demo student linked to main demo parent (Subhashis Sen)
        $demoStudentUser = User::create([
            'name' => 'Aarav Sen',
            'user_type' => 'student',
            'username' => 'student',
            'password' => $password,
            'email' => 'student@student.com',
            'phone' => '+91 98301 20001',
            'address' => 'Lake Town, Kolkata, West Bengal',
            'gender' => 'Male',
            'photo' => asset('images/avatars/student_m.jpg'),
            'dob' => '15/08/2010',
            'code' => strtoupper(Str::random(10)),
            'remember_token' => Str::random(10),
        ]);

        StudentRecord::create([
            'user_id' => $demoStudentUser->id,
            'my_class_id' => $class10Sec->my_class_id,
            'section_id' => $class10Sec->id,
            'my_parent_id' => $mainParentId,
            'adm_no' => 'SS/S/2026/1001',
            'year_admitted' => '2026',
            'session' => '2026-2027',
            'age' => 16,
        ]);

        // Realistic Indian demo students across classes
        $demoStudents = [
            ['name' => 'Diya Sen', 'gender' => 'Female', 'class_idx' => 7, 'parent_idx' => 0, 'dob' => '12/03/2012', 'age' => 14],
            ['name' => 'Rohan Kulkarni', 'gender' => 'Male', 'class_idx' => 9, 'parent_idx' => 1, 'dob' => '22/05/2010', 'age' => 16],
            ['name' => 'Ananya Das', 'gender' => 'Female', 'class_idx' => 9, 'parent_idx' => 2, 'dob' => '09/11/2010', 'age' => 16],
            ['name' => 'Kabir Malhotra', 'gender' => 'Male', 'class_idx' => 9, 'parent_idx' => 1, 'dob' => '04/02/2010', 'age' => 16],
            ['name' => 'Sneha Iyer', 'gender' => 'Female', 'class_idx' => 8, 'parent_idx' => 2, 'dob' => '19/07/2011', 'age' => 15],
            ['name' => 'Vivaan Gupta', 'gender' => 'Male', 'class_idx' => 8, 'parent_idx' => 1, 'dob' => '30/09/2011', 'age' => 15],
            ['name' => 'Ishita Roy', 'gender' => 'Female', 'class_idx' => 6, 'parent_idx' => 2, 'dob' => '14/01/2014', 'age' => 12],
            ['name' => 'Aditya Joshi', 'gender' => 'Male', 'class_idx' => 5, 'parent_idx' => 1, 'dob' => '25/06/2015', 'age' => 11],
            ['name' => 'Tanya Banerjee', 'gender' => 'Female', 'class_idx' => 4, 'parent_idx' => 2, 'dob' => '08/10/2018', 'age' => 8],
            ['name' => 'Arjun Nair', 'gender' => 'Male', 'class_idx' => 3, 'parent_idx' => 1, 'dob' => '17/04/2019', 'age' => 7],
            ['name' => 'Myra Kapoor', 'gender' => 'Female', 'class_idx' => 2, 'parent_idx' => 2, 'dob' => '03/12/2020', 'age' => 6],
            ['name' => 'Reyansh Bose', 'gender' => 'Male', 'class_idx' => 0, 'parent_idx' => 1, 'dob' => '21/09/2022', 'age' => 4],
        ];

        foreach ($demoStudents as $idx => $st) {
            $sec = $sections[$st['class_idx']] ?? $class10Sec;
            $num = 1002 + $idx;
            $admNo = 'SS/2026/'.$num;
            $slug = strtolower(str_replace(' ', '.', $st['name']));

            $u = User::create([
                'name' => $st['name'],
                'user_type' => 'student',
                'username' => $admNo,
                'password' => $password,
                'email' => $slug.'@saamparkschool.com',
                'phone' => '+91 98301 '.(20002 + $idx),
                'address' => 'Kolkata, West Bengal',
                'gender' => $st['gender'],
                'photo' => asset($st['gender'] === 'Female' ? 'images/avatars/student_f.jpg' : 'images/avatars/student_m.jpg'),
                'dob' => $st['dob'],
                'code' => strtoupper(Str::random(10)),
                'remember_token' => Str::random(10),
            ]);

            StudentRecord::create([
                'user_id' => $u->id,
                'my_class_id' => $sec->my_class_id,
                'section_id' => $sec->id,
                'my_parent_id' => $parents[$st['parent_idx']] ?? $mainParentId,
                'adm_no' => $admNo,
                'year_admitted' => '2026',
                'session' => '2026-2027',
                'age' => $st['age'],
            ]);
        }
    }
}
