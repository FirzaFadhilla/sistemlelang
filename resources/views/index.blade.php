<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Peternakan Arpial</title>

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,700,900" rel="stylesheet" />

    <!-- Core theme CSS (Bootstrap + Custom) -->
    <link href="{{ asset('landing/css/styles.css') }}" rel="stylesheet" />
</head>

<body id="page-top">

<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
    <div class="container px-4 px-lg-5">
        <a class="navbar-brand" href="#page-top">Peternakan Arpial</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarResponsive">
            Menu <i class="fas fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects">Rekap Peternakan</a></li>
                <li class="nav-item"><a class="nav-link" href="#signup">Kontak</a></li>
                @guest
    {{-- Jika belum login --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('backend.login') }}">Login</a>
    </li>
@endguest

@auth
    {{-- Jika sudah login --}}
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            {{ Auth::user()->nama }}
        </a>

        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="{{ route('backend.beranda') }}">
                    Dashboard
                </a>
            </li>
            <li>
                <form action="{{ route('backend.logout') }}" method="POST">
                    @csrf
                    <button class="dropdown-item" type="submit">Logout</button>
                </form>
            </li>
        </ul>
    </li>
@endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Masthead-->
<header class="masthead">
    <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
        <div class="text-center">
            <h1 class="mx-auto my-0 text-uppercase">Peternakan Arpial</h1>
            <h2 class="text-white-50 mx-auto mt-2 mb-5">Sistem Informasi Peternakan Modern</h2>
            <a class="btn btn-primary" href="#about">Jelajahi</a>
        </div>
    </div>
</header>

<!-- About-->
<section class="about-section text-center" id="about">
    <div class="container px-4 px-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-4">Tentang Sistem Peternakan</h2>
                <p class="text-white-50">
                    Website ini merupakan platform informasi peternakan yang mencakup
                    data hewan ternak, pemberian pakan, dan hasil produksi seperti susu,
                    telur, dan panen lainnya. Sistem dirancang untuk memudahkan pencatatan,
                    monitoring, dan laporan operasional peternakan.
                </p>
            </div>
        </div>

       
    </div>
</section>

<!-- Projects (Hewan, Pakan, Produksi) -->
<section class="projects-section bg-light" id="projects">
<!-- ====== Rekap Peternakan (Modern UI) ====== -->
<div class="container px-4 px-lg-5 mb-5">

    <h2 class="text-center mb-5 fw-bold">Rekap Peternakan</h2>

    <div class="row g-4">

        <!-- Total Hewan -->
        <div class="col-md-4">
            <div class="card shadow h-100 border-0 rounded-4 p-4 text-center">
                <i class="fas fa-paw fa-3x text-primary mb-3"></i>
                <h4 class="fw-bold">Total Hewan</h4>
                <h2 class="fw-bolder counter" data-count="{{ $total_ternak }}">0</h2>
                <p class="text-muted">Hewan yang tercatat di peternakan</p>
            </div>
        </div>

        <!-- Total Pakan -->
        <div class="col-md-4">
            <div class="card shadow h-100 border-0 rounded-4 p-4 text-center">
                <i class="fas fa-seedling fa-3x text-success mb-3"></i>
                <h4 class="fw-bold">Total Pemberian Pakan</h4>
                <h2 class="fw-bolder counter" data-count="{{ $total_pakan }}">0</h2>
                <p class="text-muted">Jumlah pemberian pakan yang tercatat</p>
            </div>
        </div>

        <!-- Total Produksi -->
        <div class="col-md-4">
            <div class="card shadow h-100 border-0 rounded-4 p-4 text-center">
                <i class="fas fa-egg fa-3x text-warning mb-3"></i>
                <h4 class="fw-bold">Total Hasil Produksi</h4>
                <h2 class="fw-bolder counter" data-count="{{ $total_hasil_produksi }}">0</h2>
                <p class="text-muted">Jumlah panen yang dihasilkan</p>
            </div>
        </div>

    </div>

    <!-- ====== Jenis Hewan (List) ====== -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow border-0 rounded-4 p-4">
                <h4 class="fw-bold mb-3 text-center">Jumlah Hewan per Jenis</h4>

                <ul class="list-group list-group-flush">
                    @foreach($nama_ternak as $j)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">{{ ucfirst($j->jenis) }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $j->jumlah }}</span>
                    </li>
                    @endforeach
                </ul>

            </div>
        </div>
    </div>

    <!-- ====== Grafik Rekap Peternakan ====== -->
<div class="row mt-5">
    <div class="col-lg-6">
        <div class="card shadow border-0 rounded-4 p-4">
            <h4 class="fw-bold text-center mb-3">Distribusi Hewan per Jenis</h4>
            <canvas id="chartHewan"></canvas>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow border-0 rounded-4 p-4">
            <h4 class="fw-bold text-center mb-3">Produksi per Bulan</h4>
            <canvas id="chartProduksi"></canvas>
        </div>
    </div>
</div>


</div>

</section>

<!-- Contact -->
<section class="contact-section bg-black" id="signup">
    <div class="container px-4 px-lg-5">

        <div class="row gx-4 gx-lg-5">
            <div class="col-md-4 mb-3">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-map-marked-alt text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Alamat</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">Peternakan Arpial, Jakarta</div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Email</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">
                            <a href="mailto:info@peternakan.com">info@peternakan.com</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card py-4 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-mobile-alt text-primary mb-2"></i>
                        <h4 class="text-uppercase m-0">Telepon</h4>
                        <hr class="my-4 mx-auto" />
                        <div class="small text-black-50">+62 812-3456-7890</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="social d-flex justify-content-center">
            <a class="mx-2" href="#"><i class="fab fa-facebook-f"></i></a>
            <a class="mx-2" href="#"><i class="fab fa-instagram"></i></a>
            <a class="mx-2" href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer bg-black small text-center text-white-50">
    <div class="container">Copyright © Peternakan Arpial {{ date('Y') }}</div>
</footer>

<!-- Bootstrap + custom scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('landing/js/scripts.js') }}"></script>

<script>
    // Counter Animation
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {
        let target = +counter.getAttribute('data-count');
        let count = 0;
        let speed = 20; // animation speed

        function updateCount() {
            if (count < target) {
                count += Math.ceil(target / 100);
                counter.innerText = count;
                setTimeout(updateCount, speed);
            } else {
                counter.innerText = target;
            }
        }

        updateCount();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ========== Pie Chart: Hewan per Jenis ==========
    const ctxHewan = document.getElementById('chartHewan');

    new Chart(ctxHewan, {
        type: 'pie',
        data: {
            labels: @json($nama_ternak->pluck('jenis')),
            datasets: [{
                data: @json($nama_ternak->pluck('jumlah')),
                borderWidth: 1
            }]
        }
    });

    // ========== Bar Chart: Produksi per Bulan ==========
    const ctxProduksi = document.getElementById('chartProduksi');

    new Chart(ctxProduksi, {
        type: 'bar',
        data: {
            labels: @json($produksi_per_bulan->pluck('bulan')),
            datasets: [{
                label: "Produksi",
                data: @json($produksi_per_bulan->pluck('total')),
                borderWidth: 1
            }]
        }
    });
</script>



</body>
</html>
