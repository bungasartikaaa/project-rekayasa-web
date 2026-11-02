<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($httpMethod !== 'POST')
        @method($httpMethod)
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Judul Project</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $project?->title) }}"
            class="form-control @error('title') is-invalid @enderror"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
            required
        >{{ old('description', $project?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="teknologi" class="form-label">Teknologi</label>
        <input
            type="text"
            id="teknologi"
            name="teknologi"
            value="{{ old('teknologi', $project?->teknologi) }}"
            class="form-control @error('teknologi') is-invalid @enderror"
            required
        >
        @error('teknologi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Gambar (JPG, PNG, atau WEBP, maksimal 2 MB)</label>
        <div
            id="image-preview-container"
            class="mb-2 @unless ($project?->image) d-none @endunless"
            aria-live="polite"
        >
            <img
                id="image-preview"
                @if ($project?->image)
                    src="{{ asset('images/' . $project->image) }}"
                    alt="Preview gambar {{ $project->title }}"
                @else
                    alt="Preview gambar project"
                @endif
                class="img-thumbnail"
                style="max-width: 180px; max-height: 120px; object-fit: cover;"
            >
        </div>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('image') is-invalid @enderror"
        >
        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <input
            type="text"
            id="status"
            name="status"
            value="{{ old('status', $project?->status ?? 'selesai') }}"
            class="form-control @error('status') is-invalid @enderror"
            required
        >
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Batal</a>
</form>

@push('scripts')
    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        let previewUrl;

        imageInput?.addEventListener('change', (event) => {
            const [file] = event.target.files;

            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            imagePreview.src = previewUrl;
            imagePreview.alt = `Preview gambar ${file.name}`;
            imagePreviewContainer.classList.remove('d-none');
        });

        window.addEventListener('pagehide', () => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
        });
    </script>
@endpush
