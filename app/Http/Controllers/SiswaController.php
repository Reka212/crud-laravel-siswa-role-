<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $siswa = Siswa::when($keyword, function ($query) use ($keyword) {
                $query->where('nama', 'like', "%{$keyword}%")
                      ->orWhere('alamat', 'like', "%{$keyword}%")
                      ->orWhere('no_hp', 'like', "%{$keyword}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5)
            ->withQueryString()
            ->onEachSide(1);

        return view('siswa.index', compact('siswa', 'keyword'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(StoreSiswaRequest $request)
    {
        Siswa::create($request->validated());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil disimpan');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(UpdateSiswaRequest $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->validated());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

	   public function destroy($id)
	{
		$siswa = Siswa::findOrFail($id);
		$siswa->delete();

		return redirect()->route('siswa.index')
			->with('success', 'Data siswa berhasil dihapus');
	}
}
