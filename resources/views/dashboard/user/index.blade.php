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
                                Tambah Pengguna
                            </button>
                        </div>
                    </div>
                    <div class="card-body">

                        <!-- Modal Tambah Pengguna -->
                        <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Tambah Pengguna</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formTambahPengguna" action="{{ route('user.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <p class="small">
                                                Isi formulir berikut untuk menambahkan pengguna baru!
                                            </p>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Username</b></label>
                                                        <input name="username" type="text"
                                                            class="form-control @error('username') is-invalid @enderror"
                                                            placeholder="Masukkan Username" value="{{ old('username') }}"
                                                            required />
                                                        @error('username')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label><b>Nama</b></label>
                                                        <input name="name" type="text"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            placeholder="Masukkan Nama" value="{{ old('name') }}"
                                                            required />
                                                        @error('name')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Password</b></label>
                                                        <input name="password" type="password"
                                                            class="form-control @error('password') is-invalid @enderror"
                                                            placeholder="Masukkan password" 
                                                            required />
                                                        @error('password')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Role Pengguna</b></label>
                                                        <select id="roleSelect" name="role_id"
                                                            class="form-control select2 @error('role_id') is-invalid @enderror"
                                                            required>
                                                            <option></option>
                                                            @foreach ($roles as $role)
                                                                <option value="{{ $role->id }}"
                                                                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                                    {{ $role->role }}
                                                                </option>
                                                            @endforeach
                                                        </select>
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
                                            <button type="submit" id="btnSubmitUser" class="btn btn-primary">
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

                        <!-- Modal Edit User -->
                        <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title">
                                            <span class="fw-mediumbold">Edit Pengguna</span>
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="formEditUser" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Username</b></label>
                                                        <input name="username" id="edit_username" type="text"
                                                            class="form-control @error('username') is-invalid @enderror"
                                                            required />
                                                        @error('username')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Nama</b></label>
                                                        <input name="name" id="edit_name" type="text"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            required />
                                                        @error('name')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Password</b></label>
                                                        <input name="password" id="edit_password" type="password"
                                                            class="form-control @error('password') is-invalid @enderror"
                                                            placeholder="Biarkan kosong jika tidak ingin mengubah password" />
                                                        @error('password')
                                                            <div class="invalid-feedback">
                                                                {{ $message }}
                                                            </div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group ">
                                                        <label><b>Role Pengguna</b></label>
                                                        <select id="edit_role" name="role_id"
                                                            class="form-control form-select @error('role_id') is-invalid @enderror"
                                                            required>
                                                            @foreach ($roles as $role)
                                                                <option></option>
                                                                @if (old('role_id', $role->role_id) == $role->id)
                                                                    <option value="{{ $role->id }}" selected>
                                                                        {{ $role->role }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $role->id }}">
                                                                        {{ $role->role }}</option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                        @error('role_id')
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
                                        <th>Username</th>
                                        <th>Nama</th>
                                        <th>Role Pengguna</th>
                                        <th style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $user)
                                        <tr id="row-{{ $user->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $user->username }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->role->role }}</td>
                                            <td>
                                                <div class="form-button-action">
                                                    <a href="#" class="btn btn-warning btn-edit-user btn-sm text-white"
                                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                                        data-username="{{ $user->username }}"
                                                        data-role="{{ $user->role_id }}" data-bs-toggle="tooltip"
                                                        title="Edit" style="margin-right: 1em">
                                                        <i class="fa fa-edit">
                                                            <span style="font-size: 10pt">Edit</span>
                                                        </i>
                                                    </a>
                                                    <button type="button" class="btn btn-danger btn-delete btn-sm"
                                                        data-id="{{ $user->id }}"
                                                        data-rowid="row-{{ $user->id }}"
                                                        data-url="{{ route('user.destroy', $user->id) }}">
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
                $(document).on('click', '.btn-edit-user', function(e) {
                    e.preventDefault();

                    var id = $(this).data('id');
                    var username = $(this).data('username');
                    var name = $(this).data('name');

                    var role = $(this).data('role');


                    $('#edit_username').val(username);
                    $('#edit_name').val(name);
                    $('#edit_password').val('');
                    $('#edit_role').val(role).trigger('change');


                    $('#formEditUser').attr('action', '/dashboard/user/' + id);
                    $('#editUserModal').modal('show');
                });
            });
        </script>
    @endpush
@endsection
