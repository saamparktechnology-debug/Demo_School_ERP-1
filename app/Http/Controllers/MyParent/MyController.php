<?php

namespace App\Http\Controllers\MyParent;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Repositories\StudentRepo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyController extends Controller
{
    protected $student;

    public function __construct(StudentRepo $student)
    {
        $this->student = $student;
    }

    public function children()
    {
        $data['students'] = $this->student->getRecord(['my_parent_id' => Auth::user()->id])->with(['my_class', 'section'])->get();

        return view('pages.parent.children', $data);
    }

    public function attendance(Request $req)
    {
        $children = $this->student->getRecord(['my_parent_id' => Auth::user()->id])
            ->with(['my_class', 'section', 'user'])
            ->get()
            ->sortBy('user.name');

        $childIds = $children->pluck('user_id')->all();
        $selectedStudent = $req->student_id && in_array((int) $req->student_id, $childIds, true)
            ? (int) $req->student_id
            : null;

        $filterType = in_array($req->filter_type, ['day', 'month', 'year', 'range'], true)
            ? $req->filter_type
            : 'month';

        $day = $req->day ?: date('Y-m-d');
        $month = $req->month ?: date('Y-m');
        $year = $req->year ?: date('Y');
        $fromDate = $req->from_date ?: date('Y-m-01');
        $toDate = $req->to_date ?: date('Y-m-d');

        $records = collect();
        if (!empty($childIds)) {
            $query = Attendance::with(['student', 'my_class', 'section', 'marker'])
                ->whereIn('student_id', $selectedStudent ? [$selectedStudent] : $childIds);

            if ($filterType === 'day') {
                $query->whereDate('attendance_date', $day);
            } elseif ($filterType === 'month') {
                $start = $month . '-01';
                $end = date('Y-m-t', strtotime($start));
                $query->whereBetween('attendance_date', [$start, $end]);
            } elseif ($filterType === 'year') {
                $query->whereBetween('attendance_date', [$year . '-01-01', $year . '-12-31']);
            } else {
                $query->whereBetween('attendance_date', [$fromDate, $toDate]);
            }

            $records = $query->orderByDesc('attendance_date')->get();
        }

        $total = $records->count();
        $present = $records->where('status', 'present')->count();
        $absent = $records->where('status', 'absent')->count();
        $late = $records->where('status', 'late')->count();
        $excused = $records->where('status', 'excused')->count();
        $percentage = $total > 0 ? round((($present + $late) / $total) * 100, 1) : 0;

        return view('pages.parent.attendance', [
            'children' => $children,
            'selected_student' => $selectedStudent,
            'filter_type' => $filterType,
            'day' => $day,
            'month' => $month,
            'year' => $year,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'records' => $records,
            'summary' => compact('total', 'present', 'absent', 'late', 'excused', 'percentage'),
        ]);
    }
}
