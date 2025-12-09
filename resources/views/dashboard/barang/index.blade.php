@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    @if (auth()->user()->role->role === 'Administrator')
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-round ml-3 ms-auto" data-bs-toggle="modal"
                                data-bs-target="#addRowModal">
                                <i class="fa fa-plus"></i>
                                Tambah Barang
                            </button>
                        </div>
                    </div>
                    @endif
                    <div class="card-body">

                        <!-- Modal Tambah Barang -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Barang</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahBarang" action="{{ route('barang.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan barang baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Kategori Barang</b></label>
                                                        <select id="kategoriSelect" name="kategori_id"
                                                            class="form-select select2 @error('kategori_id') is-invalid @enderror"
                                                            required>
                                                            @foreach ($kategoris as $kategori)
                                                                <option></option>
                                                                <option value="{{ $kategori->id }}"
                                                                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                                                    {{ $kategori->nm_kategori }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('kategori_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                {{-- <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Kode Barang</b></label>
                                                        <input id="kdBarang" name="kd_barang" type="text"
                                                            class="form-control @error('kd_barang') is-invalid @enderror"
                                                            placeholder="Kode Barang" value="{{ old('kd_barang') }}"
                                                            readonly required />
                                                        @error('kd_barang')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div> --}}
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Barang</b></label>
                                                        <input name="nm_barang" type="text"
                                                            class="form-control @error('nm_barang') is-invalid @enderror"
                                                            placeholder="Masukkan Nama Barang"
                                                            value="{{ old('nm_barang') }}" required />
                                                        @error('nm_barang')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Satuan</b></label>
                                                        <select id="SatuanSelect" name="satuan_id"
                                                            class="form-control select2 @error('satuan_id') is-invalid @enderror"
                                                            required>
                                                            <option></option>
                                                            @foreach ($satuans as $satuan)
                                                                <option value="{{ $satuan->id }}"
                                                                    {{ old('satuan_id') == $satuan->id ? 'selected' : '' }}>
                                                                    {{ $satuan->nm_satuan }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('satuan_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Supplier</b></label>
                                                        <select id="supplierSelect" name="supplier_id"
                                                            class="form-control select2 @error('supplier_id') is-invalid @enderror"
                                                            required>
                                                            <option></option>
                                                            @foreach ($suppliers as $supplier)
                                                                <option value="{{ $supplier->id }}"
                                                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                                                    {{ $supplier->nama }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('supplier_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="btnSubmitBarang" class="btn btn-primary">
                                                Tambah
                                            </button>
                                            <button type="reset" class="btn btn-warning text-white">
                                                Reset
                                            </button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                                Tutup
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Edit Barang -->
                        <div class="modal fade" id="editBarangModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Barang</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditBarang" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Kategori Barang</b></label>
                                                        <select id="edit_kategori" name="kategori_id"
                                                            class="form-control form-select @error('kategori_id') is-invalid @enderror"
                                                            required>
                                                            @foreach ($kategoris as $kategori)
                                                                <option></option>
                                                                @if (old('kategori_id', $kategori->kategori_id) == $kategori->id)
                                                                    <option value="{{ $kategori->id }}" selected>
                                                                        {{ $kategori->nm_kategori }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $kategori->id }}">
                                                                        {{ $kategori->nm_kategori }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                        @error('kategori_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                {{-- <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Kode Barang</b></label>
                                                        <input id="edit_kd_barang" name="kd_barang" type="text"
                                                            class="form-control @error('kd_barang') is-invalid @enderror"
                                                            readonly required />
                                                        @error('kd_barang')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div> --}}
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Barang</b></label>
                                                        <input id="edit_nm_barang" name="nm_barang" type="text"
                                                            class="form-control @error('nm_barang') is-invalid @enderror"
                                                            required />
                                                        @error('nm_barang')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Satuan Barang</b></label>
                                                        <select id="edit_satuan" name="satuan_id"
                                                            class="form-control select2 @error('satuan_id') is-invalid @enderror"
                                                            required>
                                                            @foreach ($satuans as $satuan)
                                                                <option></option>
                                                                @if (old('satuan_id', $satuan->satuan_id) == $satuan->id)
                                                                    <option value="{{ $satuan->id }}" selected>
                                                                        {{ $satuan->nm_satuan }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $satuan->id }}">
                                                                        {{ $satuan->nm_satuan }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                        @error('satuan_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Supplier</b></label>
                                                        <select id="edit_supplier" name="supplier_id"
                                                            class="form-control @error('supplier_id') is-invalid @enderror"
                                                            required>
                                                            @foreach ($suppliers as $supplier)
                                                                <option></option>
                                                                @if (old('supplier_id', $supplier->supplier_id) == $supplier->id)
                                                                    <option value="{{ $supplier->id }}" selected>
                                                                        {{ $supplier->nama }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $supplier->id }}">
                                                                        {{ $supplier->nama }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                        @error('supplier_id')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" class="btn btn-primary">Update</button>
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <div class="table-responsive">
                            <table id="add-row" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Satuan</th>
                                        <th>Supplier</th>
                                        <th>Stok</th>
                                        @if (auth()->user()->role->role === 'Administrator')
                                            <th style="width: 10%">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($barangs as $barang)
                                        <tr id="row-{{ $barang->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $barang->nm_barang }}</td>
                                            <td>{{ $barang->kategori->nm_kategori }}</td>
                                            <td>{{ $barang->satuan->nm_satuan }}</td>
                                            <td>{{ $barang->supplier->nama }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">{{ $barang->stok }}</span>
                                                    <button type="button" class="btn btn-sm btn-outline-info"
                                                        onclick="showStockHistory({{ $barang->id }})"
                                                        title="Lihat Riwayat Stok">
                                                        <i class="fas fa-history"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            @if (auth()->user()->role->role === 'Administrator')
                                                <td>
                                                    <div class="form-button-action">
                                                        <a href="#"
                                                            class="btn btn-warning btn-edit-barang btn-sm text-white"
                                                            data-id="{{ $barang->id }}"
                                                            data-kategori="{{ $barang->kategori_id }}"
                                                            data-nm_barang="{{ $barang->nm_barang }}"
                                                            data-satuan="{{ $barang->satuan_id }}"
                                                            data-supplier="{{ $barang->supplier_id }}"
                                                            data-bs-toggle="tooltip" style="margin-right: 1em"
                                                            title="Edit">
                                                            <i class="fa fa-edit">
                                                                <span style="font-size: 10pt">Edit</span>
                                                            </i>
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                            data-id="{{ $barang->id }}"
                                                            data-rowid="row-{{ $barang->id }}"
                                                            data-url="{{ route('barang.destroy', $barang->id) }}">
                                                            <i class="fa fa-times">
                                                                <span style="font-size: 10pt">Hapus</span>
                                                            </i>
                                                        </button>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Data tidak tersedia.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Modal Riwayat Stok -->
    <div class="modal fade" id="stockHistoryModal" tabindex="-1" aria-labelledby="stockHistoryModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="stockHistoryModalLabel">
                        <i class="fas fa-history me-2"></i>Riwayat Stok Barang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Info Barang -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama:</strong> <span id="barang-nama"></span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Stok Saat Ini:</strong>
                                    <span id="barang-stok" class="badge bg-primary"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Tanggal -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Dari Tanggal:</label>
                            <input type="date" class="form-control form-control-sm" id="filterFrom">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sampai Tanggal:</label>
                            <input type="date" class="form-control form-control-sm" id="filterTo">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label><br>
                            <button class="btn btn-sm btn-secondary" onclick="filterStockHistory()">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="resetFilter()">
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Loading -->
                    <div id="stockHistoryLoading" class="text-center py-4" style="display: none;">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat riwayat stok...</p>
                    </div>

                    <!-- Tabel Riwayat -->
                    <div id="stockHistoryContent">
                        <div class="table-responsive" style="max-height: 400px;">
                            <table class="table table-sm table-striped">
                                <thead class="table-dark sticky-top">
                                    <tr>
                                        <th width="15%">Tanggal</th>
                                        <th width="15%">Jenis</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Stok Sebelum</th>
                                        <th width="15%">Stok Sesudah</th>
                                    </tr>
                                </thead>
                                <tbody id="stockHistoryTableBody">
                                    <!-- Data akan dimuat via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div id="stockHistoryEmpty" class="text-center py-4" style="display: none;">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada riwayat transaksi untuk barang ini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $(document).on('click', '.btn-edit-barang', function(e) {
                    e.preventDefault();

                    var id = $(this).data('id');
                    var nm_barang = $(this).data('nm_barang');
                    var kategori = $(this).data('kategori');
                    var satuan = $(this).data('satuan');
                    var supplier = $(this).data('supplier');

                    $('#edit_kategori').val(kategori).trigger('change');
                    $('#edit_nm_barang').val(nm_barang);
                    $('#edit_satuan').val(satuan).trigger('change');
                    $('#edit_supplier').val(supplier).trigger('change');

                    $('#formEditBarang').attr('action', '/dashboard/barang/' + id);
                    $('#editBarangModal').modal('show');
                });

                // // Reset form saat modal ditutup untuk menghindari konflik data
                // $('#editBarangModal').on('hidden.bs.modal', function() {
                //     $('#edit_satuan').val('').trigger('change');
                //     // Reset select2 lainnya jika perlu
                // });
            });
        </script>

        {{-- Script Kategori
        <script>
            $(document).ready(function() {
                // Untuk form tambah
                $('#kategoriSelect').on('change', function() {
                    let kategoriId = $(this).val();
                    updateKodeBarang(kategoriId, '#kdBarang');
                });

                // Untuk form edit
                $('#edit_kategori').on('change', function() {
                    let kategoriId = $(this).val();
                    updateKodeBarang(kategoriId, '#edit_kd_barang');
                });

                function updateKodeBarang(kategoriId, targetInput) {
                    if (kategoriId) {
                        $.ajax({
                            url: '/dashboard/barang/get-kode-barang/' + kategoriId,
                            type: 'GET',
                            success: function(response) {
                                if (response.kode) {
                                    $(targetInput).val(response.kode);
                                } else {
                                    $(targetInput).val('');
                                }
                            },
                            error: function() {
                                alert('Gagal mengambil kode barang!');
                            }
                        });
                    } else {
                        $(targetInput).val('');
                    }
                }
            });
        </script> --}}

        {{-- Script Riwayat Stok Barang --}}
        <script>
            let currentBarangId = null;
            let allStockHistory = [];

            function showStockHistory(barangId) {
                currentBarangId = barangId;

                // Reset modal
                document.getElementById('stockHistoryTableBody').innerHTML = '';
                document.getElementById('filterFrom').value = '';
                document.getElementById('filterTo').value = '';

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('stockHistoryModal'));
                modal.show();

                // Load data
                loadStockHistory(barangId);
            }

            function loadStockHistory(barangId) {
                document.getElementById('stockHistoryLoading').style.display = 'block';
                document.getElementById('stockHistoryContent').style.display = 'none';
                document.getElementById('stockHistoryEmpty').style.display = 'none';

                // Debug: tampilkan URL yang akan diakses
                const url = `/dashboard/barang/${barangId}/stock-history`;
                console.log('Loading stock history from:', url);

                fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            // Tambahkan CSRF token jika ada
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response headers:', response.headers);

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        document.getElementById('stockHistoryLoading').style.display = 'none';

                        if (data.success) {
                            // Update info barang
                            document.getElementById('barang-nama').textContent = data.barang.nm_barang || '-';
                            document.getElementById('barang-stok').textContent = data.barang.stok || 0;

                            // Store data
                            allStockHistory = data.history || [];

                            console.log('Total records:', data.total_records || 0);

                            if (allStockHistory.length > 0) {
                                displayStockHistory(allStockHistory);
                                document.getElementById('stockHistoryContent').style.display = 'block';
                            } else {
                                document.getElementById('stockHistoryEmpty').style.display = 'block';
                            }
                        } else {
                            console.error('API Error:', data);
                            alert('Gagal memuat riwayat stok: ' + (data.message || 'Unknown error'));
                            document.getElementById('stockHistoryEmpty').style.display = 'block';
                        }
                    })
                    .catch(error => {
                        document.getElementById('stockHistoryLoading').style.display = 'none';
                        document.getElementById('stockHistoryEmpty').style.display = 'block';

                        console.error('Fetch Error:', error);
                        console.error('Error details:', {
                            message: error.message,
                            stack: error.stack
                        });

                        let errorMessage = 'Terjadi kesalahan saat memuat data';

                        if (error.message.includes('404')) {
                            errorMessage = 'Route tidak ditemukan. Pastikan route sudah didaftarkan.';
                        } else if (error.message.includes('500')) {
                            errorMessage = 'Kesalahan server. Periksa log Laravel untuk detail.';
                        } else if (error.message.includes('Failed to fetch')) {
                            errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet.';
                        }

                        alert(errorMessage + '\n\nDetail: ' + error.message);
                    });
            }

            function displayStockHistory(history) {
                const tbody = document.getElementById('stockHistoryTableBody');
                tbody.innerHTML = '';

                if (history.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Tidak ada data</td></tr>';
                    return;
                }

                history.forEach(item => {
                    const row = document.createElement('tr');

                    // Tentukan class berdasarkan jenis
                    const jenisClass = item.jenis === 'Masuk' ? 'success' : 'danger';
                    const jumlahPrefix = item.jenis === 'Masuk' ? '+' : '-';

                    row.innerHTML = `
            <td>${item.tanggal}</td>
            <td><span class="badge bg-${jenisClass}">${item.jenis}</span></td>
            <td class="text-${jenisClass}">${jumlahPrefix}${item.jumlah}</td>
            <td>${item.stok_sebelum}</td>
            <td><strong>${item.stok_sesudah}</strong></td>
        `;

                    tbody.appendChild(row);
                });
            }

            function filterStockHistory() {
                const fromDate = document.getElementById('filterFrom').value;
                const toDate = document.getElementById('filterTo').value;

                let filteredHistory = allStockHistory;

                if (fromDate) {
                    filteredHistory = filteredHistory.filter(item => {
                        const itemDate = item.tanggal_raw; // Format YYYY-MM-DD dari backend
                        return itemDate >= fromDate;
                    });
                }

                if (toDate) {
                    filteredHistory = filteredHistory.filter(item => {
                        const itemDate = item.tanggal_raw;
                        return itemDate <= toDate;
                    });
                }

                displayStockHistory(filteredHistory);
            }

            function resetFilter() {
                document.getElementById('filterFrom').value = '';
                document.getElementById('filterTo').value = '';
                displayStockHistory(allStockHistory);
            }
        </script>
    @endpush
@endsection
