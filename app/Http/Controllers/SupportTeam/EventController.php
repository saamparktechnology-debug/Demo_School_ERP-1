<?php

namespace App\Http\Controllers\SupportTeam;

use App\Http\Controllers\Controller;
use App\Models\SchoolEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('teamSA');
    }

    public function index()
    {
        $d['events'] = SchoolEvent::orderByDesc('start_date')->get();
        return view('pages.support_team.events.index', $d);
    }

    public function store(Request $req)
    {
        $req->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
        ]);

        SchoolEvent::create([
            'title' => $req->title,
            'start_date' => $req->start_date,
            'end_date' => $req->end_date ?: $req->start_date,
            'color' => $req->color ?: '#1d4ed8',
            'description' => $req->description,
            'created_by' => Auth::id(),
        ]);

        return back()->with('flash_success', __('msg.store_ok'));
    }

    public function edit($id)
    {
        $d['event'] = SchoolEvent::findOrFail($id);
        return view('pages.support_team.events.edit', $d);
    }

    public function update(Request $req, $id)
    {
        $req->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
        ]);

        $event = SchoolEvent::findOrFail($id);
        $event->update([
            'title' => $req->title,
            'start_date' => $req->start_date,
            'end_date' => $req->end_date ?: $req->start_date,
            'color' => $req->color ?: '#1d4ed8',
            'description' => $req->description,
        ]);

        return redirect()->route('events.index')->with('flash_success', __('msg.update_ok'));
    }

    public function destroy($id)
    {
        SchoolEvent::destroy($id);
        return back()->with('flash_success', __('msg.del_ok'));
    }
}
