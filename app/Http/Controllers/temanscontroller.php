<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Teman;

class temanscontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dta=DB::table('temans')->get();
        return view('admin.index', compact('dta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:50',
            'telpon' => 'required|string|max:20',
            ]);

             // Simpan data ke dalam tabel 'temans'
        DB::table('temans')->insert([
            'nama' => $validatedData['nama'],
            'alamat' => $validatedData['alamat'],
            'kota' => $validatedData['kota'],
            'telpon' => $validatedData['telpon'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect ke halaman index setelah data disimpan
        return redirect()->route('admin.index')->with('success', 'Data teman berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Ambil data teman berdasarkan ID
        $teman = Teman::findOrFail($id);

        // Pastikan data teman ditemukan
        if (!$teman) {
            return redirect()->route('admin.index')->with('error', 'Teman tidak ditemukan!');
    }
    return view('admin.edit', compact('teman'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teman $admin)
     {
        // Validasi input
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:50',
            'telpon' => 'required|string|max:20',
        ]);

        // Update data teman berdasarkan ID
//        $updated = DB::table('temans')
//            ->where('id', $id)
//            ->update([
//                'nama' => $validatedData['nama'],
//                'alamat' => $validatedData['alamat'],
//                'kota' => $validatedData['kota'],
//                'telpon' => $validatedData['telpon'],
//                'updated_at' => now(),
//            ]);

        // Jika data berhasil diupdate
//        if ($updated) {
//            return redirect()->route('sobat.index')->with('success', 'Data teman berhasil diperbarui!');
//        } else {
//            return redirect()->route('sobat.index')->with('error', 'Terjadi kesalahan saat memperbarui data.');
//        }

        $sobat->update($validatedData);

        return redirect()->route('admin.index')->with('success', 'Data teman berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy(Teman $admin)
    {
    // Menghapus data teman berdasarkan ID
    /*
    $deleted = DB::table('temans')->where('id', $id)->delete();

    if ($deleted) {
        return redirect()->route('sobat.index')->with('success', 'Data teman berhasil dihapus!');
    } else {
        return redirect()->route('sobat.index')->with('error', 'Terjadi kesalahan saat menghapus data.');
    }
    */

    $sobat->delete();
    return redirect()->route('admin.index')->with('success', 'Data teman berhasil dihapus!');
}
}
