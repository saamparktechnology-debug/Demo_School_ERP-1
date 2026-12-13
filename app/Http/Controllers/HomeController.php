<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Models\Attendance;
use App\Models\MyClass;
use App\Models\Payment;
use App\Models\PaymentRecord;
use App\Models\SchoolEvent;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Repositories\UserRepo;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected $user;

    public function __construct(UserRepo $user)
    {
        $this->user = $user;
    }

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function privacy_policy()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.privacy_policy', $data);
    }

    public function terms_of_use()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.terms_of_use', $data);
    }

    public function dashboard()
    {
        $d = [];
        $user = Auth::user();
        $today = date('Y-m-d');

        if (Qs::userIsTeamSAT()) {
            $d['users'] = $this->user->getAll();
            $d['total_classes'] = MyClass::count();
            $d['today_present'] = Attendance::where('attendance_date', $today)->where('status', 'present')->count();
            $d['today_marked'] = Attendance::where('attendance_date', $today)->count();
            if (Qs::userIsTeacher()) {
                $d['teacher_subjects'] = Subject::where('teacher_id', $user->id)->count();
            }
        } elseif (Qs::userIsParent()) {
            $children = StudentRecord::with(['user', 'my_class', 'section'])
                ->where('my_parent_id', $user->id)
                ->where('grad', 0)
                ->get();

            $d['children'] = $children->map(function ($sr) {
                $att = Attendance::where('student_id', $sr->user_id)->get();
                $total = $att->count();
                $present = $att->whereIn('status', ['present', 'late'])->count();
                $sr->attendance_pct = $total > 0 ? round(($present / $total) * 100, 1) : 0;
                $sr->attendance_total = $total;
                return $sr;
            });
        } elseif (Qs::userIsStudent()) {
            $sr = StudentRecord::with(['my_class', 'section'])->where('user_id', $user->id)->first();
            $d['student_record'] = $sr;
            $att = Attendance::where('student_id', $user->id)->get();
            $d['att_total'] = $att->count();
            $d['att_present'] = $att->whereIn('status', ['present', 'late'])->count();
            $d['att_pct'] = $d['att_total'] > 0 ? round(($d['att_present'] / $d['att_total']) * 100, 1) : 0;
        } elseif ($user->user_type === 'accountant') {
            $d['payment_count'] = Payment::count();
            $d['payment_records_count'] = PaymentRecord::count();
            $d['total_paid'] = PaymentRecord::sum('amt_paid');
            $d['total_balance'] = PaymentRecord::sum('balance');
        }

        $d['events'] = SchoolEvent::orderBy('start_date')->get();

        return view('pages.support_team.dashboard', $d);
    }
}
