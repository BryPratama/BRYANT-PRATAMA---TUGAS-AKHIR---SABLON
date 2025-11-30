@extends('layouts.main_ak')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Kelola Data Pelanggan</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah Pelanggan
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
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%">ID</th> <th>Nama Pelanggan</th>
                        <th width="35%">Alamat Lengkap</th>
                        <th>Nomor Telepon</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataPelanggan as $index => $p)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $p->id_pelanggan }}</td> <td class="fw-bold">{{ $p->nama }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>
                            <i class="fas fa-phone-alt text-muted small me-1"></i> 
                            {{ $p->nomor_telepon }}
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning text-white me-1 btn-edit"
                                    data-id="{{ $p->id }}"
                                    data-idpel="{{ $p->id_pelanggan }}"
                                    data-nama="{{ $p->nama }}"
                                    data-alamat="{{ $p->alamat }}"
                                    data-telepon="{{ $p->nomor_telepon }}"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modalEdit">
                                <i class="fas fa-edit"></i>
                            </button>

                            <form action="{{ route('ak.pelanggan.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Pelanggan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('ak.pelanggan.store') }}" method="POST">
          @csrf
          <div class="modal-body">
                <div class="alert alert-info py-2 small mb-3">
                    <i class="fas fa-info-circle me-1"></i> ID Pelanggan akan dibuat otomatis (Contoh: 001)
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="number" name="nomor_telepon" class="form-control" placeholder="08xxxx..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" placeholder="Masukan alamat lengkap..." required></textarea>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Edit Data Pelanggan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="formEdit" action="" method="POST">
          @csrf
          @method('PUT')
          
          <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">ID Pelanggan</label>
                    <input type="text" id="edit_idpel" class="form-control bg-light" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="number" name="nomor_telepon" id="edit_telepon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" id="edit_alamat" class="form-control" rows="3" required></textarea>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning">Update Data</button>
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
                const idpel = this.getAttribute('data-idpel');
                const nama = this.getAttribute('data-nama');
                const alamat = this.getAttribute('data-alamat');
                const telepon = this.getAttribute('data-telepon');

                document.getElementById('edit_idpel').value = idpel;
                document.getElementById('edit_nama').value = nama;
                document.getElementById('edit_alamat').value = alamat;
                document.getElementById('edit_telepon').value = telepon;

                const form = document.getElementById('formEdit');
                form.action = '/ak/pelanggan/' + id; 
            });
        });
    });
</script>

@endsection