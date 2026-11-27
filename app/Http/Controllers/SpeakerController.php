<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    public function index(Request $request): View
    {
        $speakers = Speaker::withCount('events')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = '%'.trim((string) $request->input('q')).'%';
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', $q)
                        ->orWhere('role', 'like', $q)
                        ->orWhere('organization', 'like', $q)
                        ->orWhere('bio', 'like', $q);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('speakers.index', compact('speakers'));
    }

    public function show(Speaker $speaker): View
    {
        $speaker->load([
            'sessions.event',
            'events',
        ]);

        return view('speakers.show', compact('speaker'));
    }
}
