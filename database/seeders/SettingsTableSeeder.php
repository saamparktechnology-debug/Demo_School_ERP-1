<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->delete();

        $data = [
            ['type' => 'current_session', 'description' => '2026-2027'],
            ['type' => 'system_title', 'description' => 'SS'],
            ['type' => 'system_name', 'description' => 'Saampark School'],
            ['type' => 'term_ends', 'description' => '31/03/2027'],
            ['type' => 'term_begins', 'description' => '01/04/2026'],
            ['type' => 'phone', 'description' => '+91 98300 12345'],
            ['type' => 'address', 'description' => 'Sector V, Salt Lake, Kolkata, West Bengal 700091'],
            ['type' => 'system_email', 'description' => 'info@saamparkschool.com'],
            ['type' => 'alt_email', 'description' => ''],
            ['type' => 'email_host', 'description' => ''],
            ['type' => 'email_pass', 'description' => ''],
            ['type' => 'lock_exam', 'description' => 0],
            ['type' => 'logo', 'description' => '/global_assets/images/logo.png'],
            ['type' => 'next_term_fees_j', 'description' => '18000'],
            ['type' => 'next_term_fees_pn', 'description' => '12000'],
            ['type' => 'next_term_fees_p', 'description' => '15000'],
            ['type' => 'next_term_fees_n', 'description' => '12000'],
            ['type' => 'next_term_fees_s', 'description' => '22000'],
            ['type' => 'next_term_fees_c', 'description' => '10000'],
        ];

        DB::table('settings')->insert($data);
    }
}
