<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHandling;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'     => Complaint::count(),
            'diajukan'  => Complaint::where('status', 'diajukan')->count(),
            'diproses'  => Complaint::where('status', 'diproses')->count(),
            'selesai'   => Complaint::where('status', 'selesai')->count(),
            'ditolak'   => Complaint::where('status', 'ditolak')->count(),
        ];

        $categories = Category::withCount('complaints')->get();
        $recentComplaints = Complaint::with('category')->latest()->take(10)->get();
        $recentHandlings = ComplaintHandling::with(['complaint', 'handler'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'categories', 'recentComplaints', 'recentHandlings'));
    }
}
