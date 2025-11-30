@extends('layouts.main_pq')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Update Status Pengerjaan Sampel</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Input Sampel Baru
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
                            <th class="text-center" width="10%">ID Sampel</th>
                            <th class="text-center" width="8%">Gambar</th>
                            <th>Nama Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Tgl Update</th>
                            <th class="text-center">Status Sampel</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataSampel as $index => $s)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center fw-bold text-primary">{{ $s->no_sampel }}</td>
                            
                            <td class="text-center">
                                @if($s->pesanan->gambar)
                                    <img src="{{ asset('storage/' . $s->pesanan->gambar) }}" width="50" class="rounded border">
                                @else - @endif
                            </td>

                            <td>
                                <strong>{{ $s->pesanan->nama_pesanan }}</strong><br>
                                <small class="text-muted">{{ $s->pesanan->no_pesanan }}</small>
                            </td>

                            <td>{{ $s->pesanan->pelanggan->nama ?? 'Dihapus' }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $s->pesanan->kategori }}</span></td>
                            <td class="text-center">{{ date('d M Y', strtotime($s->tanggal_update)) }}</td>
                            
                            <td class="text-center">
                                @php
                                    $badge = 'bg-secondary';
                                    if($s->status == 'Sedang dikerjakan') $badge = 'bg-warning text-dark';
                                    if($s->status == 'Sedang cek qc') $badge = 'bg-info text-dark';
                                    if($s->status == 'Sudah selesai dikerjakan') $badge = 'bg-primary';
                                    if($s->status == 'Sudah dijemput kurir') $badge = 'bg-success';
                                @endphp
                                <span class="badge {{ $badge }}">{{ $s->status }}</span>
                            </td>

                            <td class="text-center">
                                <div class="d-grid gap-1">
                                    <button class="btn btn-warning btn-sm text-white btn-edit"
                                        data-id="{{ $s->id }}"
                                        data-tgl="{{ $s->tanggal_update }}"
                                        data-status="{{ $s->status }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ route('pq.sablon.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data sampel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm w-100">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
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

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title fw-bold">Input Pengerjaan Sampel</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('pq.sablon.store') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="alert alert-info small py-2">
                  <i class="fas fa-info-circle me-1"></i> ID Sampel otomatis (001, 002...)
              </div>

              <div class="mb-3">
                  <label class="form-label">Pilih Pesanan</label>
                  <select name="pesanan_id" class="form-select" required>
                      <option value="" selected disabled>-- Pilih Pesanan --</option>
                      @foreach($pesananTersedia as $p)
                          <option value="{{ $p->id }}">
                              {{ $p->no_pesanan }} - {{ $p->nama_pesanan }} ({{ $p->kategori }})
                          </option>
                      @endforeach
                  </select>
                  <div class="form-text">Hanya pesanan yang sudah dihitung harga yang muncul.</div>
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
        <h5 class="modal-title fw-bold">Update Status Sampel</h5>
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

                document.getElementById('formEdit').action = '/pq/status-sablon/' + id; 
            });
        });
    });
</script>

@endsection