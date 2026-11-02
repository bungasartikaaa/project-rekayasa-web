@extends('admin.template')
@section('title', 'Edit Project')
@section('content')
    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Edit Project</h5>

                    @include('admin.projects.form', [
                        'formAction' => route('admin.projects.update', $project),
                        'httpMethod' => 'PUT',
                        'project' => $project,
                        'submitLabel' => 'Simpan Perubahan',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
