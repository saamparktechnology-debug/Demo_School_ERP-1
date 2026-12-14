<?php
namespace Database\Seeders;

use App\Models\MyClass;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subjects')->delete();

        $teachers = User::where('user_type', 'teacher')->pluck('id')->all();
        $classes = MyClass::orderBy('id')->get();

        $subjectTemplates = [
            ['name' => 'English', 'slug' => 'ENG'],
            ['name' => 'Mathematics', 'slug' => 'MATH'],
            ['name' => 'Science', 'slug' => 'SCI'],
            ['name' => 'Social Studies', 'slug' => 'SST'],
            ['name' => 'Hindi / Bengali', 'slug' => 'LANG'],
            ['name' => 'Computer Science', 'slug' => 'CS'],
        ];

        $data = [];
        foreach ($classes as $cIndex => $mc) {
            foreach ($subjectTemplates as $sIndex => $tpl) {
                $teacherId = $teachers[($cIndex + $sIndex) % count($teachers)];
                $data[] = [
                    'name' => $tpl['name'],
                    'slug' => $tpl['slug'],
                    'my_class_id' => $mc->id,
                    'teacher_id' => $teacherId,
                ];
            }
        }

        DB::table('subjects')->insert($data);
    }
}
