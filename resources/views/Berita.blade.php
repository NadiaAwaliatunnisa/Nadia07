<x-header />

<!-- SECTION Berita -->
<section class="my-5">
    <div class="container">
        <h2 class="text-center mb-4">Berita Terbaru</h2>
        <div class="row g-4">

            @foreach ($beritas as $berita)
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src={{ $berita->gambar }} class="card-img-top" alt="Berita 1">
                        <div class="card-body">
                            <h5 class="card-title">{{ $berita->judul }}</h5>
                            
                            <a href={{ $berita->isi }} class="btn btn-danger">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- <div class="col-md-4">
                <div class="card h-100">
                    <img src="./assets/img/berita2.jpg" class="card-img-top" alt="Berita 2">
                    <div class="card-body">
                        <h5 class="card-title">Siswa SMK Negeri 4 Tasikmalaya Berhasil Meraih Juara dalam Kompetisi
                            Nasional</h5>
                        <p class="card-text">Siswa SMK Negeri 4 Tasikmalaya berhasil meraih juara dalam kompetisi
                            nasional yang diadakan beberapa waktu lalu. Prestasi ini menunjukkan dedikasi dan kerja
                            keras siswa serta dukungan dari pihak sekolah.</p>
                        <a href="#" class="btn btn-danger">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <img src="./assets/img/berita3.jpg" class="card-img-top" alt="Berita 3">
                    <div class="card-body">
                        <h5 class="card-title">SMK Negeri 4 Tasikmalaya Mengadakan Kegiatan Bakti Sosial di Lingkungan
                            Sekolah</h5>
                        <p class="card-text">SMK Negeri 4 Tasikmalaya mengadakan kegiatan bakti sosial di lingkungan
                            sekolah. Kegiatan ini melibatkan siswa, guru, dan staf sekolah untuk membersihkan dan
                            memperindah lingkungan sekitar.</p>
                        <a href="#" class="btn btn-danger">Baca Selengkapnya</a>
                        <!-- TUTUP SECTION Berita -->
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>




<x-footer />

<script src="./assets/js/bootstrap.bundle.min.js"></script>

</body>

</html>
