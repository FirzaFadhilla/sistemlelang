<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - LelangKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color: #f4f7fa;">

<div class="container mt-5 pt-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary"><i class="fas fa-gavel me-2"></i>LelangKu</h2>
                <p class="text-muted">Buat akun untuk mulai menawar barang impianmu!</p>
            </div>

            <div class="card shadow-sm border-0 rounded-4 p-4">
                <form action="{{ route('register.process') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="Masukkan nama Anda">
                        @error('nama') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Aktif</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="email@contoh.com">
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. WhatsApp / HP</label>
                        <input type="number" name="hp" class="form-control @error('hp') is-invalid @enderror" value="{{ old('hp') }}" required placeholder="081234567890">
                        @error('hp') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Minimal 6 karakter">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password') <span class="text-danger small d-block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Ketik ulang password">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                        <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                    </button>
                </form>
                
                <div class="text-center mt-4">
                    <span class="text-muted">Sudah punya akun? 
                        <a href="{{ route('backend.login') }}" class="fw-bold text-decoration-none">Login di sini</a>
                    </span>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('landing') }}" class="text-muted text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda</a>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Cari semua tombol yang punya class 'toggle-password'
    document.querySelectorAll('.toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            // Ambil ID target dari atribut data-target
            var targetId = this.getAttribute('data-target');
            var inputElement = document.querySelector(targetId);
            var iconElement = this.querySelector('i');

            // Cek jika tipe saat ini adalah password
            if (inputElement.type === 'password') {
                inputElement.type = 'text'; // Ubah jadi teks biasa agar terlihat
                iconElement.classList.remove('fa-eye');
                iconElement.classList.add('fa-eye-slash'); // Ganti icon jadi mata dicoret
            } else {
                inputElement.type = 'password'; // Kembalikan jadi titik-titik
                iconElement.classList.remove('fa-eye-slash');
                iconElement.classList.add('fa-eye'); // Ganti icon jadi mata biasa
            }
        });
    });
</script>

</body>
</html>