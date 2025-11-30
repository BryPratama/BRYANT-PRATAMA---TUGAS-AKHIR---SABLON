<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan; 
use App\Models\HargaDasar; 
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Storage;

class PemilikController extends Controller
{
    public function index() {
        return view('pemilik.dashboard');
    }

    public function hitungHarga() {
        $dataPesanan = Pesanan::with('pelanggan')->orderBy('id', 'asc')->get();

        $hargaDasar = HargaDasar::first(); 
        if(!$hargaDasar) {
            $hargaDasar = HargaDasar::create([]);
        }

        return view('pemilik.hitung_harga', compact('dataPesanan', 'hargaDasar'));
    }

    public function updateHargaDasar(Request $request) {
        $harga = HargaDasar::first();
        $harga->update([
            'kategori_kids' => $request->kategori_kids,
            'kategori_teen' => $request->kategori_teen,
            'kategori_adult' => $request->kategori_adult,
            'listrik' => $request->listrik,
            'afdruk' => $request->afdruk,
            'flock' => $request->flock,
            'harga_tinta' => $request->harga_tinta,
            'gaji_pegawai' => $request->gaji_pegawai,
        ]);
        return redirect()->back()->with('success', 'Settingan Harga Dasar Berhasil Disimpan!');
    }

    public function updateHargaPesanan(Request $request, $id) {
        $pesanan = Pesanan::find($id);
        $request->validate(['total_harga' => 'required|numeric|min:0']);
        $pesanan->total_harga = $request->total_harga;
        $pesanan->save();
        return redirect()->back()->with('success', 'Harga Pesanan Berhasil Disimpan!');
    }

    public function pembayaran() {
        $dataPesanan = Pesanan::with(['pelanggan', 'pembayaran'])
                        ->where('total_harga', '>', 0) 
                        ->orderBy('id', 'asc') 
                        ->get();

        return view('pemilik.pembayaran', compact('dataPesanan'));
    }

    public function storePembayaran(Request $request) {
        $request->validate([
            'pesanan_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required',
            'bukti_bayar' => 'required|file|max:2048' 
        ]);

        $prefix = date('ym', strtotime($request->tanggal_bayar)); 
        $lastPayment = Pembayaran::where('no_pembayaran', 'like', $prefix . '%')->orderBy('no_pembayaran', 'desc')->first();
        if ($lastPayment) {
            $lastSeq = (int) substr($lastPayment->no_pembayaran, 4);
            $nextSeq = $lastSeq + 1;
        } else {
            $nextSeq = 1;
        }
        $newNoBayar = $prefix . sprintf('%02d', $nextSeq);

        $pathBukti = null;
        if ($request->file('bukti_bayar')) {
            $pathBukti = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        Pembayaran::create([
            'no_pembayaran' => $newNoBayar,
            'pesanan_id' => $request->pesanan_id,
            'tanggal_bayar' => $request->tanggal_bayar,
            'metode_bayar' => $request->metode_bayar,
            'bukti_bayar' => $pathBukti
        ]);

        $pesanan = Pesanan::find($request->pesanan_id);
        $pesanan->status_pembayaran = 'Lunas';
        $pesanan->save();

        return redirect()->back()->with('success', 'Pembayaran berhasil! No Transaksi: ' . $newNoBayar);
    }

    public function updatePembayaran(Request $request, $id) {
        $pembayaran = Pembayaran::find($id);
        $request->validate(['tanggal_bayar' => 'required|date', 'metode_bayar' => 'required', 'bukti_bayar' => 'nullable|file|max:2048']);

        if ($request->file('bukti_bayar')) {
            if ($pembayaran->bukti_bayar) Storage::delete('public/' . $pembayaran->bukti_bayar);
            $pembayaran->bukti_bayar = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        $pembayaran->tanggal_bayar = $request->tanggal_bayar;
        $pembayaran->metode_bayar = $request->metode_bayar;
        $pembayaran->save();

        return redirect()->back()->with('success', 'Data pembayaran diperbarui!');
    }

    public function laporan() { return "Halaman Laporan (Pemilik)"; }
}