@extends('admin.template')
@section('title', 'Tambah Project')
@section('content')
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Tambah Project</h5>

                    @include('admin.projects.form', [
                        'formAction' => route('admin.projects.store'),
                        'httpMethod' => 'POST',
                        'project' => null,
                        'submitLabel' => 'Simpan Project',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
