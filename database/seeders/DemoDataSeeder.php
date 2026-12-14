<?php
namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamRecord;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\MyClass;
use App\Models\Payment;
use App\Models\PaymentRecord;
use App\Models\Receipt;
use App\Models\SchoolEvent;
use App\Models\Section;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TimeSlot;
use App\Models\TimeTable;
use App\Models\TimeTableRecord;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run()
    {
        $session = '2026-2027';
        $superAdminId = User::where('user_type', 'super_admin')->value('id');
        $teacherId = User::where('user_type', 'teacher')->value('id');

        // 1. Exams for 2026-2027
        DB::table('exams')->delete();
        $exam1 = Exam::create(['name' => 'Unit Test 1', 'term' => 1, 'year' => $session]);
        Exam::create(['name' => 'Half Yearly Exam', 'term' => 2, 'year' => $session]);

        // 2. Class 10 Marks & Exam Records for Unit Test 1
        $class10 = MyClass::where('name', 'Class 10')->first();
        if ($class10) {
            $class10Students = StudentRecord::where('my_class_id', $class10->id)->get();
            $class10Subjects = Subject::where('my_class_id', $class10->id)->get();
            $grades = Grade::all();

            foreach ($class10Students as $sIdx => $sr) {
                $totalScore = 0;
                $subCount = 0;
                foreach ($class10Subjects as $subIdx => $sub) {
                    $t1 = 16 + (($sIdx + $subIdx) % 4);
                    $t2 = 15 + (($sIdx + $subIdx * 2) % 5);
                    $exm = 46 + (($sIdx * 3 + $subIdx * 2) % 13);
                    $tca = $t1 + $t2;
                    $tex1 = $tca + $exm;
                    $grade = $grades->first(function ($g) use ($tex1) {
                        return $tex1 >= $g->mark_from && $tex1 <= $g->mark_to;
                    });

                    Mark::create([
                        'student_id' => $sr->user_id,
                        'subject_id' => $sub->id,
                        'my_class_id' => $class10->id,
                        'section_id' => $sr->section_id,
                        'exam_id' => $exam1->id,
                        't1' => $t1,
                        't2' => $t2,
                        'tca' => $tca,
                        'exm' => $exm,
                        'tex1' => $tex1,
                        'sub_pos' => $sIdx + 1,
                        'grade_id' => $grade ? $grade->id : null,
                        'year' => $session,
                    ]);
                    $totalScore += $tex1;
                    $subCount++;
                }

                $ave = $subCount > 0 ? round($totalScore / $subCount, 1) : 0;
                ExamRecord::create([
                    'exam_id' => $exam1->id,
                    'student_id' => $sr->user_id,
                    'my_class_id' => $class10->id,
                    'section_id' => $sr->section_id,
                    'total' => $totalScore,
                    'ave' => $ave,
                    'class_ave' => 84.5,
                    'pos' => $sIdx + 1,
                    't_comment' => 'Consistent performance. Keep it up!',
                    'p_comment' => 'Good academic progress.',
                    'year' => $session,
                ]);
            }

            // 3. Weekly Class Timetable for Class 10
            $ttr = TimeTableRecord::create([
                'name' => 'Class 10 Weekly Timetable',
                'my_class_id' => $class10->id,
                'year' => $session,
            ]);

            $slots = [
                ['09:00 AM', '09:45 AM'],
                ['09:45 AM', '10:30 AM'],
                ['10:45 AM', '11:30 AM'],
                ['11:30 AM', '12:15 PM'],
            ];

            $slotIds = [];
            foreach ($slots as $sl) {
                $ts = TimeSlot::create([
                    'ttr_id' => $ttr->id,
                    'hour_from' => substr($sl[0], 0, 2),
                    'min_from' => substr($sl[0], 3, 2),
                    'meridian_from' => substr($sl[0], 6, 2),
                    'hour_to' => substr($sl[1], 0, 2),
                    'min_to' => substr($sl[1], 3, 2),
                    'meridian_to' => substr($sl[1], 6, 2),
                    'time_from' => $sl[0],
                    'time_to' => $sl[1],
                    'timestamp_from' => strtotime($sl[0]),
                    'timestamp_to' => strtotime($sl[1]),
                    'full' => $sl[0].' - '.$sl[1],
                ]);
                $slotIds[] = $ts->id;
            }

            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            foreach ($days as $dIdx => $day) {
                foreach ($slotIds as $slIdx => $tsId) {
                    $sub = $class10Subjects[($dIdx + $slIdx) % $class10Subjects->count()];
                    TimeTable::create([
                        'ttr_id' => $ttr->id,
                        'ts_id' => $tsId,
                        'subject_id' => $sub->id,
                        'day' => $day,
                        'timestamp_from' => strtotime($day.' '.$slots[$slIdx][0]),
                        'timestamp_to' => strtotime($day.' '.$slots[$slIdx][1]),
                    ]);
                }
            }
        }

        // 4. Attendance for the last 5 days
        $allStudents = StudentRecord::where('grad', 0)->get();
        for ($d = 0; $d < 5; $d++) {
            $date = date('Y-m-d', strtotime("-{$d} days"));
            foreach ($allStudents as $idx => $sr) {
                $status = ($idx + $d) % 9 === 0 ? 'absent' : (($idx + $d) % 7 === 0 ? 'late' : 'present');
                Attendance::create([
                    'student_id' => $sr->user_id,
                    'my_class_id' => $sr->my_class_id,
                    'section_id' => $sr->section_id,
                    'marked_by' => $teacherId,
                    'attendance_date' => $date,
                    'status' => $status,
                    'remarks' => $status === 'late' ? 'Arrived 10 mins late' : null,
                    'year' => $session,
                ]);
            }
        }

        // 5. Realistic INR Payments & Receipts
        $pay1 = Payment::create([
            'title' => 'Tuition Fee - Term 1 (2026-27)',
            'amount' => 15000,
            'ref_no' => '2026/TF001',
            'method' => 'Cash',
            'description' => 'First term tuition fee',
            'year' => $session,
        ]);

        foreach ($allStudents->take(6) as $idx => $sr) {
            $paid = $idx < 4 ? 15000 : 10000;
            $bal = 15000 - $paid;
            $pr = PaymentRecord::create([
                'payment_id' => $pay1->id,
                'student_id' => $sr->user_id,
                'ref_no' => 'SS-PAY-'.(1001 + $idx),
                'amt_paid' => $paid,
                'balance' => $bal,
                'paid' => $bal === 0 ? 1 : 0,
                'year' => $session,
            ]);

            Receipt::create([
                'pr_id' => $pr->id,
                'amt_paid' => $paid,
                'balance' => $bal,
                'year' => $session,
            ]);
        }

        // 6. Realistic 2026-2027 School Events
        $events = [
            [
                'title' => 'Parent-Teacher Meeting (PTM)',
                'start_date' => date('Y-m-d', strtotime('+3 days')),
                'end_date' => date('Y-m-d', strtotime('+3 days')),
                'color' => '#14213d',
                'description' => 'Review of Unit Test 1 progress & attendance.',
            ],
            [
                'title' => 'Annual Sports Day',
                'start_date' => date('Y-m-d', strtotime('+7 days')),
                'end_date' => date('Y-m-d', strtotime('+8 days')),
                'color' => '#15803d',
                'description' => 'Inter-house athletics and track events at Salt Lake ground.',
            ],
            [
                'title' => 'Science & Robotics Exhibition',
                'start_date' => date('Y-m-d', strtotime('+14 days')),
                'end_date' => date('Y-m-d', strtotime('+14 days')),
                'color' => '#2b6cb0',
                'description' => 'Student project showcase for Classes 5 to 10.',
            ],
        ];

        foreach ($events as $ev) {
            SchoolEvent::create(array_merge($ev, ['created_by' => $superAdminId]));
        }
    }
}
