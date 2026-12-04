<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Services\MediaStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    /**
     * Halaman Utama / Beranda Publik
     */
    public function home()
    {
        $categories = Category::withCount('complaints')->get();
        $totalComplaints = Complaint::count();
        $processedComplaints = Complaint::where('status', 'diproses')->count();
        $completedComplaints = Complaint::where('status', 'selesai')->count();
        $recentComplaints = Complaint::with('category')->latest()->take(5)->get();

        return view('home', compact(
            'categories',
            'totalComplaints',
            'processedComplaints',
            'completedComplaints',
            'recentComplaints'
        ));
    }

    /**
     * Menampilkan Formulir Pengaduan Kerusakan
     */
    public function create()
    {
        $categories = Category::all();
        return view('complaints.create', compact('categories'));
    }

    /**
     * Memproses Pengajuan Tiket Aduan Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name'   => 'required|string|max:100',
            'reporter_nim'    => 'nullable|string|max:20',
            'reporter_email'  => 'nullable|email|max:100',
            'reporter_phone'  => 'required|string|max:20',
            'category_id'     => 'required|exists:categories,id',
            'location'        => 'required|string|max:255',
            'priority'        => 'required|in:rendah,sedang,tinggi,darurat',
            'description'     => 'required|string|min:10',
            'evidence_photo'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('evidence_photo')) {
            $validated['evidence_photo'] = MediaStorageService::upload($request->file('evidence_photo'), 'complaints');
        }

        if (Auth::check()) {
            $validated['user_id'] = Auth::id();
        }

        $complaint = Complaint::create($validated);

        return redirect()->route('complaints.success', $complaint->ticket_number)
            ->with('success', 'Laporan aduan fasilitas Anda berhasil dikirim ke Pengelola Sarpras!');
    }

    /**
     * Tampilan Sukses Pengajuan Tiket
     */
    public function success($ticket_number)
    {
        $complaint = Complaint::with('category')->where('ticket_number', $ticket_number)->firstOrFail();
        return view('complaints.success', compact('complaint'));
    }

    /**
     * Halaman & Pencarian Tracking Status Tiket
     */
    public function track(Request $request)
    {
        $ticket = null;
        if ($request->filled('ticket_number')) {
            $search = strtolower(trim($request->ticket_number));
            $ticket = Complaint::with(['category', 'handlings.handler'])
                ->whereRaw('LOWER(ticket_number) = ?', [$search])
                ->first();
        }

        return view('complaints.track', compact('ticket'));
    }
}
