@extends('layouts.main_pq')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Update Status Pengerjaan Pesanan</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Input Produksi Baru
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
                            <th class="text-center" width="10%">ID Prod</th>
                            <th class="text-center" width="8%">Gambar</th>
                            <th>Nama Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Tgl Update</th>
                            <th class="text-center">Status Produksi</th>
                            <th class="text-center" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataProduksi as $index => $p)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center fw-bold text-success">{{ $p->no_produksi }}</td>
                            
                            <td class="text-center">
                                @if($p->pesanan->gambar)
                                    <img src="{{ asset('storage/' . $p->pesanan->gambar) }}" width="50" class="rounded border">
                                @else - @endif
                            </td>

                            <td>
                                <strong>{{ $p->pesanan->nama_pesanan }}</strong><br>
                                <small class="text-primary">{{ $p->pesanan->no_pesanan }}</small>
                            </td>

                            <td>{{ $p->pesanan->pelanggan->nama ?? 'Dihapus' }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $p->pesanan->kategori }}</span></td>
                            <td class="text-center">{{ date('d M Y', strtotime($p->tanggal_update)) }}</td>
                            
                            <td class="text-center">
                                @php
                                    $badge = 'bg-secondary';
                                    if($p->status == 'Sedang dikerjakan') $badge = 'bg-warning text-dark';
                                    if($p->status == 'Sedang cek qc') $badge = 'bg-info text-dark';
                                    if($p->status == 'Sudah selesai dikerjakan') $badge = 'bg-primary';
                                    if($p->status == 'Sudah dijemput kurir') $badge = 'bg-success';
                                @endphp
                                <span class="badge {{ $badge }}">{{ $p->status }}</span>
                            </td>

                            <td class="text-center">
                                <button class="btn btn-warning btn-sm text-white btn-edit"
                                    data-id="{{ $p->id }}"
                                    data-tgl="{{ $p->tanggal_update }}"
                                    data-status="{{ $p->status }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEdit">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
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
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-bold">Input Produksi Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('pq.pesanan.store') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="alert alert-info small py-2">
                  <i class="fas fa-info-circle me-1"></i> ID Produksi otomatis (001, 002...)
              </div>

              <div class="mb-3">
                  <label class="form-label">Pilih Pesanan (Lunas)</label>
                  <select name="pesanan_id" class="form-select" required>
                      <option value="" selected disabled>-- Pilih Pesanan Siap Produksi --</option>
                      @foreach($pesananTersedia as $p)
                          <option value="{{ $p->id }}">
                              {{ $p->no_pesanan }} - {{ $p->nama_pesanan }} ({{ $p->jumlah }} Pcs)
                          </option>
                      @endforeach
                  </select>
                  <div class="form-text">Hanya pesanan LUNAS yang muncul disini.</div>
              </div>

              <div class="mb-3">
                  <label class="form-label">Tanggal Update</label>
                  <input type="date" name="tanggal_update" class="form-control" value="{{ date('Y-m-d') }}" required>
              </div>

              <div class="mb-3">
                  <label class="form-label">Status Pengerjaan</label>
                  <select name="status" class="form-select" required>
                      <option value="Sedang dikerjakan">Sedang dikerjakan</option>
                      <option value="Sedang cek qc">Sedang cek qc</option>
                      <option value="Sudah selesai dikerjakan">Sudah selesai dikerjakan</option>
                      <option value="Sudah dijemput kurir">Sudah dijemput kurir</option>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan Data</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold">Update Status Produksi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEdit" action="" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Tanggal Update</label>
                  <input type="date" name="tanggal_update" id="edit_tgl" class="form-control" required>
              </div>

              <div class="mb-3">
                  <label class="form-label">Status Pengerjaan</label>
                  <select name="status" id="edit_status" class="form-select" required>
                      <option value="Sedang dikerjakan">Sedang dikerjakan</option>
                      <option value="Sedang cek qc">Sedang cek qc</option>
                      <option value="Sudah selesai dikerjakan">Sudah selesai dikerjakan</option>
                      <option value="Sudah dijemput kurir">Sudah dijemput kurir</option>
                  </select>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning fw-bold">Update Status</button>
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
                const tgl = this.getAttribute('data-tgl');
                const status = this.getAttribute('data-status');

                document.getElementById('edit_tgl').value = tgl;
                document.getElementById('edit_status').value = status;

                document.getElementById('formEdit').action = '/pq/status-pesanan/' + id; 
            });
        });
    });
</script>

@endsection