@extends('layouts.main_ak')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Kelola Data Pengguna</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-2"></i> Tambah User Baru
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
                        <th>ID Pengguna</th> 
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataUser as $index => $user)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $user->id_pengguna }}</td>
                        <td>{{ $user->name }}</td>
                        <td><span class="badge bg-secondary">{{ $user->username }}</span></td>
                        <td>
                            @if($user->role == 'ak') <span class="badge bg-primary">BAGIAN AK</span>
                            @elseif($user->role == 'pemilik') <span class="badge bg-warning text-dark">PEMILIK</span>
                            @elseif($user->role == 'pq') <span class="badge bg-success">BAGIAN PQ</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($user->role != 'pemilik')
                                <button class="btn btn-sm btn-warning text-white me-1 btn-edit"
                                        data-id="{{ $user->id }}"
                                        data-idpengguna="{{ $user->id_pengguna }}" 
                                        data-name="{{ $user->name }}"
                                        data-username="{{ $user->username }}"
                                        data-role="{{ $user->role }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('ak.pengguna.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small"><i class="fas fa-lock"></i> Protected</span>
                            @endif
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
        <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('ak.pengguna.store') }}" method="POST">
          @csrf
          <div class="modal-body">
                <div class="alert alert-info py-2 small">
                    <i class="fas fa-info-circle me-1"></i> ID Pengguna akan dibuat otomatis (Contoh: PEG-003)
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select" name="role" required>
                        <option value="" selected disabled>-- Pilih Role --</option>
                        <option value="ak">Bagian AK (Admin)</option>
                        <option value="pq">Bagian PQ (Produksi)</option>
                    </select>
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
        <h5 class="modal-title fw-bold">Edit Data Pengguna</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="formEdit" action="" method="POST">
          @csrf
          @method('PUT') 
          
          <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">ID Pengguna</label>
                    <input type="text" name="id_pengguna" id="edit_idpengguna" class="form-control bg-light" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                    <input type="text" name="password" class="form-control" placeholder="Isi jika ingin ganti password">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select class="form-select" name="role" id="edit_role" required>
                        <option value="ak">Bagian AK (Admin)</option>
                        <option value="pq">Bagian PQ (Produksi)</option>
                    </select>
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
                const idpengguna = this.getAttribute('data-idpengguna');
                const name = this.getAttribute('data-name');
                const username = this.getAttribute('data-username');
                const role = this.getAttribute('data-role');

                document.getElementById('edit_idpengguna').value = idpengguna;
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_username').value = username;
                document.getElementById('edit_role').value = role;

                const form = document.getElementById('formEdit');
                form.action = '/ak/pengguna/' + id; 
            });
        });
    });
</script>

@endsection