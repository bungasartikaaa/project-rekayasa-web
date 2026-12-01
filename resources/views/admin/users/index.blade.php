@extends('admin.template')
@section('title', ($adminMode ?? false) ? 'Atur Admin' : 'Halaman Users')
@section('content')

@php
    $adminMode = $adminMode ?? false;
@endphp

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Judul dan Tombol --}}
                <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
                    <h5 class="card-title mb-0">{{ $adminMode ? 'Data Admin' : 'Data User' }}</h5>

                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" id="btnAdd">Tambah {{ $adminMode ? 'Admin' : 'User' }}</button>
                    </div>
                </div>

                {{-- Tabel Project --}}
                <table class="table table-bordered" id="tb_user">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8">
                        <small class="text-muted" id="passwordHint">Minimal 8 karakter.</small>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                    @unless ($adminMode)
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="role" name="role">
                    </div>
                    @else
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="admin" disabled>
                    </div>
                    @endunless
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const adminMode = @json($adminMode);
        const apiBase = adminMode ? @json(url('/api/admins')) : @json(url('/api/users'));
        const listUrl = adminMode ? @json(route('list-admins')) : @json(route('list-users'));

        const table = $('#tb_user').DataTable({
            ajax: {
                url: listUrl,
                dataSrc: "data",
                method: "GET",
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN
                }
            },
            columns: [{
                data: null,
                render: function(data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'name'
            },
            {
                data: 'email'
            },
            {
                data: 'phone'
            },
            {
                data: 'address'
            },
            {
                data: 'role'
            },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Delete</button>
                    `;
                }
            }
            ],
            initComplete: function(settings, json) {
                if (json.message) {
                    toastr.success(json.message);
                }
            },
            error: function(xhr, error, thrown) {
                toastr.error('Data gagal dimuat.');
            },
        });

        function authHeaders() {
            return {
                'Authorization': 'Bearer ' + API_TOKEN,
                'Accept': 'application/json'
            };
        }

        $('#btnAdd').on('click', function() {
            $('#userForm')[0].reset();
            $('#user_id').val('');
            $('#password').prop('required', true);
            $('#passwordHint').text('Minimal 8 karakter.');
            $('#userModalLabel').text(adminMode ? 'Tambah Admin' : 'Tambah User');
            $('#btnSave').text('Simpan');
            $('#userModal').modal('show');
        });

        $('#tb_user').on('click', '.btn-edit', function() {
            const id = $(this).data('id');

            $.ajax({
                url: `${apiBase}/${id}`,
                method: 'GET',
                headers: authHeaders(),
                success: function(response) {
                    const user = response.data;
                    $('#user_id').val(user.id);
                    $('#name').val(user.name);
                    $('#email').val(user.email);
                    $('#password').val('').prop('required', false);
                    $('#passwordHint').text('Kosongkan jika password tidak ingin diubah.');
                    $('#phone').val(user.phone || '');
                    $('#address').val(user.address || '');
                    if (!adminMode) {
                        $('#role').val(user.role || '');
                    }
                    $('#userModalLabel').text(adminMode ? 'Edit Admin' : 'Edit User');
                    $('#btnSave').text('Perbarui');
                    $('#userModal').modal('show');
                },
                error: function() {
                    toastr.error('Data user gagal diambil.');
                }
            });
        });

        $('#userForm').on('submit', function(event) {
            event.preventDefault();

            const id = $('#user_id').val();
            const payload = {
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                address: $('#address').val()
            };

            if (!adminMode) {
                payload.role = $('#role').val();
            }

            if ($('#password').val()) {
                payload.password = $('#password').val();
            }

            $('#btnSave').prop('disabled', true);

            $.ajax({
                url: id ? `${apiBase}/${id}` : apiBase,
                method: id ? 'PUT' : 'POST',
                headers: authHeaders(),
                data: payload,
                success: function(response) {
                    $('#userModal').modal('hide');
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const messages = Object.values(xhr.responseJSON.errors || {})
                            .flat()
                            .join('<br>');
                        toastr.error(messages);
                    } else {
                        toastr.error(xhr.responseJSON?.message || 'Operasi user gagal.');
                    }
                },
                complete: function() {
                    $('#btnSave').prop('disabled', false);
                }
            });
        });

        $('#tb_user').on('click', '.btn-delete', function() {
            const id = $(this).data('id');

            if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                return;
            }

            $.ajax({
                url: `${apiBase}/${id}`,
                method: 'DELETE',
                headers: authHeaders(),
                success: function(response) {
                    toastr.success(response.message);
                    table.ajax.reload(null, false);
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.message || 'User gagal dihapus.');
                }
            });
        });
    });
</script>
@endpush