@extends('admin.template')
@section('title', 'Halaman Project')
@section('content')

<div class="row">
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Daftar Project</h5>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <a href="{{ route('admin.projects.create') }}" 
                    class="btn btn-primary mb-3">Tambah Project</a>
                    <table class="table table-bordered" id="tb_project">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Teknologi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $index => $project            )
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if ($project->image)
                                            <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}"
                                            class="img-thumbnail" style="width: 80px; height: 50px; object-fit: cover;">
                                        @else
                                            <p>No Image Available</p>
                                        @endif
                                    </td>
                                    <td>{{ $project->title }}</td>
                                    <td>{{ $project->description }}</td>
                                    <td>{{ $project->teknologi }}</td>
                                    <td>{{ $project->status }}</td>
                                    <td>
                                        <a href="{{ route('admin.projects.edit', $project->id) }}" 
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#tb_project').DataTable();
        });
    </script>
@endpush