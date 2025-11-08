<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner; // ganti sesuai nama model Anda (mis. MitraPkl, Company, dll)
use Illuminate\Support\Facades\DB;

class ProjectUserController extends Controller
{
    /**
     * Halaman daftar mitra PKL
     */
    public function index(Request $request)
    {
        // Pencarian sederhana opsional
        $q = $request->query('q');

        $partners = Partner::query()
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('criteria', 'like', "%{$q}%")
                      ->orWhere('major', 'like', "%{$q}%");
            })
            // Pastikan model menyediakan kolom berikut:
            // id, name, quota_total, quota_used (atau quota), criteria, major
            ->select(['id','name','quota_total','quota_used','criteria','major'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('user.project.halaman-project', compact('partners', 'q'));
    }

    /**
     * Detail satu mitra
     */
    public function show(Partner $partner)
    {
        // Hitung sisa kuota (fallback jika null)
        $remaining = max(0, (int)($partner->quota_total ?? 0) - (int)($partner->quota_used ?? 0));

        return view('user.project.detail', [
            'partner'   => $partner,
            'remaining' => $remaining
        ]);
    }

    /**
     * Ajukan PKL ke mitra tertentu
     */
    public function apply(Request $request, Partner $partner)
    {
        $remaining = max(0, (int)($partner->quota_total ?? 0) - (int)($partner->quota_used ?? 0));
        if ($remaining < 1) {
            return back()->with('error', 'Kuota mitra ini sudah habis.');
        }

        // Contoh transaksi sederhana. Silakan sesuaikan ke tabel pengajuan milik Anda.
        DB::transaction(function () use ($request, $partner) {
            // Misal simpan ke tabel applications
            DB::table('applications')->insert([
                'user_id'    => $request->user()->id,
                'partner_id' => $partner->id,
                'status'     => 'submitted',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Tambah kuota terpakai
            $partner->increment('quota_used');
        });

        return redirect()->route('user.project.index')
            ->with('success', 'Pengajuan PKL berhasil dikirim.');
    }
}

