<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru - GoRest API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
        }

        .form-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 40px;
            margin: 20px auto;
            max-width: 600px;
        }

        .header-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
            text-align: center;
        }

        .header-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            border: 2px solid #e9ecef;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .form-check-label {
            margin-left: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-submit {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(17, 153, 142, 0.4);
        }

        .btn-back {
            color: #667eea;
            border: 2px solid #667eea;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back:hover {
            background: #667eea;
            color: white;
        }

        .input-icon {
            color: #667eea;
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="form-container">
            <h2 class="header-title">
                <i class="bi bi-person-plus-fill"></i> Tambah User Baru
            </h2>
            <p class="header-subtitle">Lengkapi form di bawah untuk menambahkan user baru</p>

            <form action="proses_tambah.php" method="POST">
                <!-- Nama -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="bi bi-person input-icon"></i> Nama Lengkap
                    </label>
                    <input type="text" class="form-control" id="name" name="name"
                        placeholder="Masukkan nama lengkap..." required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope input-icon"></i> Email
                    </label>
                    <input type="email" class="form-control" id="email" name="email"
                        placeholder="contoh@email.com" required>
                    <small class="text-muted">Email harus unik dan belum terdaftar</small>
                </div>

                <!-- Gender -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="bi bi-gender-ambiguous input-icon"></i> Jenis Kelamin
                    </label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="gender"
                            id="male" value="male" required>
                        <label class="form-check-label" for="male">
                            <i class="bi bi-gender-male text-primary"></i> Laki-laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender"
                            id="female" value="female" required>
                        <label class="form-check-label" for="female">
                            <i class="bi bi-gender-female text-danger"></i> Perempuan
                        </label>
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="status" class="form-label">
                        <i class="bi bi-toggle-on input-icon"></i> Status
                    </label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="">Pilih status...</option>
                        <option value="active">Active (Aktif)</option>
                        <option value="inactive">Inactive (Tidak Aktif)</option>
                    </select>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-submit mb-3">
                    <i class="bi bi-send-fill"></i> Kirim Data ke API
                </button>
            </form>

            <!-- Tombol Kembali -->
            <div class="text-center">
                <a href="index.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>