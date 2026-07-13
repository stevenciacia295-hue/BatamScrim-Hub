<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Registration;
use App\Models\Scrim;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function scrimReport()
    {
        $scrims = Scrim::with('game', 'registrations.team.user')
            ->withCount('registrations')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.scrims', compact('scrims'))->setPaper('A4', 'landscape');
        return $pdf->download('laporan-scrim.pdf');
    }

    public function userReport()
    {
        $users = User::with('team')->latest()->get();

        $pdf = Pdf::loadView('reports.users', compact('users'))->setPaper('A4', 'portrait');
        return $pdf->download('laporan-user.pdf');
    }

    public function matchReport()
    {
        $scrims = Scrim::with('game', 'registrations.team.user')
            ->whereHas('registrations', function ($q) {
                $q->whereNotNull('match_score');
            })
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.matches', compact('scrims'))->setPaper('A4', 'landscape');
        return $pdf->download('laporan-hasil-pertandingan.pdf');
    }

    public function fullReport()
    {
        $scrims = Scrim::with('game', 'registrations.team.user')
            ->withCount('registrations')
            ->latest()
            ->get();

        $users = User::with('team')->latest()->get();
        $games = Game::all();

        $pdf = Pdf::loadView('reports.full', compact('scrims', 'users', 'games'))->setPaper('A4', 'landscape');
        return $pdf->download('laporan-lengkap-batamscrim.pdf');
    }
}
