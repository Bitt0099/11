<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHandling;
use App\Services\MediaStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ComplaintAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['category', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(ticket_number) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(reporter_name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(location) LIKE ?', ["%{$search}%"]);
            });
        }

        $complaints = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('admin.complaints.index', compact('complaints', 'categories'));
    }

    public function show($id)
    {
        $complaint = Complaint::with(['category', 'handlings.handler', 'user'])->findOrFail($id);
        return view('admin.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);

        $validated = $request->validate([
            'status'         => 'required|in:diajukan,diproses,selesai,ditolak',
            'handling_notes' => 'required|string|min:5',
            'action_photo'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        DB::transaction(function () use ($request, $complaint, $validated) {
            $actionPhotoPath = null;
            if ($request->hasFile('action_photo')) {
                $actionPhotoPath = MediaStorageService::upload($request->file('action_photo'), 'handlings');
            }

            ComplaintHandling::create([
                'complaint_id'    => $complaint->id,
                'user_id'         => Auth::id() ?? 1,
                'previous_status' => $complaint->status,
                'current_status'  => $validated['status'],
                'handling_notes'  => $validated['handling_notes'],
                'action_photo'    => $actionPhotoPath,
            ]);

            $complaint->update([
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('admin.complaints.show', $complaint->id)
            ->with('success', 'Status tiket dan catatan penanganan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->delete();

        return redirect()->route('admin.complaints.index')
            ->with('success', 'Data tiket pengaduan berhasil dihapus.');
    }
}
