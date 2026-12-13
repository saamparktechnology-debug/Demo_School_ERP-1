@extends('layouts.master')
@section('page_title', 'Attendance Report')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title"><i class="icon-stats-bars2 mr-2"></i> Monthly Attendance Report</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <form method="get" action="{{ route('attendance.report') }}">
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
                            <label for="month" class="font-weight-semibold">Month <span class="text-danger">*</span></label>
                            <input required type="month" id="month" name="month" value="{{ $month }}" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-group w-100">
                            <button type="submit" class="btn btn-primary btn-block">View Report <i class="icon-paperplane ml-2"></i></button>
                        </div>
                    </div>
                </div>
            </form>

            @if($selected_class && $selected_section)
                <hr>
                @if($summary->isEmpty())
                    <div class="alert alert-warning">No active students found in this class and section.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped datatable-button-html5-columns">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>ADM_No</th>
                                <th>Total Days</th>
                                <th class="text-success">Present</th>
                                <th class="text-danger">Absent</th>
                                <th class="text-warning">Late</th>
                                <th class="text-info">Excused</th>
                                <th>Attendance %</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($summary as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row['sr']->user->name }}</td>
                                    <td>{{ $row['sr']->adm_no }}</td>
                                    <td>{{ $row['total'] }}</td>
                                    <td>{{ $row['present'] }}</td>
                                    <td>{{ $row['absent'] }}</td>
                                    <td>{{ $row['late'] }}</td>
                                    <td>{{ $row['excused'] }}</td>
                                    <td><strong>{{ $row['percentage'] }}%</strong></td>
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
