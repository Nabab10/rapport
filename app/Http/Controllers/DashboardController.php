<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rapport;

class DashboardController extends Controller
{
    public function index()
    {
        // Nombre total de rapports
        $totalRapports = Rapport::count();

        return view('pages.dashboard', compact('totalRapports'));
    }
}
