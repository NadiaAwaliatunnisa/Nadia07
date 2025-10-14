<x-header/>

  <!-- SECTION Galeri -->
   <div class="container">
  <div class="row my-5">
    <div class="col-lg-12 text-center">
      <div class="card text-center bg-danger-subtle">
        <h2>Galeri</h2>
      </div>
    </div>
  </div>

  <!-- Mulai Galeri Foto -->
  <div class="row g-4">
    <!-- poto 1 -->
    @foreach ( $galeris as $galeri )
    <div class="col-6 col-md-4 col-lg-3">
        <img width="100%" src={{ $galeri->foto }} class="gallery-img" alt="">
    </div>
    @endforeach
    
    

  </div>
</div>
  <!-- TUTUP SECTION Galeri -->
  


<x-footer/>

<script src="./vendor/bs/bs.bundle.min.js"></script>
</body>
</html>