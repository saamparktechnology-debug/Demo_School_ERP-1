<?php
namespace Database\Seeders;

use App\Models\MyClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sections')->delete();
        $classes = MyClass::orderBy('id')->pluck('id')->all();

        $data = [];
        foreach ($classes as $cid) {
            $data[] = ['name' => 'A', 'my_class_id' => $cid, 'active' => 1];
            $data[] = ['name' => 'B', 'my_class_id' => $cid, 'active' => 1];
        }

        DB::table('sections')->insert($data);
    }
}
