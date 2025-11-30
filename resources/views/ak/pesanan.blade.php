@extends('layouts.main_ak')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Kelola Data Pesanan</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Buat Pesanan Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%">No Pesanan</th> <th width="10%">Gambar</th>
                            <th>Info Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Waktu</th>
                            <th width="20%">Detail Sablon</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataPesanan as $index => $p)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center fw-bold text-primary">{{ $p->no_pesanan }}</td>
                            
                            <td class="text-center">
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" width="80" class="rounded border" alt="Desain">
                                @else
                                    <span class="text-muted small fst-italic">No Image</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $p->nama_pesanan }}</strong><br>
                                <span class="badge bg-info text-dark">{{ $p->kategori }}</span>
                            </td>
                            <td>
                                {{ $p->pelanggan->nama ?? 'Pelanggan Terhapus' }}
                            </td>
                            <td>
                                <small>Pesan: {{ date('d M Y', strtotime($p->tanggal_pesan)) }}</small><br>
                                <small class="text-danger fw-bold">Deadline: {{ date('d M Y', strtotime($p->tenggat_waktu)) }}</small>
                            </td>
                            <td>
                                <ul class="mb-0 small ps-3">
                                    <li>Jml: <strong>{{ number_format($p->jumlah, 0, ',', '.') }} Pcs</strong></li>
                                    <li>Teknik: <span class="badge bg-secondary">{{ $p->teknik_sablon }}</span></li>
                                    
                                    <hr class="my-1">
                                    <span class="fw-bold" style="font-size: 11px;">DAFTAR WARNA:</span>
                                    @if($p->warna_1) <li>1. {{ $p->warna_1 }}</li> @endif
                                    @if($p->warna_2) <li>2. {{ $p->warna_2 }}</li> @endif
                                    @if($p->warna_3) <li>3. {{ $p->warna_3 }}</li> @endif
                                    @if($p->warna_4) <li>4. {{ $p->warna_4 }}</li> @endif
                                    @if($p->warna_5) <li>5. {{ $p->warna_5 }}</li> @endif
                                </ul>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning text-white mb-1 w-100 btn-edit"
                                    data-id="{{ $p->id }}"
                                    data-nama="{{ $p->nama_pesanan }}"
                                    data-kategori="{{ $p->kategori }}"
                                    data-pelanggan="{{ $p->pelanggan_id }}"
                                    data-tglpesan="{{ $p->tanggal_pesan }}"
                                    data-tenggat="{{ $p->tenggat_waktu }}"
                                    data-jumlah="{{ $p->jumlah }}"
                                    data-teknik="{{ $p->teknik_sablon }}"
                                    data-w1="{{ $p->warna_1 }}"
                                    data-w2="{{ $p->warna_2 }}"
                                    data-w3="{{ $p->warna_3 }}"
                                    data-w4="{{ $p->warna_4 }}"
                                    data-w5="{{ $p->warna_5 }}"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="{{ route('ak.pesanan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger w-100"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Buat Pesanan Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('ak.pesanan.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
            <div class="alert alert-info py-2 small mb-3">
                <i class="fas fa-info-circle me-1"></i> No Pesanan akan dibuat otomatis (Format: Tahun-Bulan-Urutan, cth: 251101)
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Pesanan</label>
                        <input type="text" name="nama_pesanan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Desain Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Pesanan</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Baju Anak">Baju Anak</option>
                            <option value="Baju Teen/Perempuan">Baju Teen/Perempuan</option>
                            <option value="Baju Men/Dewasa">Baju Men/Dewasa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Pelanggan</label>
                        <select name="pelanggan_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Pelanggan --</option>
                            @foreach($dataPelanggan as $pl)
                                <option value="{{ $pl->id }}">{{ $pl->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Tgl Pesan</label>
                            <input type="date" name="tanggal_pesan" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-danger">Tenggat Waktu</label>
                            <input type="date" name="tenggat_waktu" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Jumlah (Pcs)</label>
                            <input type="number" name="jumlah" class="form-control" placeholder="Min: 1000" min="1000" max="20000" required>
                            <div class="form-text text-muted">Range: 1.000 - 20.000 Pcs</div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Teknik Sablon</label>
                            <select name="teknik_sablon" class="form-select" required>
                                <option value="Flock">Flock</option>
                                <option value="Tidak Flock">Tidak Flock</option>
                            </select>
                        </div>
                    </div>
                    
                    <label class="form-label fw-bold">Rincian Warna (Max 5)</label>
                    <div class="p-2 border rounded bg-light">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W1</span>
                            <input type="text" name="warna_1" class="form-control" placeholder="Warna Utama" required>
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W2</span>
                            <input type="text" name="warna_2" class="form-control" placeholder="Opsional">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W3</span>
                            <input type="text" name="warna_3" class="form-control" placeholder="Opsional">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W4</span>
                            <input type="text" name="warna_4" class="form-control" placeholder="Opsional">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W5</span>
                            <input type="text" name="warna_5" class="form-control" placeholder="Opsional">
                        </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Data Pesanan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEdit" action="" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Pesanan</label>
                        <input type="text" name="nama_pesanan" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Gambar <small>(Kosongkan jika tetap)</small></label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Pesanan</label>
                        <select name="kategori" id="edit_kategori" class="form-select" required>
                            <option value="Baju Anak">Baju Anak</option>
                            <option value="Baju Teen/Perempuan">Baju Teen/Perempuan</option>
                            <option value="Baju Men/Dewasa">Baju Men/Dewasa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" id="edit_pelanggan" class="form-select" required>
                            @foreach($dataPelanggan as $pl)
                                <option value="{{ $pl->id }}">{{ $pl->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Tgl Pesan</label>
                            <input type="date" name="tanggal_pesan" id="edit_tglpesan" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label text-danger">Tenggat Waktu</label>
                            <input type="date" name="tenggat_waktu" id="edit_tenggat" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Jumlah (Pcs)</label>
                            <input type="number" name="jumlah" id="edit_jumlah" class="form-control" min="1000" max="20000" required>
                            <div class="form-text text-muted">Range: 1.000 - 20.000 Pcs</div>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Teknik Sablon</label>
                            <select name="teknik_sablon" id="edit_teknik" class="form-select" required>
                                <option value="Flock">Flock</option>
                                <option value="Tidak Flock">Tidak Flock</option>
                            </select>
                        </div>
                    </div>
                    
                    <label class="form-label fw-bold">Rincian Warna</label>
                    <div class="p-2 border rounded bg-light">
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W1</span>
                            <input type="text" name="warna_1" id="edit_w1" class="form-control" required>
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W2</span>
                            <input type="text" name="warna_2" id="edit_w2" class="form-control">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W3</span>
                            <input type="text" name="warna_3" id="edit_w3" class="form-control">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W4</span>
                            <input type="text" name="warna_4" id="edit_w4" class="form-control">
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text">W5</span>
                            <input type="text" name="warna_5" id="edit_w5" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning">Update Pesanan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editButtons = document.querySelectorAll('.btn-edit');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_kategori').value = this.getAttribute('data-kategori');
                document.getElementById('edit_pelanggan').value = this.getAttribute('data-pelanggan');
                document.getElementById('edit_tglpesan').value = this.getAttribute('data-tglpesan');
                document.getElementById('edit_tenggat').value = this.getAttribute('data-tenggat');
                document.getElementById('edit_jumlah').value = this.getAttribute('data-jumlah');
                document.getElementById('edit_teknik').value = this.getAttribute('data-teknik');
                
                document.getElementById('edit_w1').value = this.getAttribute('data-w1');
                document.getElementById('edit_w2').value = this.getAttribute('data-w2');
                document.getElementById('edit_w3').value = this.getAttribute('data-w3');
                document.getElementById('edit_w4').value = this.getAttribute('data-w4');
                document.getElementById('edit_w5').value = this.getAttribute('data-w5');

                const form = document.getElementById('formEdit');
                form.action = '/ak/pesanan/' + id; 
            });
        });
    });
</script>

@endsection