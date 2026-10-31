<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));

        $daftar = Pelanggan::query()
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('no_telepon', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('id_pelanggan')
            ->get();

        $konfirmasi = $request->filled('hapus')
            ? Pelanggan::find((int) $request->query('hapus'))
            : null;

        return view('pelanggan.index', compact('daftar', 'cari', 'konfirmasi'));
    }

    public function create()
    {
        return view('pelanggan.form', ['pelanggan' => new Pelanggan()]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validasi($request));
        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan baru berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request, $pelanggan));
        return redirect()->route('pelanggan.index')->with('sukses', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('pelanggan.index')->with('sukses', 'Pelanggan berhasil dihapus.');
    }

    private function validasi(Request $request, ?Pelanggan $pelanggan = null): array
    {
        $request->merge(['no_telepon' => preg_replace('/[^0-9]/', '', (string) $request->input('no_telepon'))]);

        return $request->validate([
            'nama'       => 'required|min:3',
            'no_telepon' => [
                'required',
                'regex:/^08[0-9]{8,12}$/',
                Rule::unique('pelanggan', 'no_telepon')->ignore($pelanggan?->id_pelanggan, 'id_pelanggan'),
            ],
            'alamat'     => 'required|min:5',
            'catatan'    => 'nullable|string|max:500',
        ], [
            'nama.required'       => 'Nama minimal 3 karakter.',
            'nama.min'            => 'Nama minimal 3 karakter.',
            'no_telepon.required' => 'No. telepon harus diawali 08 dan berisi 10-14 digit.',
            'no_telepon.regex'    => 'No. telepon harus diawali 08 dan berisi 10-14 digit.',
            'no_telepon.unique'   => 'No. telepon sudah dipakai pelanggan lain.',
            'alamat.required'     => 'Alamat minimal 5 karakter.',
            'alamat.min'          => 'Alamat minimal 5 karakter.',
            'catatan.max'         => 'Catatan maksimal 500 karakter.',
        ]);
    }
}