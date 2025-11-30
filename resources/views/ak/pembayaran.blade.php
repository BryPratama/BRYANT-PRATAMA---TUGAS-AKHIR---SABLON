@extends('layouts.main_ak')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Status Pembayaran Pesanan</h3>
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
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="12%">No Pembayaran</th> 
                            <th class="text-center" width="8%">Gambar</th>
                            <th>Info Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-end" width="15%">Total Harga</th>
                            
                            <th class="text-center" width="10%">Metode</th>
                            
                            <th class="text-center" width="10%">Status</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataPesanan as $index => $p)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            
                            <td class="text-center fw-bold text-success">
                                {{ $p->pembayaran->no_pembayaran ?? '-' }}
                            </td>

                            <td class="text-center">
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" width="50" class="rounded border">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td>
                                <strong class="text-primary">{{ $p->no_pesanan }}</strong><br>
                                <span class="fw-bold">{{ $p->nama_pesanan }}</span><br>
                                <small class="text-muted">{{ $p->jumlah }} Pcs</small>
                            </td>

                            <td>{{ $p->pelanggan->nama ?? 'Dihapus' }}</td>

                            <td class="text-end">
                                <h6 class="fw-bold mb-0">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</h6>
                            </td>

                            <td class="text-center">
                                @if($p->pembayaran)
                                    @if($p->pembayaran->metode_bayar == 'Tunai')
                                        <span class="badge bg-success">Tunai</span>
                                    @else
                                        <span class="badge bg-primary">Transfer</span>
                                    @endif
                                    <br>
                                    <small class="text-muted" style="font-size: 10px;">
                                        {{ date('d/m/y', strtotime($p->pembayaran->tanggal_bayar)) }}
                                    </small>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($p->status_pembayaran == 'Lunas')
                                    <span class="badge bg-success" style="font-size: 11px;">LUNAS</span>
                                @else
                                    <span class="badge bg-danger" style="font-size: 11px;">BELUM LUNAS</span>
                                @endif
                            </td>

                            <td class="text-center">
                                @if($p->status_pembayaran == 'Belum Bayar')
                                    <button class="btn btn-primary btn-sm w-100 btn-bayar"
                                        data-id="{{ $p->id }}"
                                        data-nopesanan="{{ $p->no_pesanan }}"
                                        data-nama="{{ $p->nama_pesanan }}"
                                        data-harga="{{ $p->total_harga }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalBayar">
                                        <i class="fas fa-money-bill-wave me-1"></i> Input Bayar
                                    </button>
                                @else
                                    <div class="d-grid gap-1">
                                        @if($p->pembayaran)
                                            @if($p->pembayaran->bukti_bayar)
                                            <a href="{{ asset('storage/' . $p->pembayaran->bukti_bayar) }}" target="_blank" class="btn btn-outline-dark btn-sm">
                                                <i class="fas fa-eye me-1"></i> Bukti
                                            </a>
                                            @endif

                                            <button class="btn btn-warning btn-sm text-white btn-edit"
                                                data-id="{{ $p->pembayaran->id }}"
                                                data-tgl="{{ $p->pembayaran->tanggal_bayar }}"
                                                data-metode="{{ $p->pembayaran->metode_bayar }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEdit">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </button>
                                        @endif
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
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold">Input Pembayaran</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('ak.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="modal-body">
                <div class="alert alert-light border mb-3">
                    <label class="small text-muted">Pesanan yang akan dibayar:</label>
                    <h5 class="fw-bold mb-0" id="bayar_nama">...</h5>
                    <small class="text-primary fw-bold" id="bayar_nopesanan">...</small>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span>Tagihan:</span>
                        <h5 class="fw-bold text-success mb-0" id="bayar_harga">Rp 0</h5>
                    </div>
                </div>

                <input type="hidden" name="pesanan_id" id="input_pesanan_id">

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_bayar" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_bayar" class="form-select" required>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Bukti Bayar</label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*,application/pdf" required>
                    <div class="form-text">Format: JPG, PNG, PDF. Max 2MB.</div>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary fw-bold">Simpan & Lunasi</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold">Edit Data Pembayaran</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEdit" action="" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran</label>
                    <input type="date" name="tanggal_bayar" id="edit_tgl" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_bayar" id="edit_metode" class="form-select" required>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Bukti Bayar <small>(Opsional)</small></label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*,application/pdf">
                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah bukti bayar.</div>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning fw-bold">Update Data</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const btnsBayar = document.querySelectorAll('.btn-bayar');
        btnsBayar.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nopesanan = this.getAttribute('data-nopesanan');
                const nama = this.getAttribute('data-nama');
                const harga = parseInt(this.getAttribute('data-harga'));

                document.getElementById('input_pesanan_id').value = id;
                document.getElementById('bayar_nopesanan').innerText = nopesanan;
                document.getElementById('bayar_nama').innerText = nama;
                
                const formatRp = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(harga);
                document.getElementById('bayar_harga').innerText = formatRp;
            });
        });

        const btnsEdit = document.querySelectorAll('.btn-edit');
        btnsEdit.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const tgl = this.getAttribute('data-tgl');
                const metode = this.getAttribute('data-metode');

                document.getElementById('edit_tgl').value = tgl;
                document.getElementById('edit_metode').value = metode;

                document.getElementById('formEdit').action = '/ak/pembayaran/' + id; 
            });
        });
    });
</script>

@endsection