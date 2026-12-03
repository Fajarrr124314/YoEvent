<?php

namespace App\Http\Controllers;

use App\Models\EventPartnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPartnershipController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'ALL');
        $search = $request->query('q');

        $query = EventPartnership::query()->latest();

        if ($status !== 'ALL' && in_array($status, ['PENDING', 'CONTACTED', 'APPROVED', 'REJECTED'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('institution_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('event_title', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $partnerships = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => EventPartnership::count(),
            'pending' => EventPartnership::where('status', 'PENDING')->count(),
            'contacted' => EventPartnership::where('status', 'CONTACTED')->count(),
            'approved' => EventPartnership::where('status', 'APPROVED')->count(),
        ];

        return view('admin.partnerships.index', compact('partnerships', 'status', 'search', 'stats'));
    }

    public function updateStatus(Request $request, $id)
    {
        $partnership = EventPartnership::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:PENDING,CONTACTED,APPROVED,REJECTED',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $partnership->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $partnership->admin_notes,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Status pengajuan kerjasama berhasil diperbarui.',
                'status' => $partnership->status,
                'badge' => $partnership->status_badge,
            ]);
        }

        return redirect()->back()->with('success', 'Status pengajuan kerjasama berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $partnership = EventPartnership::findOrFail($id);

        if ($partnership->proposal_path && Storage::disk('public')->exists($partnership->proposal_path)) {
            Storage::disk('public')->delete($partnership->proposal_path);
        }

        $partnership->delete();

        return redirect()->back()->with('success', 'Data pengajuan kerjasama berhasil dihapus.');
    }
}
