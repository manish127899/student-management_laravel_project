<?php

namespace App\Http\Controllers;

use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Student::count();

        $statusCounts = [];
        foreach (Student::STATUSES as $status) {
            $statusCounts[$status] = Student::where('status', $status)->count();
        }

        $classCounts = Student::selectRaw('class, count(*) as total')
            ->groupBy('class')
            ->orderByRaw('CAST(class AS UNSIGNED)')
            ->get();

        return view('dashboard', compact('total', 'statusCounts', 'classCounts'));
    }
}