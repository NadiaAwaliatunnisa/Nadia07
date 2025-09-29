<x-header/>

<div class="container">
    <h2>Berita</h2>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <p><strong>judul</strong><br>{{ $berita->judul }}</p>
    <p><strong>isi</strong><br>{{ $berita->isi }}</p>
       
    <a href="{{ route('berita.index') }}" class="btn btn-primary">Kembali ke Daftar Berita</a>
</div>c