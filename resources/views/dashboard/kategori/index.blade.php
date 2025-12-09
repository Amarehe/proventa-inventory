@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="page-inner">
            @include('dashboard.layouts.header')
        </div>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-primary btn-round ml-3 ms-auto" data-bs-toggle="modal"
                                data-bs-target="#addRowModal">
                                <i class="fa fa-plus"></i>
                                Tambah Kategori Barang
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Modal Tambah Kategori -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Kategori Barang</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahKategori" action="{{ route('kategori.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan kategori baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Kategori</b></label>
                                                        <input name="nm_kategori" type="text"
                                                            class="form-control @error('nm_kategori') is-invalid @enderror"
                                                            placeholder="Masukkan Nama Kategori"
                                                            value="{{ old('nm_kategori') }}" required />
                                                        @error('nm_kategori')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="btnSubmitKategori" class="btn btn-primary">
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

                        <!-- Modal Edit Kategori Barang -->
                        <div class="modal fade" id="editKategoriModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Kategori Barang</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditKategori" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Kategori</b></label>
                                                        <input name="nm_kategori" id="edit_nm_kategori" type="text"
                                                            class="form-control" @error('nm_kategori') is-invalid @enderror
                                                            required />
                                                        @error('nm_kategori')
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
                                        <th>Nama Kategori Barang</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kategoris as $kategori)
                                        <tr id="row-{{ $kategori->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $kategori->nm_kategori }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="#" class="btn btn-warning btn-edit-kategori btn-sm text-white"
                                                        data-id="{{ $kategori->id }}"
                                                        data-nm_kategori="{{ $kategori->nm_kategori }}"
                                                        data-bs-toggle="tooltip" style="margin-right: 1em" title="Edit">
                                                        <i class="fa fa-edit">
                                                            <span style="font-size: 10pt">Edit</span>
                                                        </i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                        data-id="{{ $kategori->id }}" data-rowid="row-{{ $kategori->id }}"
                                                        data-url="{{ route('kategori.destroy', $kategori->id) }}">
                                                        <i class="fa fa-times">
                                                            <span style="font-size: 10pt">Hapus</span>
                                                        </i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center">Data tidak tersedia.</td>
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
                    $(document).on('click', '.btn-edit-kategori', function(e) {
                        e.preventDefault();

                        var id = $(this).data('id');
                        var nm_kategori = $(this).data('nm_kategori');

                        $('#edit_nm_kategori').val(nm_kategori);

                        $('#formEditKategori').attr('action', '/dashboard/kategori/' + id);
                        $('#editKategoriModal').modal('show');
                    });
                });
            </script>
        @endpush
    @endsection
