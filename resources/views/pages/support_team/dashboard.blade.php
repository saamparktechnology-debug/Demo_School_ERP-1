@extends('layouts.master')
@section('page_title', 'My Dashboard')
@section('content')

    {{-- Super Admin & Admin Dashboard --}}
    @if(Qs::userIsTeamSA())
        <div class="row">
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-primary-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $users->where('user_type', 'student')->count() }}</h3>
                            <span class="text-uppercase font-size-xs">Total Students</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-graduation2 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-success-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $users->where('user_type', 'teacher')->count() }}</h3>
                            <span class="text-uppercase font-size-xs">Total Teachers</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-reading icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-indigo-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $users->where('user_type', 'parent')->count() }}</h3>
                            <span class="text-uppercase font-size-xs">Total Parents</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-users4 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-warning-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $today_present }} / {{ $today_marked }}</h3>
                            <span class="text-uppercase font-size-xs">Present Today</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-calendar22 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title font-weight-semibold"><i class="icon-grid5 mr-2"></i> Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('students.create') }}" class="sg-quick-btn"><i class="icon-user-plus"></i> Admit Student</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('attendance.index') }}" class="sg-quick-btn"><i class="icon-calendar22"></i> Attendance</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('exams.index') }}" class="sg-quick-btn"><i class="icon-books"></i> Exams</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('tt.index') }}" class="sg-quick-btn"><i class="icon-table2"></i> Timetables</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('events.index') }}" class="sg-quick-btn"><i class="icon-calendar52"></i> School Events</a>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2 mb-2">
                        <a href="{{ route('payments.manage') }}" class="sg-quick-btn"><i class="icon-cash3"></i> Payments</a>
                    </div>
                </div>
            </div>
        </div>

    {{-- Teacher Dashboard --}}
    @elseif(Qs::userIsTeacher())
        <div class="row">
            <div class="col-sm-6 col-xl-4">
                <div class="card card-body sg-stat-card bg-primary-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $teacher_subjects ?? 0 }}</h3>
                            <span class="text-uppercase font-size-xs">Assigned Subjects</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-book icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card card-body sg-stat-card bg-success-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $today_present ?? 0 }} / {{ $today_marked ?? 0 }}</h3>
                            <span class="text-uppercase font-size-xs">Present Today</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-calendar22 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-xl-4">
                <div class="card card-body sg-stat-card bg-indigo-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $total_classes ?? 0 }}</h3>
                            <span class="text-uppercase font-size-xs">Active Classes</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-windows2 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title font-weight-semibold"><i class="icon-grid5 mr-2"></i> Teacher Workspace</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 col-md-3 mb-2">
                        <a href="{{ route('attendance.index') }}" class="sg-quick-btn"><i class="icon-calendar22"></i> Take Attendance</a>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <a href="{{ route('attendance.report') }}" class="sg-quick-btn"><i class="icon-stats-bars2"></i> Attendance Report</a>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <a href="{{ route('marks.index') }}" class="sg-quick-btn"><i class="icon-pencil7"></i> Enter Marks</a>
                    </div>
                    <div class="col-6 col-md-3 mb-2">
                        <a href="{{ route('tt.index') }}" class="sg-quick-btn"><i class="icon-table2"></i> Timetables</a>
                    </div>
                </div>
            </div>
        </div>

    {{-- Parent Dashboard --}}
    @elseif(Qs::userIsParent())
        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title font-weight-semibold"><i class="icon-users4 mr-2"></i> My Children Overview</h6>
                <a href="{{ route('my_children.attendance') }}" class="btn btn-primary btn-sm"><i class="icon-calendar22 mr-1"></i> Full Attendance Report</a>
            </div>
            <div class="card-body">
                @if(($children ?? collect())->isEmpty())
                    <div class="alert alert-info mb-0">No children are currently linked to your account.</div>
                @else
                    <div class="row">
                        @foreach($children as $child)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card sg-stat-card mb-0 border">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <img src="{{ $child->user->photo }}" class="rounded-circle mr-3" style="width: 52px; height: 52px; object-fit: cover;" alt="photo">
                                            <div>
                                                <h6 class="font-weight-bold mb-0">{{ $child->user->name }}</h6>
                                                <small class="text-muted">{{ $child->my_class->name ?? '' }} {{ $child->section->name ?? '' }} &bull; {{ $child->adm_no }}</small>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <span class="badge badge-primary">Attendance: {{ $child->attendance_pct }}% ({{ $child->attendance_total }} days)</span>
                                        </div>
                                        <div class="d-flex" style="gap: 8px;">
                                            <a href="{{ route('my_children.attendance', ['student_id' => $child->user_id]) }}" class="btn btn-outline-primary btn-sm flex-fill">Attendance</a>
                                            <a target="_blank" href="{{ route('marks.year_selector', Qs::hash($child->user_id)) }}" class="btn btn-outline-success btn-sm flex-fill">Marksheet</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    {{-- Student Dashboard --}}
    @elseif(Qs::userIsStudent())
        <div class="row">
            <div class="col-sm-6 col-xl-4">
                <div class="card card-body sg-stat-card bg-primary-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ optional(optional($student_record)->my_class)->name ?? '-' }} {{ optional(optional($student_record)->section)->name ?? '' }}</h3>
                            <span class="text-uppercase font-size-xs">My Class</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-graduation2 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-4">
                <div class="card card-body sg-stat-card bg-success-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $att_pct ?? 0 }}%</h3>
                            <span class="text-uppercase font-size-xs">Attendance ({{ $att_present ?? 0 }}/{{ $att_total ?? 0 }} Days)</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-calendar22 icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-xl-4">
                <div class="card card-body sg-stat-card bg-indigo-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0" style="font-size: 18px;">{{ optional($student_record)->adm_no ?? '-' }}</h3>
                            <span class="text-uppercase font-size-xs">Admission No</span>
                        </div>
                        <div class="ml-3 align-self-center">
                            <i class="icon-vcard icon-3x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title font-weight-semibold"><i class="icon-grid5 mr-2"></i> Student Quick Links</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 col-md-4 mb-2">
                        <a target="_blank" href="{{ route('marks.year_selector', Qs::hash(Auth::id())) }}" class="sg-quick-btn"><i class="icon-check"></i> My Marksheet</a>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <a href="{{ route('tt.index') }}" class="sg-quick-btn"><i class="icon-table2"></i> My Timetables</a>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <a href="{{ route('my_account') }}" class="sg-quick-btn"><i class="icon-user"></i> My Account</a>
                    </div>
                </div>
            </div>
        </div>

    {{-- Accountant Dashboard --}}
    @elseif(Auth::user()->user_type === 'accountant')
        <div class="row">
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-primary-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $payment_count ?? 0 }}</h3>
                            <span class="text-uppercase font-size-xs">Fee Types</span>
                        </div>
                        <div class="ml-3 align-self-center"><i class="icon-list icon-3x opacity-75"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-indigo-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">{{ $payment_records_count ?? 0 }}</h3>
                            <span class="text-uppercase font-size-xs">Student Invoices</span>
                        </div>
                        <div class="ml-3 align-self-center"><i class="icon-file-text2 icon-3x opacity-75"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-success-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">&#8377;{{ number_format($total_paid ?? 0) }}</h3>
                            <span class="text-uppercase font-size-xs">Total Collected</span>
                        </div>
                        <div class="ml-3 align-self-center"><i class="icon-cash3 icon-3x opacity-75"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card card-body sg-stat-card bg-danger-400 has-bg-image">
                    <div class="media">
                        <div class="media-body">
                            <h3 class="mb-0">&#8377;{{ number_format($total_balance ?? 0) }}</h3>
                            <span class="text-uppercase font-size-xs">Pending Balance</span>
                        </div>
                        <div class="ml-3 align-self-center"><i class="icon-coins icon-3x opacity-75"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header header-elements-inline">
                <h6 class="card-title font-weight-semibold"><i class="icon-grid5 mr-2"></i> Accounts Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 col-md-4 mb-2">
                        <a href="{{ route('payments.create') }}" class="sg-quick-btn"><i class="icon-plus2"></i> Create Payment</a>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <a href="{{ route('payments.index') }}" class="sg-quick-btn"><i class="icon-list"></i> Manage Payments</a>
                    </div>
                    <div class="col-6 col-md-4 mb-2">
                        <a href="{{ route('payments.manage') }}" class="sg-quick-btn"><i class="icon-cash3"></i> Student Payments</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{--Events Calendar Begins--}}
    <div class="card">
        <div class="card-header header-elements-inline">
            <h5 class="card-title">School Events Calendar</h5>
            <div class="header-elements">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('events.index') }}" class="btn btn-primary btn-sm mr-2"><i class="icon-calendar52 mr-1"></i> Manage Events</a>
                @endif
                <div class="list-icons">
                    <a class="list-icons-item" data-action="collapse"></a>
                    <a class="list-icons-item" data-action="remove"></a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="fullcalendar-basic"></div>
        </div>
    </div>
    {{--Events Calendar Ends--}}
@endsection

@section('scripts')
<script>
    $(function () {
        if (typeof $.fn.fullCalendar !== 'function') return;

        var schoolEvents = [
            @foreach(($events ?? collect()) as $ev)
            {
                title: @json($ev->title),
                start: @json($ev->start_date),
                end: @json(date('Y-m-d', strtotime(($ev->end_date ?: $ev->start_date).' +1 day'))),
                color: @json($ev->color ?: '#1d4ed8'),
                description: @json($ev->description ?: '')
            },
            @endforeach
        ];

        $('.fullcalendar-basic').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,basicWeek,basicDay'
            },
            defaultDate: '{{ date('Y-m-d') }}',
            editable: false,
            events: schoolEvents,
            eventClick: function (event) {
                var msg = event.title;
                if (event.description) {
                    msg += '\n\n' + event.description;
                }
                alert(msg);
            }
        });
    });
</script>
@endsection
