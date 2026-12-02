@extends('layouts.app')

@section('title','Project')

@section('content')
<div class="container flex-grow-1">
    <div class="mb-4 text-center">
        <h2 class="fw-bold">Portofolio Project</h2>
        <p class="text-muted">Daftar Project yang dikerjakan oleh mahasiswa</p>
    </div>

    <form method="GET" action="{{ route('project.index') }}" class="mx-auto mb-4" style="max-width: 640px;">
        <div class="input-group">
            <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari berdasarkan Title, Description dan Teknologi" aria-label="Cari project">
            <button class="btn btn-primary" type="submit">Cari</button>
            @if ($search !== '')
                <a href="{{ route('project.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="row g-4">
        @forelse ($projects as $project)

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ str_starts_with($project->image ?? '', 'http') ? $project->image : (str_contains($project->image ?? '', '/') ? asset('storage/' . $project->image) : asset('images/' . Str::replaceLast('.jgp', '.jpg', $project->image))) }}" alt="" class="card-img-top"
                    style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title mb-4">{{ $project->title }}</h5>
                    <span class="badge bg-success">{{ $project->status }}</span>
                    <p class="card-text">{{ Str::limit($project->description,50) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <div class="mb-2">
                        <small>Tech : {{ $project->teknologi }}</small>
                    </div>
                    <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary w-100">Detail Project</a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center text-muted py-4">Tidak ada project yang cocok dengan pencarian.</div>
        @endforelse
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 gap-2">
        <small class="text-muted">Showing {{ $projects->firstItem() ?? 0 }} to {{ $projects->lastItem() ?? 0 }} of {{ $projects->total() }} results</small>
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
