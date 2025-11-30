@extends('layouts.main_ak')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-secondary">Hitung Harga Pesanan</h3>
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
                                @if($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" width="50" class="rounded border">
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <strong>{{ $p->nama_pesanan }}</strong><br>
                                <small class="text-muted">{{ $p->pelanggan->nama ?? 'Pelanggan Hapus' }}</small>
                            </td>
                            <td class="text-center">{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $p->kategori }}</span></td>
                            <td class="text-end">
                                @if($p->total_harga > 0)
                                    <span class="text-success fw-bold">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                                @else
                                    <span class="badge bg-danger">Rp 0</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <button class="btn btn-primary btn-sm w-100 btn-action"
                                            data-mode="hitung"
                                            data-id="{{ $p->id }}"
                                            data-nama="{{ $p->nama_pesanan }}"
                                            data-jumlah="{{ $p->jumlah }}"
                                            data-kategori="{{ $p->kategori }}"
                                            data-teknik="{{ $p->teknik_sablon }}"
                                            data-jmlwarna="{{ $jmlWarna }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalHitung">
                                            <i class="fas fa-calculator"></i> Hitung
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-warning btn-sm w-100 text-white btn-manual"
                                            data-id="{{ $p->id }}"
                                            data-nama="{{ $p->nama_pesanan }}"
                                            data-total="{{ $p->total_harga }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalManual">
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
        <h5 class="modal-title fw-bold">Setting Harga Dasar (Database)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('ak.hargadasar.update') }}" method="POST">
          @csrf
          <div class="modal-body">
              <div class="mb-3 border-bottom pb-2">
                  <label class="fw-bold text-primary">Harga Bahan (Per Pcs)</label>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Kategori Kids</span>
                      <input type="number" name="kategori_kids" class="form-control" value="{{ $hargaDasar->kategori_kids }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Kategori Teen</span>
                      <input type="number" name="kategori_teen" class="form-control" value="{{ $hargaDasar->kategori_teen }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Kategori Dewasa</span>
                      <input type="number" name="kategori_adult" class="form-control" value="{{ $hargaDasar->kategori_adult }}">
                  </div>
              </div>

              <div class="mb-3">
                  <label class="fw-bold text-danger">Biaya Produksi</label>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Jasa Pegawai</span>
                      <input type="number" name="gaji_pegawai" class="form-control" value="{{ $hargaDasar->gaji_pegawai }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Harga Tinta (Per Kg)</span>
                      <input type="number" name="harga_tinta" class="form-control" value="{{ $hargaDasar->harga_tinta }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Afdruk (Per Screen)</span>
                      <input type="number" name="afdruk" class="form-control" value="{{ $hargaDasar->afdruk }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Listrik (Dasar)</span>
                      <input type="number" name="listrik" class="form-control" value="{{ $hargaDasar->listrik }}">
                  </div>
                  <div class="input-group mb-2">
                      <span class="input-group-text w-50">Flock (Per Pcs)</span>
                      <input type="number" name="flock" class="form-control" value="{{ $hargaDasar->flock }}">
                  </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-dark">Simpan Database</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalHitung" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-bold">Kalkulator Pesanan (Sistem)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="formHitungPesanan" action="" method="POST">
          @csrf
          @method('PUT')
          
          <div class="modal-body">
            <div class="row">
                <div class="col-md-6 border-end">
                    <h6 class="fw-bold mb-3 text-secondary">Variabel Produksi</h6>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pesanan</label>
                        <input type="text" id="view_nama" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Jumlah Pesanan</label>
                            <input type="number" id="input_jumlah" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">Kategori (Locked)</label>
                            <input type="text" id="input_kategori" class="form-control bg-light" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Teknik Sablon (Locked)</label>
                        <input type="text" id="input_teknik" class="form-control bg-light" readonly>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-primary">Jml Pegawai</label>
                            <input type="number" id="input_pegawai" class="form-control user-input" value="1" min="1">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-primary">Jml Warna/Screen</label>
                            <input type="number" id="input_warna" class="form-control user-input" value="1" min="1">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">Berat Tinta Per Warna (Kg)</label>
                        <input type="number" id="input_berat_tinta" class="form-control user-input" value="1" step="0.1" min="0">
                        <div class="form-text" style="font-size: 11px;">Input berat tinta per 1 warna dalam Kg</div>
                    </div>
                </div>

                <div class="col-md-6 bg-light p-3">
                    <h6 class="fw-bold mb-3 text-secondary">Rincian Biaya</h6>
                    
                    <ul class="list-group list-group-flush small mb-3 bg-transparent">
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Bahan Baku</span>
                            <span class="fw-bold" id="res_bahan">0</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Biaya Pegawai</span>
                            <span class="fw-bold" id="res_pegawai">0</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Afdruk</span>
                            <span class="fw-bold" id="res_afdruk">0</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Tinta</span>
                            <span class="fw-bold" id="res_tinta">0</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Listrik</span>
                            <span class="fw-bold" id="res_listrik">0</span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Flock</span>
                            <span class="fw-bold" id="res_flock">0</span>
                        </li>
                    </ul>

                    <div class="alert alert-success text-center">
                        <small>Total Harga Kalkulasi:</small>
                        <h3 class="fw-bold mb-0" id="display_total">Rp 0</h3>
                    </div>

                    <input type="hidden" name="total_harga" id="real_total_input">
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="submit" class="btn btn-success fw-bold">Simpan Harga Ini</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalManual" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold">Edit Harga Manual (Nego)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <form id="formManualPesanan" action="" method="POST">
          @csrf
          @method('PUT')
          
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label">Nama Pesanan</label>
                  <input type="text" id="manual_nama" class="form-control bg-light" readonly>
              </div>
              
              <div class="mb-3">
                  <label class="form-label fw-bold">Total Harga Akhir (Rp)</label>
                  <input type="number" name="total_harga" id="manual_total" class="form-control form-control-lg border-warning fw-bold" placeholder="Masukan harga deal...">
                  <div class="form-text">Masukkan angka harga final</div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning fw-bold">Update Harga</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const db = {
            kids: {{ $hargaDasar->kategori_kids }},
            teen: {{ $hargaDasar->kategori_teen }},
            adult: {{ $hargaDasar->kategori_adult }},
            gaji: {{ $hargaDasar->gaji_pegawai }},
            tinta: {{ $hargaDasar->harga_tinta }},
            afdruk: {{ $hargaDasar->afdruk }},
            listrik: {{ $hargaDasar->listrik }},
            flock: {{ $hargaDasar->flock }}
        };

        const inputJumlah = document.getElementById('input_jumlah');
        const inputKategori = document.getElementById('input_kategori');
        const inputTeknik = document.getElementById('input_teknik');
        const inputPegawai = document.getElementById('input_pegawai');
        const inputWarna = document.getElementById('input_warna');
        const inputBeratTinta = document.getElementById('input_berat_tinta');
        
        const displayTotal = document.getElementById('display_total');
        const realTotalInput = document.getElementById('real_total_input');
        const formatRp = (num) => new Intl.NumberFormat('id-ID').format(num);

        function calculateTotal() {
            let qty = parseInt(inputJumlah.value) || 0;
            let pegawai = parseInt(inputPegawai.value) || 0;
            let warna = parseInt(inputWarna.value) || 0;
            let beratTinta = parseFloat(inputBeratTinta.value) || 0;
            let katVal = inputKategori.value; 
            let tekVal = inputTeknik.value;   

            let hargaKat = 0;
            if (katVal.includes('Anak') || katVal.includes('Kids')) hargaKat = db.kids;
            else if (katVal.includes('Teen')) hargaKat = db.teen;
            else hargaKat = db.adult;
            
            let totalBahan = hargaKat * qty;
            document.getElementById('res_bahan').innerText = formatRp(totalBahan);

            let totalPegawai = db.gaji; 
            document.getElementById('res_pegawai').innerText = formatRp(totalPegawai);

            let totalAfdruk = db.afdruk * warna;
            document.getElementById('res_afdruk').innerText = formatRp(totalAfdruk);

            let totalTinta = db.tinta * warna * beratTinta;
            document.getElementById('res_tinta').innerText = formatRp(Math.round(totalTinta));

            let totalListrik = db.listrik;
            if (qty > 10000) totalListrik += 100000;
            document.getElementById('res_listrik').innerText = formatRp(totalListrik);

            let totalFlock = 0;
            if (tekVal.includes('Tidak')) { 
                totalFlock = 0;
            } else if (tekVal.includes('Flock')) {
                totalFlock = db.flock * qty;
            }
            document.getElementById('res_flock').innerText = formatRp(totalFlock);

            let grandTotal = totalBahan + totalPegawai + totalAfdruk + totalTinta + totalListrik + totalFlock;
            
            displayTotal.innerText = 'Rp ' + formatRp(grandTotal);
            realTotalInput.value = grandTotal;
        }

        const btnsHitung = document.querySelectorAll('.btn-action');
        btnsHitung.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const jumlah = this.getAttribute('data-jumlah');
                const kategori = this.getAttribute('data-kategori');
                const teknik = this.getAttribute('data-teknik');
                const warnaDefault = this.getAttribute('data-jmlwarna');

                document.getElementById('view_nama').value = nama;
                inputJumlah.value = jumlah;
                inputKategori.value = kategori; 
                inputTeknik.value = teknik;     
                inputWarna.value = warnaDefault; 
                
                inputPegawai.value = 5; 
                inputBeratTinta.value = 5; 

                document.getElementById('formHitungPesanan').action = '/ak/hitung-harga/' + id;
                calculateTotal();
            });
        });

        const userInputs = document.querySelectorAll('.user-input');
        userInputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        const btnsManual = document.querySelectorAll('.btn-manual');
        btnsManual.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const total = this.getAttribute('data-total');

                document.getElementById('manual_nama').value = nama;
                document.getElementById('manual_total').value = total;

                document.getElementById('formManualPesanan').action = '/ak/hitung-harga/' + id;
            });
        });
    });
</script>

@endsection