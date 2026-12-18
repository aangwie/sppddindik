<?php

namespace App\Http\Controllers;

use App\Models\KopKhusus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class KopKhususController extends Controller
{
    private function ensureAdminLembaga(): void
    {
        if (Auth::user()->role !== 'admin_lembaga') {
            abort(403, 'Menu Kop Khusus hanya untuk admin lembaga.');
        }
    }

    public function index()
    {
        $this->ensureAdminLembaga();

        $kopKhususes = KopKhusus::where('kode_lembaga', Auth::user()->kode_lembaga)
            ->latest()
            ->get();

        return view('kop_khusus.index', compact('kopKhususes'));
    }

    public function create()
    {
        $this->ensureAdminLembaga();

        return view('kop_khusus.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdminLembaga();

        $validated = $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_lembaga' => 'required|string|max:255',
            'alamat_lembaga' => 'required|string',
        ]);

        $logoPath = $request->hasFile('logo')
            ? $request->file('logo')->store('kop-khusus', 'public')
            : null;

        KopKhusus::create([
            'kode_lembaga' => Auth::user()->kode_lembaga,
            'logo' => $logoPath,
            'nama_lembaga' => $validated['nama_lembaga'],
            'alamat_lembaga' => $validated['alamat_lembaga'],
        ]);

        return redirect()->route('kop_khusus.index')->with('success', 'Kop khusus berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->ensureAdminLembaga();

        $kopKhusus = KopKhusus::where('kode_lembaga', Auth::user()->kode_lembaga)
            ->where('id', $id)
            ->firstOrFail();

        Gate::authorize('view', $kopKhusus);

        return view('kop_khusus.edit', compact('kopKhusus'));
    }

    public function update(Request $request, $id)
    {
        $this->ensureAdminLembaga();

        $kopKhusus = KopKhusus::where('kode_lembaga', Auth::user()->kode_lembaga)
            ->where('id', $id)
            ->firstOrFail();

        Gate::authorize('update', $kopKhusus);

        $validated = $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nama_lembaga' => 'required|string|max:255',
            'alamat_lembaga' => 'required|string',
        ]);

        $data = [
            'nama_lembaga' => $validated['nama_lembaga'],
            'alamat_lembaga' => $validated['alamat_lembaga'],
        ];

        if ($request->hasFile('logo')) {
            if ($kopKhusus->logo && Storage::disk('public')->exists($kopKhusus->logo)) {
                Storage::disk('public')->delete($kopKhusus->logo);
            }

            $data['logo'] = $request->file('logo')->store('kop-khusus', 'public');
        }

        $kopKhusus->update($data);

        return redirect()->route('kop_khusus.index')->with('success', 'Kop khusus berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->ensureAdminLembaga();

        $kopKhusus = KopKhusus::where('kode_lembaga', Auth::user()->kode_lembaga)
            ->where('id', $id)
            ->firstOrFail();

        Gate::authorize('delete', $kopKhusus);

        if ($kopKhusus->logo && Storage::disk('public')->exists($kopKhusus->logo)) {
            Storage::disk('public')->delete($kopKhusus->logo);
        }

        $kopKhusus->delete();

        return redirect()->route('kop_khusus.index')->with('success', 'Kop khusus berhasil dihapus.');
    }
}
