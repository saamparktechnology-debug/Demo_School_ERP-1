@extends('layouts.master')
@section('page_title', 'Manage School Events')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title"><i class="icon-calendar52 mr-2"></i> Manage School Events</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <ul class="nav nav-tabs nav-tabs-highlight">
                <li class="nav-item"><a href="#all-events" class="nav-link active" data-toggle="tab">All Events</a></li>
                <li class="nav-item"><a href="#add-event" class="nav-link" data-toggle="tab"><i class="icon-plus2 mr-1"></i> Add New Event</a></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="all-events">
                    <table class="table datatable-button-html5-columns">
                        <thead>
                        <tr>
                            <th>S/N</th>
                            <th>Title</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($events as $ev)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge mr-1" style="background-color: {{ $ev->color }}; color: #fff;">&nbsp;</span>
                                    <strong>{{ $ev->title }}</strong>
                                </td>
                                <td>{{ $ev->start_date }}</td>
                                <td>{{ $ev->end_date ?: $ev->start_date }}</td>
                                <td>{{ $ev->description ?: '-' }}</td>
                                <td class="text-center">
                                    <div class="list-icons">
                                        <div class="dropdown">
                                            <a href="#" class="list-icons-item" data-toggle="dropdown">
                                                <i class="icon-menu9"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a href="{{ route('events.edit', $ev->id) }}" class="dropdown-item"><i class="icon-pencil"></i> Edit</a>
                                                <a id="ev-{{ $ev->id }}" onclick="confirmDelete(this.id)" href="#" class="dropdown-item"><i class="icon-trash"></i> Delete</a>
                                                <form method="post" id="item-delete-ev-{{ $ev->id }}" action="{{ route('events.destroy', $ev->id) }}" class="hidden">@csrf @method('delete')</form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="tab-pane fade" id="add-event">
                    <div class="row">
                        <div class="col-md-8">
                            <form method="post" action="{{ route('events.store') }}">
                                @csrf
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label font-weight-semibold">Event Title <span class="text-danger">*</span></label>
                                    <div class="col-lg-9">
                                        <input name="title" value="{{ old('title') }}" required type="text" class="form-control" placeholder="e.g., Annual Sports Day">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label font-weight-semibold">Start Date <span class="text-danger">*</span></label>
                                    <div class="col-lg-9">
                                        <input name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required type="date" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label font-weight-semibold">End Date</label>
                                    <div class="col-lg-9">
                                        <input name="end_date" value="{{ old('end_date') }}" type="date" class="form-control">
                                        <span class="form-text text-muted">Leave blank for a single-day event.</span>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label font-weight-semibold">Badge Color</label>
                                    <div class="col-lg-9">
                                        <select name="color" class="form-control select">
                                            <option value="#1d4ed8">Blue</option>
                                            <option value="#16a34a">Green</option>
                                            <option value="#dc2626">Red</option>
                                            <option value="#d97706">Orange</option>
                                            <option value="#7c3aed">Purple</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label font-weight-semibold">Description</label>
                                    <div class="col-lg-9">
                                        <textarea name="description" rows="3" class="form-control" placeholder="Optional details about the event">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <button type="submit" class="btn btn-primary">Save Event <i class="icon-paperplane ml-2"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
