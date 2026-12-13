@extends('layouts.master')
@section('page_title', 'Children Attendance')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title"><i class="icon-calendar22 mr-2"></i> Children Attendance Report</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            @if($children->isEmpty())
                <div class="alert alert-info">No children are currently linked to your account.</div>
            @else
                <form method="get" action="{{ route('my_children.attendance') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="student_id" class="font-weight-semibold">Child</label>
                                <select id="student_id" name="student_id" class="form-control select">
                                    <option value="">All Children</option>
                                    @foreach($children as $child)
                                        <option {{ $selected_student == $child->user_id ? 'selected' : '' }} value="{{ $child->user_id }}">
                                            {{ $child->user->name }} ({{ $child->my_class->name }} {{ $child->section->name }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="filter_type" class="font-weight-semibold">Report By</label>
                                <select id="filter_type" name="filter_type" onchange="toggleDateInputs()" class="form-control select">
                                    <option value="day" {{ $filter_type === 'day' ? 'selected' : '' }}>Day</option>
                                    <option value="month" {{ $filter_type === 'month' ? 'selected' : '' }}>Month</option>
                                    <option value="year" {{ $filter_type === 'year' ? 'selected' : '' }}>Year</option>
                                    <option value="range" {{ $filter_type === 'range' ? 'selected' : '' }}>Custom Range</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2 filter-input filter-day" style="{{ $filter_type === 'day' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label for="day" class="font-weight-semibold">Date</label>
                                <input type="date" id="day" name="day" value="{{ $day }}" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-2 filter-input filter-month" style="{{ $filter_type === 'month' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label for="month" class="font-weight-semibold">Month</label>
                                <input type="month" id="month" name="month" value="{{ $month }}" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-2 filter-input filter-year" style="{{ $filter_type === 'year' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label for="year" class="font-weight-semibold">Year</label>
                                <input type="number" id="year" name="year" value="{{ $year }}" min="2000" max="2100" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-2 filter-input filter-range" style="{{ $filter_type === 'range' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label for="from_date" class="font-weight-semibold">From</label>
                                <input type="date" id="from_date" name="from_date" value="{{ $from_date }}" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-2 filter-input filter-range" style="{{ $filter_type === 'range' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label for="to_date" class="font-weight-semibold">To</label>
                                <input type="date" id="to_date" name="to_date" value="{{ $to_date }}" class="form-control">
                            </div>
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-group w-100">
                                <button type="submit" class="btn btn-primary btn-block">View Attendance <i class="icon-paperplane ml-2"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

                <hr>

                <div class="row mb-3 text-center">
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-light mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['total'] }}</h4>
                            <span class="text-muted font-size-sm">Total Days</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-success-400 text-white mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['present'] }}</h4>
                            <span class="font-size-sm">Present</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-danger-400 text-white mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['absent'] }}</h4>
                            <span class="font-size-sm">Absent</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-warning-400 text-white mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['late'] }}</h4>
                            <span class="font-size-sm">Late</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-info-400 text-white mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['excused'] }}</h4>
                            <span class="font-size-sm">Excused</span>
                        </div>
                    </div>
                    <div class="col-sm-4 col-md-2">
                        <div class="card card-body bg-primary-400 text-white mb-2">
                            <h4 class="font-weight-bold mb-0">{{ $summary['percentage'] }}%</h4>
                            <span class="font-size-sm">Attendance %</span>
                        </div>
                    </div>
                </div>

                @if($records->isEmpty())
                    <div class="alert alert-warning">No attendance records found for the selected period.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped datatable-button-html5-columns">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Student</th>
                                <th>Class / Section</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($records as $rec)
                                @php
                                    $badgeMap = [
                                        'present' => 'badge-success',
                                        'absent' => 'badge-danger',
                                        'late' => 'badge-warning',
                                        'excused' => 'badge-info',
                                    ];
                                    $badge = $badgeMap[$rec->status] ?? 'badge-secondary';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $rec->attendance_date }}</td>
                                    <td>{{ date('l', strtotime($rec->attendance_date)) }}</td>
                                    <td>{{ optional($rec->student)->name ?: '-' }}</td>
                                    <td>{{ optional($rec->my_class)->name }} {{ optional($rec->section)->name }}</td>
                                    <td><span class="badge {{ $badge }}">{{ strtoupper($rec->status) }}</span></td>
                                    <td>{{ $rec->remarks ?: '-' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function toggleDateInputs() {
        var type = document.getElementById('filter_type').value;
        document.querySelectorAll('.filter-input').forEach(function (el) {
            el.style.display = 'none';
        });
        document.querySelectorAll('.filter-' + type).forEach(function (el) {
            el.style.display = '';
        });
    }
</script>
@endsection
