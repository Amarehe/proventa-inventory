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
                                data-bs-target="#addRowModal">
                                <i class="fa fa-plus"></i>
                                Tambah Supplier
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Modal Tambah Supplier -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Supplier</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahSupplier" action="{{ route('supplier.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan supplier baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Supplier</b></label>
                                                        <input name="nama" type="text"
                                                            class="form-control @error('nama') is-invalid @enderror"
                                                            placeholder="Masukkan Nama Supplier" value="{{ old('nama') }}"
                                                            required />
                                                        @error('nama')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Email</b></label>
                                                        <input name="email" type="email"
                                                            class="form-control @error('email') is-invalid @enderror"
                                                            placeholder="Masukkan Email" value="{{ old('email') }}"
                                                            required />
                                                        @error('email')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Alamat</b></label>
                                                        <input name="alamat" type="text"
                                                            class="form-control @error('alamat') is-invalid @enderror"
                                                            placeholder="Masukkan Alamat" value="{{ old('alamat') }}"
                                                            required />
                                                        @error('alamat')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>No Telepon</b></label>
                                                        <input name="no_telp" type="text"
                                                            class="form-control @error('no_telp') is-invalid @enderror"
                                                            placeholder="Masukkan Nomor Telepon"
                                                            value="{{ old('no_telp') }}" required />
                                                        @error('no_telp')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Contact Person</b></label>
                                                        <input name="contact_person" type="text"
                                                            class="form-control @error('contact_person') is-invalid @enderror"
                                                            placeholder="Masukkan Contact Person"
                                                            value="{{ old('contact_person') }}" required />
                                                        @error('contact_person')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="btnSubmitSupplier" class="btn btn-primary">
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

                        <!-- Modal Edit Supplier -->
                        <div class="modal fade" id="editSupplierModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Supplier</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditSupplier" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Nama</b></label>
                                                        <input name="nama" id="edit_nama" type="text"
                                                            class="form-control" @error('nama') is-invalid @enderror
                                                            required />
                                                        @error('nama')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Email</b></label>
                                                        <input name="email" id="edit_email" type="email"
                                                            class="form-control" @error('email') is-invalid @enderror
                                                            required />
                                                        @error('email')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Alamat</b></label>
                                                        <input name="alamat" id="edit_alamat" type="text"
                                                            class="form-control" @error('alamat') is-invalid @enderror
                                                            required />
                                                        @error('alamat')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>No Telepon</b></label>
                                                        <input name="no_telp" id="edit_no_telp" type="text"
                                                            class="form-control" @error('no_telp') is-invalid @enderror
                                                            required />
                                                        @error('no_telp')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Contact Person</b></label>
                                                        <input name="contact_person" id="edit_contact_person"
                                                            type="text" class="form-control"
                                                            @error('contact_person') is-invalid @enderror required />
                                                        @error('contact_person')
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
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Alamat</th>
                                        <th>Nomor Telepon</th>
                                        <th>Contact Person</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($suppliers as $supplier)
                                        <tr id="row-{{ $supplier->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $supplier->nama }}</td>
                                            <td>{{ $supplier->email }}</td>
                                            <td>{{ $supplier->alamat }}</td>
                                            <td>{{ $supplier->no_telp }}</td>
                                            <td>{{ $supplier->contact_person }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="#" class="btn btn-warning btn-edit-supplier btn-sm text-white"
                                                        data-id="{{ $supplier->id }}" data-nama="{{ $supplier->nama }}"
                                                        data-email="{{ $supplier->email }}"
                                                        data-alamat="{{ $supplier->alamat }}"
                                                        data-no_telp="{{ $supplier->no_telp }}"
                                                        data-contact_person="{{ $supplier->contact_person }}"
                                                        data-bs-toggle="tooltip" title="Edit" style="margin-right: 1em">
                                                        <i class="fa fa-edit">
                                                            <span style="font-size: 10pt">Edit</span>
                                                        </i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                        data-id="{{ $supplier->id }}"
                                                        data-rowid="row-{{ $supplier->id }}"
                                                        data-url="{{ route('supplier.destroy', $supplier->id) }}">
                                                        <i class="fa fa-times">
                                                            <span style="font-size: 10pt">Hapus</span>
                                                        </i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Data tidak tersedia.</td>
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
                    $(document).on('click', '.btn-edit-supplier', function(e) {
                        e.preventDefault();

                        var id = $(this).data('id');
                        var nama = $(this).data('nama');
                        var email = $(this).data('email');
                        var alamat = $(this).data('alamat');
                        var no_telp = $(this).data('no_telp');
                        var contact_person = $(this).data('contact_person');

                        $('#edit_nama').val(nama);
                        $('#edit_email').val(email);
                        $('#edit_alamat').val(alamat);
                        $('#edit_no_telp').val(no_telp);
                        $('#edit_contact_person').val(contact_person);

                        $('#formEditSupplier').attr('action', '/dashboard/supplier/' + id);
                        $('#editSupplierModal').modal('show');
                    });
                });
            </script>
        @endpush
    @endsection
