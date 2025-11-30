@extends('layouts.main_pemilik')  @section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Hitung Harga</h3>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalHargaDasar">
            <i class="fas fa-cog me-2"></i> Atur Harga Dasar
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="10%">No Pesanan</th> 
                            <th class="text-center" width="5%">Gbr</th>
                            <th>Nama Pesanan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-end">Total Harga</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataPesanan as $p)
                        @php
                            $jmlWarna = 0;
                            if($p->warna_1) $jmlWarna++;
                            if($p->warna_2) $jmlWarna++;
                            if($p->warna_3) $jmlWarna++;
                            if($p->warna_4) $jmlWarna++;
                            if($p->warna_5) $jmlWarna++;
                        @endphp
                        <tr>
                            <td class="text-center">{{ sprintf('%03d', $loop->iteration) }}</td>
                            <td class="fw-bold text-primary">{{ $p->no_pesanan }}</td>
                            <td class="text-center">
                                @if($p->gambar) <img src="{{ asset('storage/' . $p->gambar) }}" width="50" class="rounded border"> @else - @endif
                            </td>
                            <td>
                                <strong>{{ $p->nama_pesanan }}</strong><br>
                                <span class="text-muted small">{{ $p->pelanggan->nama ?? 'Dihapus' }}</span>
                            </td>
                            <td class="text-center">{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $p->kategori }}</span></td>
                            <td class="text-end">
                                @if($p->total_harga > 0) <span class="text-success fw-bold">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                                @else <span class="badge bg-danger">Rp 0</span> @endif
                            </td>
                            <td class="text-center">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <button class="btn btn-primary btn-sm w-100 btn-action"
                                            data-mode="hitung" data-id="{{ $p->id }}" data-nama="{{ $p->nama_pesanan }}"
                                            data-jumlah="{{ $p->jumlah }}" data-kategori="{{ $p->kategori }}"
                                            data-teknik="{{ $p->teknik_sablon }}" data-jmlwarna="{{ $jmlWarna }}"
                                            data-bs-toggle="modal" data-bs-target="#modalHitung">
                                            <i class="fas fa-calculator"></i> Hitung
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-warning btn-sm w-100 text-white btn-manual"
                                            data-id="{{ $p->id }}" data-nama="{{ $p->nama_pesanan }}" data-total="{{ $p->total_harga }}"
                                            data-bs-toggle="modal" data-bs-target="#modalManual">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHargaDasar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Setting Harga Dasar</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('pemilik.hargadasar.update') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3 border-bottom pb-2">
                  <label class="fw-bold text-primary">Bahan Baku</label>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Kids</span><input type="number" name="kategori_kids" class="form-control" value="{{ $hargaDasar->kategori_kids }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Teen</span><input type="number" name="kategori_teen" class="form-control" value="{{ $hargaDasar->kategori_teen }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Dewasa</span><input type="number" name="kategori_adult" class="form-control" value="{{ $hargaDasar->kategori_adult }}"></div>
              </div>
              <div class="mb-3">
                  <label class="fw-bold text-danger">Operasional</label>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Jasa Pegawai</span><input type="number" name="gaji_pegawai" class="form-control" value="{{ $hargaDasar->gaji_pegawai }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Tinta (Kg)</span><input type="number" name="harga_tinta" class="form-control" value="{{ $hargaDasar->harga_tinta }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Afdruk</span><input type="number" name="afdruk" class="form-control" value="{{ $hargaDasar->afdruk }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Listrik</span><input type="number" name="listrik" class="form-control" value="{{ $hargaDasar->listrik }}"></div>
                  <div class="input-group mb-1"><span class="input-group-text w-50">Flock</span><input type="number" name="flock" class="form-control" value="{{ $hargaDasar->flock }}"></div>
              </div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-dark">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHitung" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white"><h5 class="modal-title">Kalkulator Pesanan</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
      <form id="formHitungPesanan" action="" method="POST">
          @csrf @method('PUT')
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6 border-end">
                    <h6 class="fw-bold mb-3">Variabel</h6>
                    <div class="mb-2"><label class="small fw-bold">Nama</label><input type="text" id="view_nama" class="form-control form-control-sm bg-light" readonly></div>
                    <div class="row">
                        <div class="col-6 mb-2"><label class="small fw-bold">Jml</label><input type="number" id="input_jumlah" class="form-control bg-light" readonly></div>
                        <div class="col-6 mb-2"><label class="small fw-bold">Kat</label><input type="text" id="input_kategori" class="form-control bg-light" readonly></div>
                    </div>
                    <div class="mb-2"><label class="small fw-bold">Teknik</label><input type="text" id="input_teknik" class="form-control bg-light" readonly></div>
                    <div class="row">
                        <div class="col-6 mb-2"><label class="small fw-bold text-primary">Pegawai</label><input type="number" id="input_pegawai" class="form-control user-input" value="1"></div>
                        <div class="col-6 mb-2"><label class="small fw-bold text-primary">Warna</label><input type="number" id="input_warna" class="form-control user-input" value="1"></div>
                    </div>
                    <div class="mb-2"><label class="small fw-bold text-primary">Berat Tinta (Kg)</label><input type="number" id="input_berat_tinta" class="form-control user-input" value="1" step="0.1"></div>
                </div>
                <div class="col-md-6 bg-light p-3">
                    <h6 class="fw-bold mb-3">Rincian</h6>
                    <ul class="list-group small mb-3">
                        <li class="list-group-item d-flex justify-content-between"><span>Bahan</span><span fw-bold id="res_bahan">0</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Pegawai</span><span fw-bold id="res_pegawai">0</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Afdruk</span><span fw-bold id="res_afdruk">0</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Tinta</span><span fw-bold id="res_tinta">0</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Listrik</span><span fw-bold id="res_listrik">0</span></li>
                        <li class="list-group-item d-flex justify-content-between"><span>Flock</span><span fw-bold id="res_flock">0</span></li>
                    </ul>
                    <div class="alert alert-success text-center"><h3 class="fw-bold mb-0" id="display_total">Rp 0</h3></div>
                    <input type="hidden" name="total_harga" id="real_total_input">
                </div>
            </div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan Harga</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalManual" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark"><h5 class="modal-title">Edit Harga Manual</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <form id="formManualPesanan" action="" method="POST">
          @csrf @method('PUT')
          <div class="modal-body">
              <div class="mb-3"><label>Nama</label><input type="text" id="manual_nama" class="form-control bg-light" readonly></div>
              <div class="mb-3"><label class="fw-bold">Total Akhir (Rp)</label><input type="number" name="total_harga" id="manual_total" class="form-control border-warning fw-bold"></div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-warning">Update</button></div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const db = {
            kids: {{ $hargaDasar->kategori_kids }}, teen: {{ $hargaDasar->kategori_teen }}, adult: {{ $hargaDasar->kategori_adult }},
            gaji: {{ $hargaDasar->gaji_pegawai }}, tinta: {{ $hargaDasar->harga_tinta }}, afdruk: {{ $hargaDasar->afdruk }},
            listrik: {{ $hargaDasar->listrik }}, flock: {{ $hargaDasar->flock }}
        };
        const formatRp = (num) => new Intl.NumberFormat('id-ID').format(num);

        function calculateTotal() {
            let qty = parseInt(document.getElementById('input_jumlah').value)||0, 
                pegawai = parseInt(document.getElementById('input_pegawai').value)||0,
                warna = parseInt(document.getElementById('input_warna').value)||0,
                berat = parseFloat(document.getElementById('input_berat_tinta').value)||0;
            let kat = document.getElementById('input_kategori').value, tek = document.getElementById('input_teknik').value;

            let hBahan = (kat.includes('Anak')?db.kids:(kat.includes('Teen')?db.teen:db.adult)) * qty;
            let hGaji = db.gaji; 
            let hAfdruk = db.afdruk * warna;
            let hTinta = db.tinta * warna * berat;
            let hListrik = db.listrik + (qty > 10000 ? 100000 : 0);
            let hFlock = tek.includes('Flock') ? (db.flock * qty) : 0;
            
            document.getElementById('res_bahan').innerText = formatRp(hBahan);
            document.getElementById('res_pegawai').innerText = formatRp(hGaji);
            document.getElementById('res_afdruk').innerText = formatRp(hAfdruk);
            document.getElementById('res_tinta').innerText = formatRp(Math.round(hTinta));
            document.getElementById('res_listrik').innerText = formatRp(hListrik);
            document.getElementById('res_flock').innerText = formatRp(hFlock);

            let total = Math.round(hBahan + hGaji + hAfdruk + hTinta + hListrik + hFlock);
            document.getElementById('display_total').innerText = 'Rp ' + formatRp(total);
            document.getElementById('real_total_input').value = total;
        }

        document.querySelectorAll('.btn-action').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                document.getElementById('view_nama').value = this.dataset.nama;
                document.getElementById('input_jumlah').value = this.dataset.jumlah;
                document.getElementById('input_kategori').value = this.dataset.kategori;
                document.getElementById('input_teknik').value = this.dataset.teknik;
                document.getElementById('input_warna').value = this.dataset.jmlwarna;
                document.getElementById('input_pegawai').value = 5; document.getElementById('input_berat_tinta').value = 5;
                document.getElementById('formHitungPesanan').action = '/pemilik/hitung-harga/' + id;
                calculateTotal();
            });
        });

        document.querySelectorAll('.user-input').forEach(i => i.addEventListener('input', calculateTotal));

        document.querySelectorAll('.btn-manual').forEach(btn => {
            btn.addEventListener('click', function() {
                let id = this.dataset.id;
                document.getElementById('manual_nama').value = this.dataset.nama;
                document.getElementById('manual_total').value = this.dataset.total;
                document.getElementById('formManualPesanan').action = '/pemilik/hitung-harga/' + id;
            });
        });
    });
</script>
@endsection