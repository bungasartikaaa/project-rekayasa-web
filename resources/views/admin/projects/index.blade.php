```blade
@extends('admin.template')
@section('title', 'Halaman Project')
@section('content')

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
                    <h5 class="card-title mb-0">Data Project</h5>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.projects.pdf') }}"
                           class="btn btn-danger btn-sm">
                            Export PDF
                        </a>

                        <a href="{{ route('admin.projects.create') }}"
                           class="btn btn-primary btn-sm">
                            Tambah Data
                        </a>
                    </div>
                </div>

                {{-- Tabel Project --}}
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
                        @foreach ($projects as $index => $project)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    @if ($project->image)
                                        <img src="{{ asset('images/' . $project->image) }}"
                                             alt="{{ $project->title }}"
                                             class="img-thumbnail"
                                             style="width: 80px; height: 50px; object-fit: cover;">
                                    @else
                                        <p>No Image Available</p>
                                    @endif
                                </td>

                                <td>{{ $project->title }}</td>
                                <td>{{ $project->description }}</td>
                                <td>{{ $project->teknologi }}</td>
                                <td>{{ $project->status }}</td>

                                <td>
                                    <a href="{{ route('admin.projects.pdfSingle', $project->id) }}"
                                       class="btn btn-info btn-sm"
                                       target="_blank">
                                        PDF
                                    </a>

                                    <a href="{{ route('admin.projects.edit', $project->id) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.projects.destroy', $project->id) }}"
                                          method="POST"
                                          style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">
                                            Hapus
                                        </button>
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

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_project').DataTable();
    });
</script>
@endpush
```