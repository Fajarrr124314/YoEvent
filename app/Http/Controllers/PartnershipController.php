<?php

namespace App\Http\Controllers;

use App\Models\EventPartnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnershipController extends Controller
{
    public function index()
    {
        return view('partnerships.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'event_title' => 'required|string|max:255',
            'category' => 'required|string|max:50',
            'estimated_date' => 'nullable|date',
            'estimated_time' => 'nullable|string|max:50',
            'estimated_participants' => 'nullable|string|max:100',
            'preferred_location' => 'required|string|max:100',
            'facility_needs' => 'nullable|array',
            'description' => 'required|string',
            'proposal_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ], [
            'institution_name.required' => 'Nama instansi, komunitas, atau brand wajib diisi.',
            'contact_person.required' => 'Nama penanggung jawab (PIC) wajib diisi.',
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi untuk koordinasi.',
            'event_title.required' => 'Nama atau rencana judul acara wajib diisi.',
            'category.required' => 'Pilih kategori event yang diajukan.',
            'preferred_location.required' => 'Pilih preferensi area venue di Yogya Grand Karawang.',
            'description.required' => 'Tuliskan deskripsi atau konsep singkat acara yang ingin diselenggarakan.',
            'proposal_file.mimes' => 'Format file proposal harus berupa PDF, Word (DOC/DOCX), atau PowerPoint (PPT/PPTX).',
            'proposal_file.max' => 'Ukuran file proposal maksimal 10 MB.',
        ]);

        $proposalPath = null;
        if ($request->hasFile('proposal_file')) {
            $file = $request->file('proposal_file');
            $filename = 'proposal_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $proposalPath = $file->storeAs('proposals', $filename, 'public');
        }

        $partnership = EventPartnership::create([
            'institution_name' => $validated['institution_name'],
            'contact_person' => $validated['contact_person'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'event_title' => $validated['event_title'],
            'category' => $validated['category'],
            'estimated_date' => $validated['estimated_date'] ?? null,
            'estimated_time' => $validated['estimated_time'] ?? null,
            'estimated_participants' => $validated['estimated_participants'] ?? null,
            'preferred_location' => $validated['preferred_location'],
            'facility_needs' => $validated['facility_needs'] ?? [],
            'description' => $validated['description'],
            'proposal_path' => $proposalPath,
            'status' => 'PENDING',
        ]);

        return redirect()->route('partnerships.index')->with('success', 'Terima kasih! Pengajuan proposal kerjasama event Anda telah kami terima. Tim manajemen event Yogya Grand Karawang akan segera meninjau dan menghubungi Anda melalui WhatsApp.');
    }
}
