<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPersonnel = Employee::count();
        $activePersonnel = Employee::where('status', Employee::STATUS_ACTIVE)->count();

        // Counts per status for the breakdown card.
        $statusBreakdown = DB::table('employees')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        // Counts per unit.
        $perUnit = DB::table('employees')
            ->select('unit', DB::raw('count(*) as total'))
            ->groupBy('unit')
            ->orderByDesc('total')
            ->get();

        // Unit × status matrix for the report table.
        $unitStatusMatrix = DB::table('employees')
            ->select('unit', 'status', DB::raw('count(*) as total'))
            ->groupBy('unit', 'status')
            ->orderBy('unit')
            ->get()
            ->groupBy('unit');

        return view('dashboard', [
            'totalPersonnel'   => $totalPersonnel,
            'activePersonnel'  => $activePersonnel,
            'statusBreakdown'  => $statusBreakdown,
            'perUnit'          => $perUnit,
            'unitStatusMatrix' => $unitStatusMatrix,
            'statuses'         => Employee::STATUSES,
        ]);
    }
}
