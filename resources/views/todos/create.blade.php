@extends('todos.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Buat ToDo Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('todos.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="judul" class="form-label fw-semibold">Judul ToDo <span class="text-danger">*</span></label>
                        <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" 
                               value="{{ old('judul') }}" placeholder="Contoh: Menyelesaikan Latihan Laravel" required autofocus>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="form-control" 
                                  placeholder="Tambahkan detail tugas di sini...">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="selesai" name="selesai" value="1" {{ old('selesai') ? 'checked' : '' }}>
                        <label class="form-check-label" for="selesai">
                            Tandai sudah selesai (tanggal penyelesaian akan otomatis dicatat)
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('todos.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan ToDo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection