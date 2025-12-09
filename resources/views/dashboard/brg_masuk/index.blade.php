@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-round ml-3 ms-auto" data-bs-toggle="modal"
                                data-bs-target="#modalTambahBarangMasuk">
                                <i class="fa fa-plus"></i>
                                Tambah Barang Masuk
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Date Range Search Form -->
                        <!-- Improved Date Range Search Form -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card shadow-none bg-light">
                                    <div class="card-body">
                                        <h5 class="mb-3">Filter Berdasarkan Tanggal</h5>
                                        <form id="dateRangeForm" action="{{ route('barangMasuk.index') }}" method="GET">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><b>Dari Tanggal</b></label>
                                                        <input type="date" id="start_date" name="start_date"
                                                            class="form-control" value="{{ request('start_date') }}"
                                                            required>
                                                        <small class="form-text text-muted">Pilih tanggal awal</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label><b>Sampai Tanggal</b></label>
                                                        <input type="date" id="end_date" name="end_date"
                                                            class="form-control" value="{{ request('end_date') }}" required>
                                                        <small class="form-text text-muted" id="endDateHelp">Pilih tanggal
                                                            akhir</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group d-flex align-items-end h-75">
                                                        <button type="submit" class="btn btn-primary me-2">
                                                            <i class="fa fa-search"></i> Cari
                                                        </button>
                                                        <a href="{{ route('barangMasuk.index') }}"
                                                            class="btn btn-secondary">
                                                            <i class="fa fa-sync"></i> Reset
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Error alert placeholder -->
                                            <div id="dateValidationAlert" class="mt-2" style="display: none;">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Tambah Barang Masuk -->
                        <div class="modal fade" id="modalTambahBarangMasuk" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Tambah Barang Masuk</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('barangMasuk.store') }}" method="POST"
                                        id="formTambahBarangMasuk">
                                        @csrf
                                        <div class="modal-body">

                                            {{-- Menampilkan Ringkasan Error di Atas (Opsional tapi direkomendasikan) --}}
                                            @if ($errors->any())
                                                <div class="alert alert-danger">
                                                    <strong>Oops!</strong> Ada beberapa masalah dengan data yang Anda
                                                    masukkan.<br><br>
                                                    <ul>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="no_pib">No. PIB</label>
                                                        {{-- Tambahkan class 'is-invalid' jika ada error & tampilkan pesan --}}
                                                        <input type="text"
                                                            class="form-control @error('no_pib') is-invalid @enderror"
                                                            id="no_pib" name="no_pib"
                                                            value="{{ old('no_pib', $no_pib ?? '') }}">
                                                        @error('no_pib')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="tgl_masuk">Tanggal Masuk</label>
                                                        <input type="date"
                                                            class="form-control @error('tgl_masuk') is-invalid @enderror"
                                                            id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk') }}"
                                                            required>
                                                        @error('tgl_masuk')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="keterangan">Keterangan</label>
                                                        <input type="text" class="form-control" id="keterangan"
                                                            name="keterangan" value="{{ old('keterangan') }}">
                                                        {{-- Tidak ada validasi untuk keterangan, jadi tidak ada pesan error --}}
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h5>Detail Barang</h5>

                                            <div class="table-responsive">
                                                <table class="table table-bordered" id="tabelDetailBarangMasuk">
                                                    <thead>
                                                        <tr>
                                                            <th width="35%">Barang</th>
                                                            <th width="15%">Jumlah Stok</th>
                                                            <th width="15%">Harga Beli (Satuan)</th>
                                                            <th width="15%">Total Harga</th>
                                                            <th width="5%">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {{-- Loop untuk menampilkan kembali baris yang sudah diisi jika validasi gagal --}}
                                                        @if (old('barang_id'))
                                                            @foreach (old('barang_id') as $key => $value)
                                                                <tr id="row_{{ $key }}">
                                                                    <td>
                                                                        <select
                                                                            class="form-control select2 barang-select @error('barang_id.' . $key) is-invalid @enderror"
                                                                            name="barang_id[]"
                                                                            data-row="{{ $key }}" required>
                                                                            <option value="">-- Pilih Barang --
                                                                            </option>
                                                                            @foreach ($barangs as $item)
                                                                                <option value="{{ $item->id }}"
                                                                                    {{ old('barang_id.' . $key) == $item->id ? 'selected' : '' }}>
                                                                                    {{ $item->nm_barang }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('barang_id.' . $key)
                                                                            <div class="text-danger mt-1"
                                                                                style="font-size: 0.875em;">
                                                                                {{ $message }}</div>
                                                                        @enderror
                                                                    </td>
                                                                    <td>
                                                                        <input type="number"
                                                                            class="form-control jumlah @error('jumlah.' . $key) is-invalid @enderror"
                                                                            name="jumlah[]"
                                                                            id="jumlah_{{ $key }}"
                                                                            min="1" data-row="{{ $key }}"
                                                                            value="{{ old('jumlah.' . $key) }}" required>
                                                                        @error('jumlah.' . $key)
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control harga @error('harga.' . $key) is-invalid @enderror"
                                                                            id="harga_{{ $key }}" name="harga[]"
                                                                            data-row="{{ $key }}"
                                                                            value="{{ old('harga.' . $key) }}" required>
                                                                        @error('harga.' . $key)
                                                                            <div class="invalid-feedback">{{ $message }}
                                                                            </div>
                                                                        @enderror
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control subtotal"
                                                                            id="subtotal_{{ $key }}"
                                                                            name="total[]"
                                                                            value="{{ old('total.' . $key) }}" readonly>
                                                                    </td>
                                                                    <td>
                                                                        {{-- Hanya tampilkan tombol hapus jika bukan baris pertama --}}
                                                                        @if ($key > 0)
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-danger btn-hapus">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            {{-- Baris default jika form dibuka pertama kali --}}
                                                            <tr id="row_0">
                                                                <td>
                                                                    <select class="form-control select2 barang-select"
                                                                        id="barangselect_masuk" name="barang_id[]"
                                                                        data-row="0" required>
                                                                        <option value="">-- Pilih Barang --</option>
                                                                        @foreach ($barangs as $item)
                                                                            <option value="{{ $item->id }}">
                                                                                {{ $item->nm_barang }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="number" class="form-control jumlah"
                                                                        name="jumlah[]" id="jumlah_0" min="1"
                                                                        data-row="0" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control harga"
                                                                        id="harga_0" name="harga[]" data-row="0"
                                                                        required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control subtotal"
                                                                        id="subtotal_0" name="total[]" readonly>
                                                                </td>
                                                                <td>
                                                                    {{-- Tombol hapus tidak ditampilkan di baris pertama --}}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="5">
                                                                <button type="button" class="btn btn-sm btn-success"
                                                                    id="tambahBarisBarangMasuk">
                                                                    <i class="fas fa-plus"></i> Tambah Barang
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" class="text-right">Total:</th>
                                                            <th>
                                                                <input type="text" class="form-control"
                                                                    id="total_all_barang_masuk" readonly>
                                                            </th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer justify-content">
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Tutup</button>
                                            <button type="reset" class="btn btn-warning text-white">Reset</button>
                                            <button type="submit" class="btn btn-primary"
                                                id="btnSimpanBarangMasuk">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                        <!-- Modal Edit Barang Masuk -->
                        <div class="modal fade" id="editBarangMasukModal" tabindex="-1" role="dialog"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Barang Masuk</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditBarangMasuk" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="edit_no_pib">No. PIB</label>
                                                        <input type="text"
                                                            class="form-control @error('no_pib') is-invalid @enderror"
                                                            id="edit_no_pib" name="no_pib">
                                                        @error('no_pib')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="edit_tgl_masuk">Tanggal Masuk</label>
                                                        <input type="date"
                                                            class="form-control @error('tgl_masuk') is-invalid @enderror"
                                                            id="edit_tgl_masuk" name="tgl_masuk" required>
                                                        @error('tgl_masuk')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="edit_keterangan">Keterangan</label>
                                                        <input type="text"
                                                            class="form-control @error('keterangan') is-invalid @enderror"
                                                            id="edit_keterangan" name="keterangan">
                                                        @error('keterangan')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>
                                            <h5>Detail Barang</h5>

                                            <div class="table-responsive">
                                                <table class="table table-bordered" id="tabelDetailBarangMasukEdit">
                                                    <thead>
                                                        <tr>
                                                            <th width="35%">Barang</th>
                                                            <th width="15%">Jumlah Stok</th>
                                                            <th width="15%">Harga Beli (Satuan)</th>
                                                            <th width="15%">Total Harga</th>
                                                            <th width="5%">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <!-- Dynamic rows will be loaded here -->
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="5">
                                                                <button type="button" class="btn btn-sm btn-success"
                                                                    id="tambahBarisBarangMasukEdit">
                                                                    <i class="fas fa-plus"></i> Tambah Barang
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="3" class="text-right">Total:</th>
                                                            <th>
                                                                <input type="text" class="form-control"
                                                                    id="total_all_barang_masuk_edit" readonly>
                                                            </th>
                                                            <th></th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="modal-footer justify-content">
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Tutup</button>
                                            {{-- <button type="reset" class="btn btn-warning text-white">Reset</button> --}}
                                            <button type="submit" class="btn btn-primary"
                                                id="btnUpdateBarangMasuk">Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Display Search Result Info (if filtering is active) -->
                        @if (request('start_date') || request('end_date'))
                            <div class="alert alert-info mb-4">
                                <h5 class="mb-1">Hasil Pencarian:</h5>
                                <p class="mb-0">
                                    @if (request('start_date') && request('end_date'))
                                        Menampilkan data dari tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('start_date'))) }}</strong>
                                        sampai <strong>{{ date('d-m-Y', strtotime(request('end_date'))) }}</strong>
                                    @elseif(request('start_date'))
                                        Menampilkan data mulai dari tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('start_date'))) }}</strong>
                                    @elseif(request('end_date'))
                                        Menampilkan data sampai tanggal
                                        <strong>{{ date('d-m-Y', strtotime(request('end_date'))) }}</strong>
                                    @endif
                                </p>
                            </div>
                        @endif


                        <div class="table-responsive">
                            <table id="add-row" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NO. PIB</th>
                                        <th>Total</th>
                                        <th>Tanggal Masuk</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($barangmasuks as $barangmasuk)
                                        <tr id="row-{{ $barangmasuk->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $barangmasuk->no_pib }}</td>
                                            <td>Rp {{ number_format($barangmasuk->total, 0, ',', '.') }}</td>
                                            <td>{{ date('d-m-Y', strtotime($barangmasuk->tgl_masuk)) }}</td>

                                            <td>
                                                <div class="form-button-action">
                                                    <a href="{{ route('barangMasuk.show', $barangmasuk->id) }}"
                                                        class="btn btn-primary btn-sm" style="margin-right: 1em">
                                                        <i class="fas fa-eye">
                                                            <span style="font-size: 10pt">Detail</span>
                                                        </i>
                                                    </a>
                                                    @forelse ($barangmasuk->details as $detail)
                                                        <!-- You can display details here if needed -->
                                                    @empty
                                                        <p>No details available.</p>
                                                    @endforelse

                                                    @if ($barangmasuk->details->isNotEmpty())
                                                        {{-- Administrator dapat edit semua data --}}
                                                        @if (auth()->user()->role->role === 'Administrator')
                                                            <a href="#"
                                                                class="btn btn-warning btn-edit-barangmasuk btn-sm  text-white"
                                                                data-id="{{ $barangmasuk->id }}"
                                                                data-no_pib="{{ $barangmasuk->no_pib }}"
                                                                data-barang="{{ $detail->barang_id }}"
                                                                data-jumlah="{{ $detail->jumlah }}"
                                                                data-harga="{{ $detail->harga }}"
                                                                data-total="{{ $detail->total }}"
                                                                data-tgl_masuk="{{ $barangmasuk->tgl_masuk }}"
                                                                data-keterangan="{{ $barangmasuk->keterangan }}"
                                                                data-bs-toggle="tooltip" style="margin-right: 1em"
                                                                title="Edit">
                                                                <i class="fa fa-edit">
                                                                    <span style="font-size: 10pt">Edit</span>
                                                                </i>
                                                            </a>
                                                            {{-- Admin Support hanya dapat edit data yang dia input sendiri --}}
                                                        @elseif (auth()->user()->role->role === 'Admin Support' && $barangmasuk->author_id === auth()->user()->id)
                                                            <a href="#"
                                                                class="btn btn-warning btn-edit-barangmasuk btn-sm text-white"
                                                                data-id="{{ $barangmasuk->id }}"
                                                                data-no_pib="{{ $barangmasuk->no_pib }}"
                                                                data-barang="{{ $detail->barang_id }}"
                                                                data-jumlah="{{ $detail->jumlah }}"
                                                                data-harga="{{ $detail->harga }}"
                                                                data-total="{{ $detail->total }}"
                                                                data-tgl_masuk="{{ $barangmasuk->tgl_masuk }}"
                                                                data-keterangan="{{ $barangmasuk->keterangan }}"
                                                                data-bs-toggle="tooltip" style="margin-right: 1em"
                                                                title="Edit">
                                                                <i class="fa fa-edit">
                                                                    <span style="font-size: 10pt">Edit</span>
                                                                </i>
                                                            </a>
                                                        @endif
                                                    @endif

                                                    {{-- Tombol Delete dengan kondisi yang sama --}}
                                                    @if (auth()->user()->role->role === 'Administrator')
                                                        <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                            data-id="{{ $barangmasuk->id }}"
                                                            data-rowid="row-{{ $barangmasuk->id }}"
                                                            data-url="{{ route('barangMasuk.destroy', $barangmasuk->id) }}">
                                                            <i class="fa fa-times">
                                                                <span style="font-size: 10pt">Hapus</span>
                                                            </i>
                                                        </button>
                                                    @elseif (auth()->user()->role->role === 'Admin Support' && $barangmasuk->author_id === auth()->user()->id)
                                                        <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                            data-id="{{ $barangmasuk->id }}"
                                                            data-rowid="row-{{ $barangmasuk->id }}"
                                                            data-url="{{ route('barangMasuk.destroy', $barangmasuk->id) }}">
                                                            <i class="fa fa-times">
                                                                <span style="font-size: 10pt">Hapus</span>
                                                            </i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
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
    @push('scripts')
        <script>
            $(document).ready(function() {
                calculateGrandTotalTambah();
                // Improved formatRupiah function that correctly handles decimal values
                function formatRupiah(angka) {
                    if (!angka || angka === '') return '';
                    let cleanNumber = angka.toString();
                    if (cleanNumber.includes('Rp')) {
                        cleanNumber = cleanNumber.replace(/[^\d.,]/g, '');
                    }
                    let numericValue = parseInt(cleanNumber);
                    if (isNaN(numericValue)) return '';
                    return 'Rp ' + numericValue.toLocaleString('id-ID').split(',')[0];
                }

                // Function to calculate grand total for edit modal

                function calculateGrandTotalTambah() {
                    let grandTotal = 0;
                    $('#tabelDetailBarangMasuk tbody tr').each(function() {
                        const subtotalText = $(this).find('.subtotal').val() || '0';
                        const subtotal = parseInt(subtotalText.replace(/[^\d]/g, '')) || 0;
                        grandTotal += subtotal;
                    });
                    $('#total_all_barang_masuk').val(formatRupiah(grandTotal));
                }

                // Function to calculate total (quantity * price)
                function calculateTotal(jumlahSelector, hargaSelector, totalSelector) {
                    const jumlah = parseInt($(jumlahSelector).val()) || 0;
                    let harga = $(hargaSelector).val().replace(/[^\d]/g, '') || 0;
                    harga = parseInt(harga);

                    const total = jumlah * harga;

                    if (total > 0) {
                        let formattedTotal = formatRupiah(total);
                        $(totalSelector).val(formattedTotal);
                    } else {
                        $(totalSelector).val('');
                    }

                    calculateGrandTotalTambah();
                }


                // Handle quantity input change
                $(document).on('input', '.jumlah', function() {
                    const row = $(this).data('row');
                    calculateTotal(`#jumlah_${row}`, `#harga_${row}`, `#subtotal_${row}`);
                });

                // Handle unit price input change
                $(document).on('input', '.harga', function() {
                    const row = $(this).data('row');
                    formatRupiahInput(this); // Format the input as Rupiah
                    calculateTotal(`#jumlah_${row}`, `#harga_${row}`, `#subtotal_${row}`);
                });

                // Function to format number as Rupiah in input fields
                function formatRupiahInput(input) {
                    const start = input.selectionStart;
                    const end = input.selectionEnd;
                    let value = input.value;

                    // Remove non-digit characters
                    let numeric = value.replace(/[^\d]/g, '');

                    if (numeric) {
                        // Format with thousands separator and "Rp " prefix
                        let formatted = 'Rp ' + numeric.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        input.value = formatted;

                        // Calculate adjustment
                        const diff = formatted.length - value.length;
                        input.setSelectionRange(start + diff, end + diff);
                    } else {
                        input.value = '';
                    }
                }

                $('#formTambahBarangMasuk').on('submit', function(e) {
                    // Clean harga[] fields
                    $('input[name="harga[]"]').each(function() {
                        let clean = $(this).val().replace(/[^\d]/g, '');
                        $(this).val(clean);
                    });
                    // Clean total[] fields
                    $('input[name="total[]"]').each(function() {
                        let clean = $(this).val().replace(/[^\d]/g, '');
                        $(this).val(clean);
                    });
                    // No need to prevent default, just allow normal submit after cleaning
                });

                // Initialize modal when opened for adding new items
                $('#modalTambahBarangMasuk').on('shown.bs.modal', function() {

                    // Reset form if needed
                    $('#formTambahBarangMasuk')[0].reset();
                    $('input[name="total"]').val('');
                });

                // Handle add row button click
                let rowCount = 1; // Initialize row count
                $('#tambahBarisBarangMasuk').click(function() {
                    let newRow = `
            <tr id="row_${rowCount}">
                <td>
                    <select class="form-control select2 barang-select" name="barang_id[]" data-row="${rowCount}" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $item)
                            <option value="{{ $item->id }}">{{ $item->nm_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                <input type="number" class="form-control jumlah" name="jumlah[]" id="jumlah_${rowCount}" min="1" data-row="${rowCount}" required>
            </td>
            <td>
                <input type="text" class="form-control harga" id="harga_${rowCount}" name="harga[]" data-row="${rowCount}" required>
            </td>
            <td>
                <input type="text" class="form-control subtotal" id="subtotal_${rowCount}" name="total[]" readonly>
            </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            `;

                    // Append the new row to the table
                    $('#tabelDetailBarangMasuk tbody').append(newRow);

                    // Reinitialize Select2 for the new row
                    $(`#row_${rowCount} .select2`).select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#modalTambahBarangMasuk'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });

                    // Increment the row count
                    rowCount++;
                    calculateGrandTotalTambah();
                });

                // Handle row deletion
                $(document).on('click', '.btn-hapus', function() {
                    $(this).closest('tr').remove();
                    calculateGrandTotalTambah();
                });

                // Date validation elements
                const startDateInput = document.getElementById('start_date');
                const endDateInput = document.getElementById('end_date');
                const endDateHelp = document.getElementById('endDateHelp');
                const dateValidationAlert = document.getElementById('dateValidationAlert');

                if (startDateInput && endDateInput) {
                    // Initial setup
                    if (startDateInput.value) {
                        endDateInput.min = startDateInput.value;
                    }

                    // Update min attribute and help text whenever start date changes
                    startDateInput.addEventListener('change', function() {
                        if (this.value) {
                            // Set min attribute on end date input
                            endDateInput.min = this.value;

                            // Update help text
                            endDateHelp.textContent = 'Harus setelah atau sama dengan ' +
                                new Date(this.value).toLocaleDateString('id-ID');

                            // If end date is now invalid, automatically update it
                            if (endDateInput.value && endDateInput.value < this.value) {
                                endDateInput.value = this.value;

                                // Show a temporary message
                                showTemporaryMessage(
                                    'Tanggal akhir disesuaikan karena sebelumnya lebih awal dari tanggal mulai',
                                    'warning'
                                );
                            }
                        } else {
                            // Reset if start date is cleared
                            endDateInput.min = '';
                            endDateHelp.textContent = 'Pilih tanggal akhir';
                        }
                    });

                    // Visual validation when end date changes
                    endDateInput.addEventListener('change', function() {
                        if (startDateInput.value && this.value) {
                            if (this.value < startDateInput.value) {
                                this.value = startDateInput.value;
                                showTemporaryMessage(
                                    'Tanggal akhir tidak boleh lebih awal dari tanggal mulai',
                                    'danger'
                                );
                            }
                        }
                    });

                    // Form validation
                    document.getElementById('dateRangeForm').addEventListener('submit', function(event) {
                        // Clear any existing alerts
                        dateValidationAlert.style.display = 'none';
                        dateValidationAlert.innerHTML = '';

                        // Check if both dates are provided
                        if (!startDateInput.value || !endDateInput.value) {
                            event.preventDefault();
                            showTemporaryMessage(
                                'Tanggal awal dan akhir harus diisi',
                                'danger'
                            );
                            return;
                        }

                        // Validate date range
                        if (endDateInput.value < startDateInput.value) {
                            event.preventDefault();
                            showTemporaryMessage(
                                'Tanggal akhir tidak boleh lebih awal dari tanggal mulai',
                                'danger'
                            );
                        }
                    });
                }

            });
        </script>

        {{-- Script Edit Barang Masuk --}}
        <script>
            $(document).ready(function() {
                let rowCountEdit = 0; // Initialize row count for edit modal

                // Function to format Rupiah (same as before)
                function formatRupiah(angka) {
                    if (!angka || angka === '') return '';
                    let cleanNumber = angka.toString();
                    if (cleanNumber.includes('Rp')) {
                        cleanNumber = cleanNumber.replace(/[^\d.,]/g, '');
                    }
                    let numericValue = parseInt(cleanNumber);
                    if (isNaN(numericValue)) return '';
                    return 'Rp ' + numericValue.toLocaleString('id-ID').split(',')[0];
                }

                // Function to calculate total for edit modal
                function calculateTotalEdit(jumlahSelector, hargaSelector, totalSelector) {
                    const jumlah = parseInt($(jumlahSelector).val()) || 0;
                    let harga = $(hargaSelector).val().replace(/[^\d]/g, '') || 0;
                    harga = parseInt(harga);

                    const total = jumlah * harga;

                    if (total > 0) {
                        let formattedTotal = formatRupiah(total);
                        $(totalSelector).val(formattedTotal);
                    } else {
                        $(totalSelector).val('');
                    }

                    calculateGrandTotalEdit();
                }

                // Function to calculate grand total for edit modal
                function calculateGrandTotalEdit() {
                    let grandTotal = 0;
                    $('#tabelDetailBarangMasukEdit tbody tr').each(function() {
                        const subtotalText = $(this).find('.subtotal-edit').val() || '0';
                        const subtotal = parseInt(subtotalText.replace(/[^\d]/g, '')) || 0;
                        grandTotal += subtotal;
                    });
                    $('#total_all_barang_masuk_edit').val(formatRupiah(grandTotal));
                }

                // Function to format Rupiah input for edit modal
                function formatRupiahInputEdit(input) {
                    const start = input.selectionStart;
                    const end = input.selectionEnd;
                    let value = input.value;

                    let numeric = value.replace(/[^\d]/g, '');

                    if (numeric) {
                        let formatted = 'Rp ' + numeric.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        input.value = formatted;

                        const diff = formatted.length - value.length;
                        input.setSelectionRange(start + diff, end + diff);
                    } else {
                        input.value = '';
                    }
                }

                // Handle quantity input change for edit modal
                $(document).on('input', '.jumlah-edit', function() {
                    const row = $(this).data('row');
                    calculateTotalEdit(`#jumlah_edit_${row}`, `#harga_edit_${row}`, `#subtotal_edit_${row}`);
                });

                // Handle unit price input change for edit modal
                $(document).on('input', '.harga-edit', function() {
                    const row = $(this).data('row');
                    formatRupiahInputEdit(this);
                    calculateTotalEdit(`#jumlah_edit_${row}`, `#harga_edit_${row}`, `#subtotal_edit_${row}`);
                });

                // Handle add row button for edit modal
                $('#tambahBarisBarangMasukEdit').click(function() {
                    let newRow = `
            <tr id="row_edit_${rowCountEdit}">
                <td>
                    <select class="form-control select2 barang-select-edit" name="barang_id[]" data-row="${rowCountEdit}" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($barangs as $item)
                            <option value="{{ $item->id }}">{{ $item->nm_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control jumlah-edit" name="jumlah[]" id="jumlah_edit_${rowCountEdit}" min="1" data-row="${rowCountEdit}" required>
                </td>
                <td>
                    <input type="text" class="form-control harga-edit" id="harga_edit_${rowCountEdit}" name="harga[]" data-row="${rowCountEdit}" required>
                </td>
                <td>
                    <input type="text" class="form-control subtotal-edit" id="subtotal_edit_${rowCountEdit}" name="total[]" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-hapus-edit">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

                    $('#tabelDetailBarangMasukEdit tbody').append(newRow);

                    // Initialize Select2 for new row
                    $(`#row_edit_${rowCountEdit} .select2`).select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#editBarangMasukModal'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });

                    rowCountEdit++;
                });

                // Handle row deletion for edit modal
                $(document).on('click', '.btn-hapus-edit', function() {
                    $(this).closest('tr').remove();
                    calculateGrandTotalEdit();
                });

                // Function to load data into edit modal - FIXED VERSION
                function loadEditData(data) {
                    $('#edit_no_pib').val(data.no_pib);
                    $('#edit_tgl_masuk').val(data.tgl_masuk);
                    $('#edit_keterangan').val(data.keterangan);

                    // Clear existing rows
                    $('#tabelDetailBarangMasukEdit tbody').empty();
                    rowCountEdit = 0;

                    // Load detail items - IMPROVED VERSION
                    if (data.details && data.details.length > 0) {
                        data.details.forEach(function(detail, index) {
                            let newRow = `
                    <tr id="row_edit_${rowCountEdit}">
                        <td>
                            <select class="form-control select2 barang-select-edit" name="barang_id[]" data-row="${rowCountEdit}" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($barangs as $item)
                                    <option value="{{ $item->id }}" ${detail.barang_id == '{{ $item->id }}' ? 'selected' : ''}>{{ $item->nm_barang }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control jumlah-edit" name="jumlah[]" id="jumlah_edit_${rowCountEdit}" min="1" data-row="${rowCountEdit}" value="${detail.jumlah}" required>
                        </td>
                        <td>
                            <input type="text" class="form-control harga-edit" id="harga_edit_${rowCountEdit}" name="harga[]" data-row="${rowCountEdit}" value="${formatRupiah(detail.harga)}" required>
                        </td>
                        <td>
                            <input type="text" class="form-control subtotal-edit" id="subtotal_edit_${rowCountEdit}" name="total[]" value="${formatRupiah(detail.total || detail.subtotal)}" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger btn-hapus-edit">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                            $('#tabelDetailBarangMasukEdit tbody').append(newRow);

                            // Set selected option setelah row ditambahkan (alternative method)
                            $(`#row_edit_${rowCountEdit} select[name="barang_id[]"]`).val(detail.barang_id);

                            // Initialize Select2 for each row
                            $(`#row_edit_${rowCountEdit} .select2`).select2({
                                width: '100%',
                                placeholder: '-- Pilih Barang --',
                                dropdownParent: $('#editBarangMasukModal'),
                                allowClear: true,
                                minimumResultsForSearch: 0
                            });

                            rowCountEdit++;
                        });
                    } else {
                        // Add one empty row if no details
                        $('#tambahBarisBarangMasukEdit').click();
                    }

                    calculateGrandTotalEdit();
                }

                // Handle form submission for edit modal
                $('#formEditBarangMasuk').on('submit', function(e) {
                    // Clean harga[] fields
                    $('input[name="harga[]"]').each(function() {
                        let clean = $(this).val().replace(/[^\d]/g, '');
                        $(this).val(clean);
                    });

                    // Clean total[] fields
                    $('input[name="total[]"]').each(function() {
                        let clean = $(this).val().replace(/[^\d]/g, '');
                        $(this).val(clean);
                    });
                });

                // Initialize edit modal when opened
                $('#editBarangMasukModal').on('shown.bs.modal', function() {
                    // Initialize Select2 for existing elements
                    $('.select2').select2({
                        width: '100%',
                        placeholder: '-- Pilih Barang --',
                        dropdownParent: $('#editBarangMasukModal'),
                        allowClear: true,
                        minimumResultsForSearch: 0
                    });
                });

                // Function to open edit modal with data - AJAX VERSION
                function openEditModal(id) {
                    // Fetch data from server using AJAX
                    $.ajax({
                        url: `{{ url('/dashboard/barangMasuk/editJson') }}/${id}`,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            // Prepare data structure
                            const data = {
                                id: response.barangMasuk.id,
                                no_pib: response.barangMasuk.no_pib,
                                tgl_masuk: response.barangMasuk.tgl_masuk,
                                keterangan: response.barangMasuk.keterangan,
                                details: response.details // This should contain all details
                            };

                            loadEditData(data);

                            // Set form action URL
                            $('#formEditBarangMasuk').attr('action',
                                `{{ url('/dashboard/barangMasuk') }}/${response.barangMasuk.id}`);

                            // Show modal
                            $('#editBarangMasukModal').modal('show');
                        },
                        error: function(xhr) {
                            console.log("Error fetching data:", xhr.responseText);
                            alert("Gagal mengambil data. Silahkan coba lagi.");
                        }
                    });
                }

                // EVENT HANDLER UNTUK BUTTON EDIT - UPDATED VERSION
                $(document).on('click', '.btn-edit-barangmasuk', function(e) {
                    e.preventDefault();

                    // Get ID from data attribute
                    const id = $(this).data('id');

                    // Call the AJAX version of openEditModal
                    openEditModal(id);
                });

                // Make the function globally available
                window.openEditModal = openEditModal;
                window.loadEditData = loadEditData;
            });
        </script>
    @endpush
@endsection
