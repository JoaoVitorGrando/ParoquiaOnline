<?php

namespace App\Http\Controllers;

use App\Models\ParishEvent;
use Illuminate\View\View;

class ParishEventController extends Controller
{
    public function __invoke(): View
    {
        $events = ParishEvent::query()
            ->orderBy('starts_at')
            ->get();

        return view('eventos.index', compact('events'));
    }
}
