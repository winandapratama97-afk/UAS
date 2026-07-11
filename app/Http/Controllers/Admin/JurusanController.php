<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::withCount('pendaftaranPilihan1')->orderBy('nama_jurusan')->get();

        return view('admin.jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('admin.jurusan.form', ['jurusan' => new Jurusan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Jurusan::create($data);

        return redirect()->route('admin.jurusan.index')->with('status', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('admin.jurusan.form', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $data = $this->validated($request, $jurusan->id);
        $jurusan->update($data);

        return redirect()->route('admin.jurusan.index')->with('status', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return back()->with('status', 'Jurusan berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'kode_jurusan' => ['required', 'string', 'max:10', 'unique:jurusans,kode_jurusan,'.$ignoreId],
            'nama_jurusan' => ['required', 'string', 'max:100'],
            'kuota' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'is_aktif' => ['boolean'],
        ]);
    }
}
