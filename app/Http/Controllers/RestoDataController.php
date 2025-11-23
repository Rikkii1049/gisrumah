<?php

namespace App\Http\Controllers;

use App\Models\Resto;
use App\Models\Gambar;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RestoDataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $restos = Resto::with('gambar')->get(); // eager load images
        return view('admin', compact('restos'));
    }

    public function getAllRestos()
    {
        // Eager load images
        $restos = Resto::with('gambar')->get();

        // Transform to JSON with one main image (or multiple if needed)
        $data = $restos->map(function($r) {
            return [
                'id' => $r->id,
                'nama' => $r->nama,
                'halal' => $r->halal,
                'alamat' => $r->alamat,
                'jam' => $r->jam_buka,
                'sahur' => $r->sahur,
                'notelp' => $r->no_telp,
                'latitude' => $r->lat ? floatval($r->lat) : null,
                'longitude' => $r->lon ? floatval($r->lon) : null,
                'description' => $r->deskripsi,
                'image_url' => $r->gambar->first() ? $r->gambar->first()->nama : null

            ];
        });

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation
        $request->validate([
            'nama'       => 'required',
            'deskripsi'  => 'required',
            'lat'        => 'required',
            'lon'        => 'required',
            'alamat'     => 'required',
            'halal'      => 'required',
            'jam'        => 'required',
            'sahur'      => 'required',
            'kontak'     => 'required',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        DB::beginTransaction();
        try {

            // 1. Insert resto data + get ID
            $id = DB::table('tbl_resto')->insertGetId([
                'nama'         => $request->nama,
                'deskripsi'    => $request->deskripsi,
                'lat'          => $request->lat,
                'lon'          => $request->lon,
                'alamat'       => $request->alamat,
                'halal'        => $request->halal,
                'jam_buka'     => $request->jam,
                'sahur'        => $request->sahur,
                'no_telp'      => $request->kontak,
                'dibuat_pada'  => now(),
                'diupdate_pada'=> now(),
            ]);

            // 2. If file uploaded → store image + insert into tbl_gambar
            if ($request->hasFile('gambar')) {

                $file = $request->file('gambar');

                $filename = $file->getClientOriginalName();
                $file->move(public_path('images'), $filename);;

                DB::table('tbl_gambar')->insert([
                    'id_resto' => $id,
                    'nama'     => $filename
                ]);
            }

            DB::commit();

            return redirect()->route('admin')->with('success', 'Data saved');

        } catch (\Exception $e) {
            DB::rollBack();
            dd("ERROR: ", $e->getMessage());
        }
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id){
        $resto = Resto::findOrFail($id);

        $resto->nama = $request->nama;
        $resto->alamat = $request->alamat;
        $resto->halal = $request->halal;
        $resto->deskripsi = $request->deskripsi;
        $resto->lat = $request->lat;
        $resto->lon = $request->lon;
        $resto->jam_buka = $request->jam;
        $resto->sahur = $request->sahur;
        $resto->no_telp = $request->no_telp;

        $resto->save();

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);

            // If a record already exists, update the first one
            if ($resto->gambar->first()) {
                $resto->gambar->first()->update(['nama' => $filename]);
            } else {
                // Otherwise, create a new image record
                $resto->gambar()->create(['nama' => $filename]);
            }
        }

        return back()->with('success', 'Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        $resto = Resto::findOrFail($id);

        // if you also want to delete the image file:
        // if ($resto->gambar) {
        //     $filePath = public_path('images/' . $resto->gambar);
        //     if (file_exists($filePath)) {
        //         unlink($filePath);
        //     }
        // }

        $resto->delete();

        return redirect()->route('admin')->with('success', 'Data berhasil dihapus.');
    }

}
