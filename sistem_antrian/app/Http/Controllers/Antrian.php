<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class Antrian extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'email' => 'required|email',
            'tanggal_pesan' => 'required|date',
            'kd_stand' => 'required|in:FT,LK',
        ]);

        //cek booking ganda
        $exists = DB::table('tbl_antri_stand')
            ->where('email', $request->email)
            ->where('tanggal_pesan', $request->tanggal_pesan)
            ->where('kd_stand', $request->kd_stand)
            ->exists();
        
        if ($exists) {
            return response()->json([
                'message' => 'Anda sudah melakukan booking untuk stand ini pada tanggal tersebut.'
            ], 400);
        }

        //cek kuota
        $quota = DB::table('tbl_quota_stand')
            ->where('kd_stand', $request->kd_stand)
            ->value('quota_harian');

        $count = DB::table('tbl_antri_stand')
            ->where('tanggal_pesan', $request->tanggal_pesan)
            ->where('kd_stand', $request->kd_stand)
            ->count();

        if ($count >= $quota) {
            return response()->json([
                'message' => 'Antrian penuh, pilih tanggal lain.'
            ], 400);
        }

        //simpan antrian
        $nomor_antri = $count + 1;

        DB::table('tbl_antri_stand')->insert([
            'nama' => $request->nama,
            'email' => $request->email,
            'tanggal_pesan' => $request->tanggal_pesan,
            'kd_stand' => $request->kd_stand,
            'nomor_antri' => $nomor_antri,
        ]);

        //format nomor antri
        $tanggal = date('Ymd', strtotime($request->tanggal_pesan));
        $kode = $request->kd_stand . $tanggal . str_pad($nomor_antri, 3, '0', STR_PAD_LEFT);

        //generate tiket PDF
        $standName = $request->kd_stand == 'FT' ? 'Foto' : 'Lukis';
        $pdf = Pdf::loadView('tiket', [
            'stand' => $standName,
            'kode' => $kode
        ]);

        $filename = 'tiket_' . $kode . '.pdf';
        $pdf->save(public_path('tiket/' . $filename));

        return response()->json([
            'message' => 'Booking berhasil!',
            'kode_antrian' => $kode,
            'pdf_url' => url('tiket/' . $filename)
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
