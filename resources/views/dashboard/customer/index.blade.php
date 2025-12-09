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
                                Tambah Customer
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Modal Tambah Customer -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Customer</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahCustomer" action="{{ route('customer.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan Customer baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Customer</b></label>
                                                        <input name="nama" type="text"
                                                            class="form-control @error('nama') is-invalid @enderror"
                                                            placeholder="Masukkan Nama Customer" value="{{ old('nama') }}"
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
                                                        <input name="no_telepon" type="text"
                                                            class="form-control @error('no_telepon') is-invalid @enderror"
                                                            placeholder="Masukkan Nomor Telepon"
                                                            value="{{ old('no_telepon') }}" required />
                                                        @error('no_telepon')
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
                                            <button type="submit" id="btnSubmitCustomer" class="btn btn-primary">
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

                        <!-- Modal Edit Customer -->
                        <div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Customer</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditCustomer" method="POST">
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
                                                        <input name="no_telepon" id="edit_no_telepon" type="text"
                                                            class="form-control" @error('no_telepon') is-invalid @enderror
                                                            required />
                                                        @error('no_telepon')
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
                                    @forelse ($customers as $customer)
                                        <tr id="row-{{ $customer->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $customer->nama }}</td>
                                            <td>{{ $customer->email }}</td>
                                            <td>{{ $customer->alamat }}</td>
                                            <td>{{ $customer->no_telepon }}</td>
                                            <td>{{ $customer->contact_person }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="#" class="btn btn-warning btn-edit-customer btn-sm text-white"
                                                        data-id="{{ $customer->id }}" data-nama="{{ $customer->nama }}"
                                                        data-email="{{ $customer->email }}"
                                                        data-alamat="{{ $customer->alamat }}"
                                                        data-no_telepon="{{ $customer->no_telepon }}"
                                                        data-contact_person="{{ $customer->contact_person }}"
                                                        data-bs-toggle="tooltip" style="margin-right: 1em" title="Edit">
                                                        <i class="fa fa-edit">
                                                            <span style="font-size: 10pt">Edit</span>
                                                        </i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                        data-id="{{ $customer->id }}"
                                                        data-rowid="row-{{ $customer->id }}"
                                                        data-url="{{ route('customer.destroy', $customer->id) }}">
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
                    $(document).on('click', '.btn-edit-customer', function(e) {
                        e.preventDefault();

                        var id = $(this).data('id');
                        var nama = $(this).data('nama');
                        var email = $(this).data('email');
                        var alamat = $(this).data('alamat');
                        var no_telepon = $(this).data('no_telepon');
                        var contact_person = $(this).data('contact_person');

                        $('#edit_nama').val(nama);
                        $('#edit_email').val(email);
                        $('#edit_alamat').val(alamat);
                        $('#edit_no_telepon').val(no_telepon);
                        $('#edit_contact_person').val(contact_person);

                        $('#formEditCustomer').attr('action', '/dashboard/customer/' + id);
                        $('#editCustomerModal').modal('show');
                    });
                });
            </script>
        @endpush
    @endsection
