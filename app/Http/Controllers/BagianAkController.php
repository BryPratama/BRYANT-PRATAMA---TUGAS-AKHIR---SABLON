<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\HargaDasar;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class BagianAkController extends Controller
{
    public function index() {
        return view('ak.dashboard');
    }
    public function pengguna() {
        $dataUser = User::all();
        return view('ak.pengguna', compact('dataUser'));
    }
    public function storePengguna(Request $request) {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'password' => 'required|min:3',
            'role' => 'required'
        ]);

        $lastUser = User::where('role', '!=', 'pemilik')->orderBy('id', 'desc')->first();
        if ($lastUser) {
            $lastNumber = (int) $lastUser->id_pengguna; 
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $newId = sprintf("%03d", $nextNumber); 

        User::create([
            'id_pengguna' => $newId,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->username . '@sablon.com',
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'created_at' => now(), 'updated_at' => now()
        ]);
        return redirect()->back()->with('success', 'User berhasil ditambahkan!');
    }

    public function updatePengguna(Request $request, $id) {
        $user = User::find($id);
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,'.$id,
            'role' => 'required'
        ]);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->role = $request->role;
        if($request->password) { $user->password = Hash::make($request->password); }
        $user->save();
        return redirect()->back()->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroyPengguna($id) {
        $user = User::find($id);
        if(auth()->user()->id == $id) return redirect()->back()->withErrors(['Gagal hapus diri sendiri!']);
        $user->delete();
        return redirect()->back()->with('success', 'User dihapus!');
    }
    public function pelanggan() {
        $dataPelanggan = Pelanggan::all();
        return view('ak.pelanggan', compact('dataPelanggan'));
    }

    public function storePelanggan(Request $request) {
        $request->validate(['nama'=>'required', 'alamat'=>'required', 'nomor_telepon'=>'required|numeric']);
        
        $lastPelanggan = Pelanggan::orderBy('id', 'desc')->first();
        if ($lastPelanggan) {
            $lastNumber = (int) $lastPelanggan->id_pelanggan;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $newId = sprintf("%03d", $nextNumber);

        Pelanggan::create([
            'id_pelanggan' => $newId,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon
        ]);
        return redirect()->back()->with('success', 'Pelanggan ditambahkan!');
    }

    public function updatePelanggan(Request $request, $id) {
        $request->validate(['nama'=>'required', 'alamat'=>'required', 'nomor_telepon'=>'required|numeric']);
        Pelanggan::find($id)->update($request->all());
        return redirect()->back()->with('success', 'Pelanggan diupdate!');
    }

    public function destroyPelanggan($id) {
        Pelanggan::find($id)->delete();
        return redirect()->back()->with('success', 'Pelanggan dihapus!');
    }
    public function pesanan() {
        $dataPesanan = Pesanan::with('pelanggan')->orderBy('id', 'asc')->get();
        $dataPelanggan = Pelanggan::all();
        return view('ak.pesanan', compact('dataPesanan', 'dataPelanggan'));
    }

    public function storePesanan(Request $request) {
        $request->validate([
            'nama_pesanan' => 'required', 'pelanggan_id' => 'required',
            'kategori' => 'required', 'tanggal_pesan' => 'required|date',
            'tenggat_waktu' => 'required|date', 'jumlah' => 'required|numeric|min:1000|max:20000',
            'teknik_sablon' => 'required', 'gambar' => 'image|file|max:2048'
        ]);

        $prefix = now()->format('ym'); 
        $lastOrder = Pesanan::where('no_pesanan', 'like', $prefix . '%')->orderBy('no_pesanan', 'desc')->first();
        if ($lastOrder) {
            $lastSequence = (int) substr($lastOrder->no_pesanan, 4); 
            $nextSequence = $lastSequence + 1;
        } else {
            $nextSequence = 1;
        }
        $newNoPesanan = $prefix . sprintf('%02d', $nextSequence);

        $path = $request->file('gambar') ? $request->file('gambar')->store('gambar-pesanan', 'public') : null;
        
        Pesanan::create(array_merge($request->all(), ['gambar' => $path, 'no_pesanan' => $newNoPesanan]));
        return redirect()->back()->with('success', 'Pesanan dibuat!');
    }

    public function updatePesanan(Request $request, $id) {
        $pesanan = Pesanan::find($id);
        $request->validate([
            'nama_pesanan' => 'required', 'pelanggan_id' => 'required', 'kategori' => 'required',
            'jumlah' => 'required|numeric|min:1000|max:20000', 'gambar' => 'image|file|max:2048'
        ]);

        if ($request->file('gambar')) {
            if ($pesanan->gambar) Storage::delete('public/' . $pesanan->gambar);
            $pesanan->gambar = $request->file('gambar')->store('gambar-pesanan', 'public');
        }

        $pesanan->update($request->except(['gambar'])); 
        return redirect()->back()->with('success', 'Pesanan diupdate!');
    }

    public function destroyPesanan($id) {
        $p = Pesanan::find($id);
        if($p->gambar) Storage::delete('public/'.$p->gambar);
        $p->delete();
        return redirect()->back()->with('success', 'Pesanan dihapus!');
    }
    public function hitungHarga() {
        $dataPesanan = Pesanan::with('pelanggan')->orderBy('id', 'asc')->get();

        $hargaDasar = HargaDasar::first(); 
        if(!$hargaDasar) {
            $hargaDasar = HargaDasar::create([]);
        }

        return view('ak.hitung_harga', compact('dataPesanan', 'hargaDasar'));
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

        return view('ak.pembayaran', compact('dataPesanan'));
    }

    public function storePembayaran(Request $request) {
        $request->validate([
            'pesanan_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required',
            'bukti_bayar' => 'required|file|max:2048' 
        ]);
        $prefix = date('ym', strtotime($request->tanggal_bayar)); 
        $lastPayment = Pembayaran::where('no_pembayaran', 'like', $prefix . '%')
                                 ->orderBy('no_pembayaran', 'desc')
                                 ->first();
        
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

        $request->validate([
            'tanggal_bayar' => 'required|date',
            'metode_bayar' => 'required',
            'bukti_bayar' => 'nullable|file|max:2048'
        ]);

        if ($request->file('bukti_bayar')) {
            if ($pembayaran->bukti_bayar) Storage::delete('public/' . $pembayaran->bukti_bayar);
            $pembayaran->bukti_bayar = $request->file('bukti_bayar')->store('bukti-bayar', 'public');
        }

        $pembayaran->tanggal_bayar = $request->tanggal_bayar;
        $pembayaran->metode_bayar = $request->metode_bayar;
        $pembayaran->save();

        return redirect()->back()->with('success', 'Data pembayaran diperbarui!');
    }
    public function laporan() { return "Halaman Laporan"; }
}