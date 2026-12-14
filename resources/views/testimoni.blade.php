@extends('layouts.app')


@if(session('success'))
    <script>alert("{{ session('success') }}");</script>
@endif

<div class="container py-5">
    <br>
    <br>
    <h4 class="mb-2">Testimoni Pelanggan</h4>
    <div class="row">
        <div class="col-md-4 mb-4">
            <h5>{{ $edit ? 'Edit Testimoni' : 'Simpan Testimoni' }}</h5>
            
            <form method="POST" action="{{ $edit ? route('testimoni.ubah', $edit->id) : route('testimoni.simpan') }}">
                @csrf
                @if($edit)
                    @method('PUT')
                @endif

                <div class="mb-2">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $edit->nama ?? '' }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Rating Pelanggan</label>
                    <select name="rating" class="form-select">
                        <option value="5" {{ ($edit->rating ?? 5) == 5 ? 'selected' : '' }}>Bintang 5 (&#9733;&#9733;&#9733;&#9733;&#9733;)</option>
                        <option value="4" {{ ($edit->rating ?? '') == 4 ? 'selected' : '' }}>Bintang 4 (&#9733;&#9733;&#9733;&#9733;)</option>
                        <option value="3" {{ ($edit->rating ?? '') == 3 ? 'selected' : '' }}>Bintang 3 (&#9733;&#9733;&#9733;)</option>
                        <option value="2" {{ ($edit->rating ?? '') == 2 ? 'selected' : '' }}>Bintang 2 (&#9733;&#9733;)</option>
                        <option value="1" {{ ($edit->rating ?? '') == 1 ? 'selected' : '' }}>Bintang 1 (&#9733;)</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Isi Testimoni</label>
                    <textarea name="isi" class="form-control" required>{{ $edit->isi ?? '' }}</textarea>
                </div>

                @if($edit)
                    <button type="submit" class="btn btn-warning">Edit</button>
                    <a href="{{ route('testimoni') }}" class="btn btn-secondary">Batal</a>
                @else
                    <button type="submit" class="btn btn-primary">Kirim</button>
                @endif
            </form>

            <div class="align-items-center text-center mt-4">
                <div>
                    <h5 class="fw-bold">
                        Saran dari pengunjung: 
                        <span>{{ $total_komentar }}</span>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @foreach($data as $row)
                <div class="card mb-2">
                    <div class="card-body">
                        <div class="text-warning mb-2">
                            {!! str_repeat('&#9733;', (int)($row->rating ?? 5)) !!}
                        </div>
                        <h5 class="card-title">{{ $row->nama }}</h5>
                        <p class="card-text">{{ $row->isi }}</p>
                        
                        <a href="{{ route('testimoni', ['edit' => $row->id]) }}" class="btn btn-warning">Edit</a>
                        
                        <form action="{{ route('testimoni.hapus', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<a href="http://wa.me/6287834989024?text=Halo,%20saya%20ingin%20mendaftar%20kursus." target="_blank" data-bs-toggle="modal" data-bs-target="#modalWA" class="btn btn-success rounded-circle bottom-0 end-0 m-4 d-flex justify-content-center align-items-center position-fixed" style="width: 50px; height: 50px; font-size: 23px; z-index: 1080;" title="Hubungi Kami">
    <i class="bi bi-whatsapp"></i>
</a>
