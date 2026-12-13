<?php

namespace App\Http\Controllers\SupportTeam;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Repositories\MyClassRepo;
use App\Repositories\StudentRepo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    protected $my_class, $student, $year;

    public function __construct(MyClassRepo $my_class, StudentRepo $student)
    {
        $this->middleware('teamSAT');
        $this->my_class = $my_class;
        $this->student = $student;
        $this->year = Qs::getCurrentSession();
    }

    public function index(Request $req)
    {
        $d['my_classes'] = $this->my_class->all();
        $d['sections'] = $req->my_class_id
            ? $this->my_class->getClassSections($req->my_class_id)
            : collect();

        $d['selected_class'] = $req->my_class_id;
        $d['selected_section'] = $req->section_id;
        $d['attendance_date'] = $req->attendance_date ?: date('Y-m-d');
        $d['students'] = collect();
        $d['records'] = collect();

        if ($req->filled(['my_class_id', 'section_id'])) {
            $d['students'] = $this->student->getRecord([
                'my_class_id' => $req->my_class_id,
                'section_id' => $req->section_id,
            ])->get()->sortBy('user.name');

            $d['records'] = Attendance::where([
                'my_class_id' => $req->my_class_id,
                'section_id' => $req->section_id,
                'attendance_date' => $d['attendance_date'],
            ])->get()->keyBy('student_id');
        }

        return view('pages.support_team.attendance.index', $d);
    }

    public function store(Request $req)
    {
        $req->validate([
            'my_class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*' => 'required|in:present,absent,late,excused',
        ]);

        foreach ($req->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'attendance_date' => $req->attendance_date,
                ],
                [
                    'my_class_id' => $req->my_class_id,
                    'section_id' => $req->section_id,
                    'marked_by' => Auth::id(),
                    'status' => $status,
                    'remarks' => $req->remarks[$studentId] ?? null,
                    'year' => $this->year,
                ]
            );
        }

        return redirect()->route('attendance.index', [
            'my_class_id' => $req->my_class_id,
            'section_id' => $req->section_id,
            'attendance_date' => $req->attendance_date,
        ])->with('flash_success', __('msg.store_ok'));
    }

    public function report(Request $req)
    {
        $d['my_classes'] = $this->my_class->all();
        $d['sections'] = $req->my_class_id
            ? $this->my_class->getClassSections($req->my_class_id)
            : collect();

        $d['selected_class'] = $req->my_class_id;
        $d['selected_section'] = $req->section_id;
        $d['month'] = $req->month ?: date('Y-m');
        $d['summary'] = collect();

        if ($req->filled(['my_class_id', 'section_id'])) {
            $students = $this->student->getRecord([
                'my_class_id' => $req->my_class_id,
                'section_id' => $req->section_id,
            ])->get()->sortBy('user.name');

            $startDate = $d['month'].'-01';
            $endDate = date('Y-m-t', strtotime($startDate));

            $records = Attendance::where([
                'my_class_id' => $req->my_class_id,
                'section_id' => $req->section_id,
            ])->whereBetween('attendance_date', [$startDate, $endDate])->get()->groupBy('student_id');

            $d['summary'] = $students->map(function ($sr) use ($records) {
                $stRecords = $records->get($sr->user_id, collect());
                $total = $stRecords->count();
                $present = $stRecords->where('status', 'present')->count();
                $absent = $stRecords->where('status', 'absent')->count();
                $late = $stRecords->where('status', 'late')->count();
                $excused = $stRecords->where('status', 'excused')->count();
                $pct = $total > 0 ? round((($present + $late) / $total) * 100, 1) : 0;

                return [
                    'sr' => $sr,
                    'total' => $total,
                    'present' => $present,
                    'absent' => $absent,
                    'late' => $late,
                    'excused' => $excused,
                    'percentage' => $pct,
                ];
            });
        }

        return view('pages.support_team.attendance.report', $d);
    }
}
