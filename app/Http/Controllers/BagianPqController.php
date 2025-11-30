<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Sampel;
use App\Models\Produksi;

class BagianPqController extends Controller
{
    public function index() {
        return view('pq.dashboard');
    }
    public function statusSablon() {
        $dataSampel = Sampel::with('pesanan.pelanggan')->orderBy('id', 'asc')->get();
        $pesananTersedia = Pesanan::where('total_harga', '>', 0)
                            ->whereDoesntHave('sampel') 
                            ->orderBy('id', 'desc')
                            ->get();

        return view('pq.status_sablon', compact('dataSampel', 'pesananTersedia'));
    }

    public function storeSampel(Request $request) {
        $request->validate([
            'pesanan_id' => 'required',
            'tanggal_update' => 'required|date',
            'status' => 'required'
        ]);
        $lastSampel = Sampel::orderBy('id', 'desc')->first();
        if ($lastSampel) {
            $lastNo = (int) $lastSampel->no_sampel;
            $nextNo = $lastNo + 1;
        } else {
            $nextNo = 1;
        }
        $newId = sprintf("%03d", $nextNo);

        Sampel::create([
            'no_sampel' => $newId,
            'pesanan_id' => $request->pesanan_id,
            'tanggal_update' => $request->tanggal_update,
            'status' => $request->status
        ]);
        $pesanan = Pesanan::find($request->pesanan_id);
        $pesanan->status_sampel = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status Sampel berhasil dibuat dengan ID: ' . $newId);
    }

    public function updateSampel(Request $request, $id) {
        $sampel = Sampel::find($id);
        
        $request->validate([
            'tanggal_update' => 'required|date',
            'status' => 'required'
        ]);

        $sampel->update([
            'tanggal_update' => $request->tanggal_update,
            'status' => $request->status
        ]);
        $pesanan = Pesanan::find($sampel->pesanan_id);
        $pesanan->status_sampel = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status Sampel diperbarui!');
    }

    public function destroySampel($id) {
        $sampel = Sampel::find($id);
        $pesanan = Pesanan::find($sampel->pesanan_id);
        if($pesanan) {
            $pesanan->status_sampel = 'Menunggu';
            $pesanan->save();
        }

        $sampel->delete();

        return redirect()->back()->with('success', 'Data sampel berhasil dihapus & status direset!');
    }

    public function statusPesanan() {
        $dataProduksi = Produksi::with('pesanan.pelanggan')->orderBy('id', 'asc')->get();
        $pesananTersedia = Pesanan::where('status_pembayaran', 'Lunas')
                            ->whereDoesntHave('produksi') 
                            ->orderBy('id', 'desc')
                            ->get();

        return view('pq.status_pesanan', compact('dataProduksi', 'pesananTersedia'));
    }

    public function storeProduksi(Request $request) {
        $request->validate([
            'pesanan_id' => 'required',
            'tanggal_update' => 'required|date',
            'status' => 'required'
        ]);
        $lastProd = Produksi::orderBy('id', 'desc')->first();
        if ($lastProd) {
            $lastNo = (int) $lastProd->no_produksi;
            $nextNo = $lastNo + 1;
        } else {
            $nextNo = 1;
        }
        $newId = sprintf("%03d", $nextNo);

        Produksi::create([
            'no_produksi' => $newId,
            'pesanan_id' => $request->pesanan_id,
            'tanggal_update' => $request->tanggal_update,
            'status' => $request->status
        ]);
        $pesanan = Pesanan::find($request->pesanan_id);
        $pesanan->status_produksi = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status Produksi dimulai dengan ID: ' . $newId);
    }

    public function updateProduksi(Request $request, $id) {
        $produksi = Produksi::find($id);
        
        $request->validate([
            'tanggal_update' => 'required|date',
            'status' => 'required'
        ]);

        $produksi->update([
            'tanggal_update' => $request->tanggal_update,
            'status' => $request->status
        ]);
        $pesanan = Pesanan::find($produksi->pesanan_id);
        $pesanan->status_produksi = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status Produksi diperbarui!');
    }
}