<?php

namespace App\Http\Controllers;

use App\Models\MassSchedule;
use Illuminate\View\View;

class MassScheduleController extends Controller
{
    public function __invoke(): View
    {
        $masses = MassSchedule::query()
            ->orderBy('starts_at')
            ->get();

        return view('missas.index', compact('masses'));
    }
}
