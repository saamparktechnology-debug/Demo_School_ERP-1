@extends('layouts.master')
@section('page_title', 'Student Attendance')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title"><i class="icon-calendar22 mr-2"></i> Take Student Attendance</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <form method="get" action="{{ route('attendance.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="my_class_id" class="font-weight-semibold">Class <span class="text-danger">*</span></label>
                            <select required onchange="getClassSections(this.value)" id="my_class_id" name="my_class_id" class="form-control select">
                                <option value="">Select Class</option>
                                @foreach($my_classes as $mc)
                                    <option {{ $selected_class == $mc->id ? 'selected' : '' }} value="{{ $mc->id }}">{{ $mc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="section_id" class="font-weight-semibold">Section <span class="text-danger">*</span></label>
                            <select required id="section_id" name="section_id" class="form-control select">
                                <option value="">Select Section</option>
                                @foreach($sections as $sec)
                                    <option {{ $selected_section == $sec->id ? 'selected' : '' }} value="{{ $sec->id }}">{{ $sec->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="attendance_date" class="font-weight-semibold">Date <span class="text-danger">*</span></label>
                            <input required type="date" id="attendance_date" name="attendance_date" value="{{ $attendance_date }}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group w-100">
                            <button type="submit" class="btn btn-primary btn-block">Load Students <i class="icon-paperplane ml-2"></i></button>
                        </div>
                    </div>
                </div>
            </form>

            @if($selected_class && $selected_section)
                <hr>
                @if($students->isEmpty())
                    <div class="alert alert-warning">No active students found in this class and section.</div>
                @else
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 font-weight-semibold">
                            Attendance for {{ $attendance_date }} ({{ $students->count() }} Students)
                        </h6>
                        <button type="button" onclick="markAllPresent()" class="btn btn-success btn-sm">
                            <i class="icon-checkmark3 mr-1"></i> Mark All Present
                        </button>
                    </div>

                    <form method="post" action="{{ route('attendance.store') }}">
                        @csrf
                        <input type="hidden" name="my_class_id" value="{{ $selected_class }}">
                        <input type="hidden" name="section_id" value="{{ $selected_section }}">
                        <input type="hidden" name="attendance_date" value="{{ $attendance_date }}">

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>ADM_No</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($students as $sr)
                                    @php
                                        $existing = $records->get($sr->user_id);
                                        $currentStatus = $existing ? $existing->status : 'present';
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><img class="rounded-circle" style="height: 36px; width: 36px;" src="{{ $sr->user->photo }}" alt="photo"></td>
                                        <td>{{ $sr->user->name }}</td>
                                        <td>{{ $sr->adm_no }}</td>
                                        <td>
                                            <div class="d-flex flex-wrap" style="gap: 10px;">
                                                <label class="mb-0"><input type="radio" class="att-present" name="attendance[{{ $sr->user_id }}]" value="present" {{ $currentStatus === 'present' ? 'checked' : '' }}> <span class="text-success font-weight-semibold">Present</span></label>
                                                <label class="mb-0"><input type="radio" name="attendance[{{ $sr->user_id }}]" value="absent" {{ $currentStatus === 'absent' ? 'checked' : '' }}> <span class="text-danger font-weight-semibold">Absent</span></label>
                                                <label class="mb-0"><input type="radio" name="attendance[{{ $sr->user_id }}]" value="late" {{ $currentStatus === 'late' ? 'checked' : '' }}> <span class="text-warning font-weight-semibold">Late</span></label>
                                                <label class="mb-0"><input type="radio" name="attendance[{{ $sr->user_id }}]" value="excused" {{ $currentStatus === 'excused' ? 'checked' : '' }}> <span class="text-info font-weight-semibold">Excused</span></label>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" name="remarks[{{ $sr->user_id }}]" value="{{ $existing ? $existing->remarks : '' }}" class="form-control form-control-sm" placeholder="Optional note">
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="text-right mt-3">
                            <button type="submit" class="btn btn-primary btn-lg">Save Attendance <i class="icon-checkmark4 ml-2"></i></button>
                        </div>
                    </form>
                @endif
            @endif
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function markAllPresent() {
        document.querySelectorAll('.att-present').forEach(function (el) {
            el.checked = true;
        });
    }
</script>
@endsection
