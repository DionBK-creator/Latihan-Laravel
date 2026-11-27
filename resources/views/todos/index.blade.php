@extends('todos.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0 fw-bold text-dark">Daftar Tugas (ToDo)</h4>
            <a href="{{ route('todos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Buat ToDo Baru
            </a>
        </div>

        @forelse($todos as $todo)
            <div class="card card-todo shadow-sm mb-3 border-0 {{ $todo->selesai ? 'bg-light' : 'bg-white' }}">
                <div class="card-body d-flex justify-content-between align-items-start">
                    <div class="d-flex align-items-start gap-3">
                        <!-- Tombol Checkbox Toggle Selesai -->
                        <form action="{{ route('todos.toggle', $todo->id) }}" method="POST" class="mt-1">
                            @csrf
                            @method('PATCH')
                            <input type="checkbox" class="form-check-input fs-5" style="cursor: pointer;"
                                   onchange="this.form.submit()" {{ $todo->selesai ? 'checked' : '' }}>
                        </form>

                        <div>
                            <h5 class="card-title mb-1 {{ $todo->selesai ? 'todo-done' : '' }}">
                                {{ $todo->judul }}
                            </h5>
                            @if($todo->keterangan)
                                <p class="card-text text-muted mb-2 {{ $todo->selesai ? 'todo-done' : '' }}">
                                    {{ $todo->keterangan }}
                                </p>
                            @endif

                            <!-- Badge Status & Tanggal Penyelesaian -->
                            <div class="small">
                                @if($todo->selesai)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Selesai pada: 
                                        {{ $todo->tanggal_selesai ? $todo->tanggal_selesai->format('d M Y, H:i') : '-' }}
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-hourglass-split me-1"></i>Belum Selesai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Hapus ToDo ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded shadow-sm">
                <i class="bi bi-clipboard-x display-4 text-muted"></i>
                <p class="mt-3 text-muted">Belum ada daftar ToDo. Klik tombol <strong>Buat ToDo Baru</strong> untuk memulai.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection