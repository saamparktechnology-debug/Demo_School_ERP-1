@extends('layouts.master')
@section('page_title', 'Edit School Event')
@section('content')

    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title"><i class="icon-pencil mr-2"></i> Edit School Event</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <form method="post" action="{{ route('events.update', $event->id) }}">
                        @csrf @method('PUT')
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label font-weight-semibold">Event Title <span class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <input name="title" value="{{ old('title', $event->title) }}" required type="text" class="form-control">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label font-weight-semibold">Start Date <span class="text-danger">*</span></label>
                            <div class="col-lg-9">
                                <input name="start_date" value="{{ old('start_date', $event->start_date) }}" required type="date" class="form-control">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label font-weight-semibold">End Date</label>
                            <div class="col-lg-9">
                                <input name="end_date" value="{{ old('end_date', $event->end_date) }}" type="date" class="form-control">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label font-weight-semibold">Badge Color</label>
                            <div class="col-lg-9">
                                <select name="color" class="form-control select">
                                    <option value="#1d4ed8" {{ $event->color === '#1d4ed8' ? 'selected' : '' }}>Blue</option>
                                    <option value="#16a34a" {{ $event->color === '#16a34a' ? 'selected' : '' }}>Green</option>
                                    <option value="#dc2626" {{ $event->color === '#dc2626' ? 'selected' : '' }}>Red</option>
                                    <option value="#d97706" {{ $event->color === '#d97706' ? 'selected' : '' }}>Orange</option>
                                    <option value="#7c3aed" {{ $event->color === '#7c3aed' ? 'selected' : '' }}>Purple</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label font-weight-semibold">Description</label>
                            <div class="col-lg-9">
                                <textarea name="description" rows="3" class="form-control">{{ old('description', $event->description) }}</textarea>
                            </div>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('events.index') }}" class="btn btn-light mr-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Event <i class="icon-paperplane ml-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
