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
                                Tambah role 
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Modal Tambah Role -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Role Baru</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahrole" action="{{ route('role.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan role user baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Role </b></label>
                                                        <input name="role" type="text"
                                                            class="form-control @error('role') is-invalid @enderror"
                                                            placeholder="Masukkan Nama role "
                                                            value="{{ old('role') }}" required />
                                                        @error('role')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" id="btnSubmitrole" class="btn btn-primary">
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

                        <!-- Modal Edit role  -->
                        <div class="modal fade" id="editRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Role </span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditRole" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama Role </b></label>
                                                        <input name="role" id="edit_role" type="text"
                                                            class="form-control" @error('role') is-invalid @enderror
                                                            required />
                                                        @error('role')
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
                                        <th style="width: 10%">No</th>
                                        <th>Nama Role </th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($roles as $role )
                                        <tr id="row-{{ $role->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $role->role }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="#" class="btn btn-warning btn-edit-role btn-sm text-white"
                                                        data-id="{{ $role->id }}"
                                                        data-role="{{ $role->role }}" data-bs-toggle="tooltip"
                                                        title="Edit" style="margin-right: 1em">
                                                        <i class="fa fa-edit">
                                                            <span style="font-size: 10pt">Edit</span>
                                                        </i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                        data-id="{{ $role->id }}" data-rowid="row-{{ $role->id }}"
                                                        data-url="{{ route('role.destroy', $role->id) }}">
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
                    $(document).on('click', '.btn-edit-role', function(e) {
                        e.preventDefault();

                        var id = $(this).data('id');
                        var role = $(this).data('role');

                        $('#edit_role').val(role);

                        $('#formEditRole').attr('action', '/dashboard/role/' + id);
                        $('#editRoleModal').modal('show');
                    });
                });
            </script>
        @endpush
    @endsection
