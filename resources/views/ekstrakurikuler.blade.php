<x-header/>

      <!-- section ekstrakurikuler -->
      <div class="container">
          <div class="row my-5">
            <div class="col-lg-12 text-center">
              <div class="card text-center bg-danger-subtle">
                <h2>Ekstrakurikuler</h2>
                <p style="text-align: justify-content-center;">Sekolah kami memiliki beberapa Ekstrakulikuler yang tersedia</p>
              </div>
            </div>
          </div>
    
      <div class="container">
        <div class="row justify-content-center">
          @foreach ($ekskul as $item )
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                {-- gambar --}
                <img class="rounded-circle mb-3" width="50%" src={{ $item->gambar }} alt="">
                {-- judul --}
                <h4>{{ $item->judul }}</h4>
              </div>
            </div>
          </div>
          @endforeach
        
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul2.jpg" alt="">
                <h4>IT Club</h4>
              </div>
            </div>
          </div>

          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul3.jpg" alt="">
                <h4>Perisai Diri</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul4.jpg" alt="">
                <h4>Bulu Tangkis</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul5.jpg" alt="">
                <h4>Futsal</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul6.jpg" alt="">
                <h4>Cinematografi</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul7.jpg" alt="">
                <h4>Pramuka</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul8.jpg" alt="">
                <h4>PMR</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul9.jpg" alt="">
                <h4>PKS</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul10.jpg" alt="">
                <h4>Seni</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul11.jpg" alt="">
                <h4>Paskibra</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul12.jpg" alt="">
                <h4>PLH</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul13.jpg" alt="">
                <h4>Laskar Pusaka</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul14.jpg" alt="">
                <h4>Sepak Bola</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul15.jpg" alt="">
                <h4>Volly</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul16.jpg" alt="">
                <h4>Basket</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul17.jpg" alt="">
                <h4>Rohis</h4>
              </div>
            </div>
          </div>
          <div class="col-lg-3">
            <div class="card text-center mt-5">
              <div class="card-body bg-danger-subtle shadow">
                <img class="rounded-circle" width="50%" src="./assets/img/eskul18.jpg" alt="">
                <h4>Boxing</h4>
              </div>
            </div>
          </div> --}}
          
        </div>
        </div>
        </div>
      </div>
      <!-- tutup section ekstrakurikuler -->

      
  

<x-footer/>

<script src="./vendor/bs/bs.bundle.min.js"></script>
</body>
</html>