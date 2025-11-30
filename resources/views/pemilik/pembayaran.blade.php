@extends('layouts.main_pemilik')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Status Pembayaran</h3>
    </div>

    @if(session('success')) <div class="alert alert-success fade show">{{ session('success') }} <button class="btn-close" data-bs-dismiss="alert"></button></div> @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>No Pembayaran</th> <th>Gambar</th> <th>Info</th> <th>Pelanggan</th> <th>Total</th> <th>Metode</th> <th>Status</th> <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataPesanan as $p)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center fw-bold text-success">{{ $p->pembayaran->no_pembayaran ?? '-' }}</td>
                            <td class="text-center">@if($p->gambar) <img src="{{ asset('storage/'.$p->gambar) }}" width="50"> @else - @endif</td>
                            <td><strong class="text-primary">{{ $p->no_pesanan }}</strong><br>{{ $p->nama_pesanan }}</td>
                            <td>{{ $p->pelanggan->nama ?? 'Hapus' }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($p->pembayaran) 
                                    <span class="badge {{ $p->pembayaran->metode_bayar=='Tunai'?'bg-success':'bg-primary' }}">{{ $p->pembayaran->metode_bayar }}</span>
                                @else - @endif
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $p->status_pembayaran=='Lunas'?'bg-success':'bg-danger' }}">{{ $p->status_pembayaran }}</span>
                            </td>
                            <td class="text-center">
                                @if($p->status_pembayaran == 'Belum Bayar')
                                    <button class="btn btn-primary btn-sm w-100 btn-bayar"
                                        data-id="{{ $p->id }}" data-nopesanan="{{ $p->no_pesanan }}"
                                        data-nama="{{ $p->nama_pesanan }}" data-harga="{{ $p->total_harga }}"
                                        data-bs-toggle="modal" data-bs-target="#modalBayar">
                                        Input Bayar
                                    </button>
                                @else
                                    <div class="d-grid gap-1">
                                        @if($p->pembayaran && $p->pembayaran->bukti_bayar)
                                            <a href="{{ asset('storage/'.$p->pembayaran->bukti_bayar) }}" target="_blank" class="btn btn-dark btn-sm">Bukti</a>
                                        @endif
                                        <button class="btn btn-warning btn-sm text-white btn-edit"
                                            data-id="{{ $p->pembayaran->id }}" data-tgl="{{ $p->pembayaran->tanggal_bayar }}"
                                            data-metode="{{ $p->pembayaran->metode_bayar }}"
                                            data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white"><h5 class="modal-title">Input Pembayaran</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form action="{{ route('pemilik.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
          @csrf <div class="modal-body">
              <div class="alert alert-light border"><h5 class="fw-bold mb-0" id="bayar_nama">...</h5><span class="text-success fw-bold" id="bayar_harga">Rp 0</span></div>
              <input type="hidden" name="pesanan_id" id="input_pesanan_id">
              <div class="mb-2"><label>Tanggal</label><input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required></div>
              <div class="mb-2"><label>Metode</label><select name="metode_bayar" class="form-select"><option>Transfer Bank</option><option>Tunai</option></select></div>
              <div class="mb-2"><label>Bukti</label><input type="file" name="bukti_bayar" class="form-control" required></div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning"><h5 class="modal-title">Edit Pembayaran</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="formEdit" action="" method="POST" enctype="multipart/form-data">
          @csrf @method('PUT')
          <div class="modal-body">
              <div class="mb-2"><label>Tanggal</label><input type="date" name="tanggal_bayar" id="edit_tgl" class="form-control" required></div>
              <div class="mb-2"><label>Metode</label><select name="metode_bayar" id="edit_metode" class="form-select"><option>Transfer Bank</option><option>Tunai</option></select></div>
              <div class="mb-2"><label>Ganti Bukti</label><input type="file" name="bukti_bayar" class="form-control"></div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-warning">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.btn-bayar').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('input_pesanan_id').value = this.dataset.id;
                document.getElementById('bayar_nama').innerText = this.dataset.nama;
                document.getElementById('bayar_harga').innerText = new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', minimumFractionDigits:0}).format(this.dataset.harga);
            });
        });
        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_tgl').value = this.dataset.tgl;
                document.getElementById('edit_metode').value = this.dataset.metode;
                document.getElementById('formEdit').action = '/pemilik/pembayaran/' + this.dataset.id;
            });
        });
    });
</script>
@endsection