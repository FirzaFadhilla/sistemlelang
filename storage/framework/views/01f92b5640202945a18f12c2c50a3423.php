<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="<?php echo e(asset('assets')); ?>/"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title><?php echo $__env->yieldContent('title', ); ?></title>

    <meta name="description" content="" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="<?php echo e(asset('template/asset/assets/vendor/fonts/iconify-icons.css')); ?>" />

    <link rel="stylesheet" href="<?php echo e(asset('template/asset/assets/vendor/css/core.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('template/asset/assets/css/demo.css')); ?>" />

    <link rel="stylesheet" href="<?php echo e(asset('template/asset/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')); ?>" />
    <link rel="stylesheet" href="<?php echo e(asset('template/asset/assets/vendor/libs/apex-charts/apex-charts.css')); ?>" />

    <script src="<?php echo e(asset('template/asset/assets/vendor/js/helpers.js')); ?>"></script>
    <script src="<?php echo e(asset('template/asset/assets/js/config.js')); ?>"></script>
  </head>

  <body>
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
    <a href="<?php echo e(route('landing')); ?>" class="app-brand-link d-flex align-items-center">
        <i class="fas fa-gavel fa-3x text-primary mb-3"></i>
        <span class="app-brand-text demo menu-text fw-bold ms-2" style="text-transform: capitalize;">Lelang</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
        <i class="bx bx-chevron-left align-middle"></i>
    </a>
</div>


          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">

  <li class="menu-item active open">
    <a href="javascript:void(0);" class="menu-link menu-toggle">
      <i class="menu-icon tf-icons bx bx-home-smile"></i>
      <div class="text-truncate">Dashboards</div>
    </a>

    <ul class="menu-sub">

      
      <li class="menu-item">
        <a href="<?php echo e(route('backend.rekap.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-bar-chart-alt-2 text-primary"></i>
          <div>Dashboard</div>
        </a>
      </li>

      
      <?php if(auth()->user()->isSuperAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.user.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-group text-info"></i>
          <div>Akun</div>
        </a>
      </li>
      <?php endif; ?>

      
      <?php if(auth()->user()->isAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.item.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-box text-success"></i>
          <div>Barang Lelang</div>
        </a>
      </li>
      <?php endif; ?>

      
      <?php if(auth()->user()->isAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.transaksi.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-wallet-alt text-primary"></i>
          <div>Verifikasi Pembayaran</div>
        </a>
      </li>
      <?php endif; ?>
      
      
      <?php if(auth()->user()->isAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.kategori.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-category text-warning"></i>
          <div>Kategori</div>
        </a>
      </li>
      <?php endif; ?>

      
      <?php if(auth()->user()->isAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.titip.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-check-shield text-danger"></i>
          <div>Verifikasi Titipan</div>
        </a>
      </li>
      <?php endif; ?>

      
      <?php if(auth()->user()->isAdmin()): ?>
      <li class="menu-item">
        <a href="<?php echo e(route('backend.rekap.index')); ?>" class="menu-link">
          <i class="menu-icon tf-icons bx bx-history text-secondary"></i>
          <div>Rekap Lelang</div>
        </a>
      </li>
      <?php endif; ?>

      <?php if(auth()->user()->role == '2'): ?>
        
        <li class="menu-item">
          <a href="<?php echo e(route('customer.titip.index')); ?>" class="menu-link">
            <i class="menu-icon tf-icons bx bx-store-alt text-primary"></i>
            <div>Titip Lelang Saya</div>
          </a>
        </li>

        
        <li class="menu-item">
          <a href="<?php echo e(route('customer.bid.index')); ?>" class="menu-link">
            <i class="menu-icon tf-icons fas fa-gavel text-warning"></i>
            <div>Lelang Yang Diikuti</div>
          </a>
        </li>
      <?php endif; ?>

      <li class="menu-item <?php echo e(request()->routeIs('customer.dompet.index') ? 'active' : ''); ?>">
    <a href="<?php echo e(route('customer.dompet.index')); ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-wallet text-success"></i>
        <div>Dompet Saya</div>
    </a>
</li>

    </ul>
  </li>
</ul>
</li>
        </aside>
        <div class="layout-page">
          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <div class="navbar-nav align-items-center me-auto">
                <div class="nav-item d-flex align-items-center">
                  <span class="w-px-22 h-px-22"><i class="icon-base bx bx-search icon-md"></i></span>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none ps-1 ps-sm-2 d-md-block d-none"
                    placeholder="Search..."
                    aria-label="Search..." />
                </div>
              </div>
              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                

                <li class="nav-item navbar-dropdown dropdown-user dropdown">
  <a
    class="nav-link dropdown-toggle hide-arrow p-0"
    href="javascript:void(0);"
    data-bs-toggle="dropdown">
    <div class="avatar avatar-online">
     <img src="<?php echo e(asset('storage/img-user/' . (Auth::user()->foto ?? 'default.png'))); ?>" 
           alt="<?php echo e(Auth::user()->foto); ?>" 
           class="w-px-40 h-auto rounded-circle" 
      />
    </div>
  </a>
  <ul class="dropdown-menu dropdown-menu-end">
    <li>
      
      <a class="dropdown-item" href="">
        <div class="d-flex">
          <div class="flex-shrink-0 me-3">
            <div class="avatar avatar-online">
              <img src="<?php echo e(asset('storage/img-user/' . (Auth::user()->foto ?? 'default.png'))); ?>" alt="" class="w-px-40 h-auto rounded-circle" />
            </div>
          </div>
          <div class="flex-grow-1">
            
            <h6 class="mb-0"><?php echo e(Auth::user()->nama); ?></h6> 
            
            <small class="text-body-secondary"><?php echo e(Auth::user()->role ?? 'Admin'); ?></small> 
          </div>
        </div>
      </a>
    </li>
    <li>
      <div class="dropdown-divider my-1"></div>
    </li>
   <a class="dropdown-item" href="<?php echo e(route('backend.user.show', Auth::user()->id_akun)); ?>">
    <i class="icon-base bx bx-user icon-md me-3"></i><span>My Profile</span>
</a>
    
    <li>
      <div class="dropdown-divider my-1"></div>
    </li>
    <li>
      
      <a class="dropdown-item" href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="icon-base bx bx-power-off icon-md me-3"></i> logout</a>
    </li>
  </ul>
</li>




<form id="keluar-app" action="<?php echo e(route('backend.logout')); ?>" method="POST" class="d-none">
        <?php echo csrf_field(); ?>
    </form>
  </ul>
</li>
                </ul>
            </div>
          </nav>

          <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                  
                  
                </div>
              </div>
            </footer>
            <div class="content-backdrop fade"></div>
          </div>
          </div>
        </div>

      <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <script src="<?php echo e(asset('template/asset/assets/vendor/libs/jquery/jquery.js')); ?>"></script>
    <script src="<?php echo e(asset('template/asset/assets/vendor/libs/popper/popper.js')); ?>"></script>
    <script src="<?php echo e(asset('template/asset/assets/vendor/js/bootstrap.js')); ?>"></script>
    <script src="<?php echo e(asset('template/asset/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')); ?>"></script>
    <script src="<?php echo e(asset('template/asset/assets/vendor/js/menu.js')); ?>"></script>

    <script src="<?php echo e(asset('template/asset/assets/vendor/libs/apex-charts/apexcharts.js')); ?>"></script>

    <script src="<?php echo e(asset('template/asset/assets/js/main.js')); ?>"></script>

    <script src="<?php echo e(asset('template/asset/assets/js/dashboards-analytics.js')); ?>"></script>
    <?php echo $__env->yieldContent('scripts'); ?>

    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
<!-- sweetalert -->
<script src="<?php echo e(asset('sweetalert/sweetalert2.all.min.js')); ?>"></script>
<!-- sweetalert End -->
<!-- konfirmasi success-->
<?php if(session('success')): ?>
<script>
Swal.fire({
icon: 'success',
title: 'Berhasil!',
text: "<?php echo e(session('success')); ?>"
});
</script>
<?php endif; ?>
<!-- konfirmasi success End-->

</html><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_layouts/app.blade.php ENDPATH**/ ?>