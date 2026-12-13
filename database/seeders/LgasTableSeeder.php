<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LgasTableSeeder extends Seeder
{

    public function run()
    {
        DB::table('lgas')->delete();

        $districtsByState = [
            1  => ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Tirupati', 'Kurnool', 'Nellore'],
            2  => ['Itanagar', 'Tawang', 'Pasighat', 'Ziro'],
            3  => ['Guwahati', 'Dibrugarh', 'Silchar', 'Jorhat', 'Tezpur'],
            4  => ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia'],
            5  => ['Raipur', 'Bilaspur', 'Durg', 'Bhilai', 'Korba'],
            6  => ['North Goa', 'South Goa', 'Panaji', 'Margao'],
            7  => ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Gandhinagar'],
            8  => ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Karnal', 'Hisar'],
            9  => ['Shimla', 'Kangra', 'Mandi', 'Kullu', 'Solan'],
            10 => ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro', 'Hazaribagh'],
            11 => ['Bengaluru Urban', 'Mysuru', 'Mangaluru', 'Hubballi-Dharwad', 'Belagavi'],
            12 => ['Thiruvananthapuram', 'Ernakulam', 'Kozhikode', 'Thrissur', 'Kollam'],
            13 => ['Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain'],
            14 => ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad'],
            15 => ['Imphal West', 'Imphal East', 'Thoubal', 'Bishnupur'],
            16 => ['East Khasi Hills (Shillong)', 'West Garo Hills (Tura)', 'Ri-Bhoi'],
            17 => ['Aizawl', 'Lunglei', 'Champhai'],
            18 => ['Kohima', 'Dimapur', 'Mokokchung'],
            19 => ['Bhubaneswar', 'Cuttack', 'Rourkela', 'Puri', 'Sambalpur'],
            20 => ['Ludhiana', 'Amritsar', 'Jalandhar', 'Patiala', 'Mohali'],
            21 => ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Ajmer', 'Bikaner'],
            22 => ['Gangtok', 'Namchi', 'Gyalshing'],
            23 => ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem'],
            24 => ['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Khammam'],
            25 => ['Agartala', 'West Tripura', 'Gomati'],
            26 => ['Lucknow', 'Kanpur', 'Varanasi', 'Agra', 'Prayagraj', 'Noida', 'Ghaziabad'],
            27 => ['Dehradun', 'Haridwar', 'Nainital', 'Haldwani'],
            28 => ['Kolkata', 'Howrah', 'North 24 Parganas', 'South 24 Parganas', 'Hooghly', 'Darjeeling', 'Siliguri', 'Paschim Bardhaman', 'Purba Medinipur', 'Nadia', 'Murshidabad'],
            29 => ['South Andaman (Port Blair)', 'Nicobar'],
            30 => ['Chandigarh'],
            31 => ['Daman', 'Diu', 'Silvassa'],
            32 => ['New Delhi', 'Central Delhi', 'South Delhi', 'North Delhi', 'East Delhi', 'West Delhi'],
            33 => ['Srinagar', 'Jammu', 'Anantnag', 'Baramulla'],
            34 => ['Leh', 'Kargil'],
            35 => ['Kavaratti'],
            36 => ['Puducherry', 'Karaikal'],
        ];

        $rows = [];
        foreach ($districtsByState as $stateId => $districts) {
            foreach ($districts as $district) {
                $rows[] = ['state_id' => $stateId, 'name' => $district];
            }
        }

        DB::table('lgas')->insert($rows);
    }

}
