<?php
// Token API GoRest
$token = 'd97dcfce514ee1838455ed5313442e7d05d8b7a857b51a37d1b81e6e7917acb5';

// Ambil ID dari parameter URL
$user_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($user_id) {
    // URL API untuk DELETE
    $url = "https://gorest.co.in/public/v2/users/$user_id";

    // Konfigurasi untuk DELETE request
    $options = [
        'http' => [
            'header' => "Authorization: Bearer $token\r\n",
            'method' => 'DELETE'
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);

    // Cek response
    if ($result === FALSE || $result === '') {
        // Cek apakah response code 204 (No Content) yang berarti sukses
        $headers = $http_response_header ?? [];
        $success = false;

        foreach ($headers as $header) {
            if (strpos($header, '204') !== false || strpos($header, '200') !== false) {
                $success = true;
                break;
            }
        }
    } else {
        $response = json_decode($result, true);
        $success = empty($response) || !isset($response['message']);
    }
} else {
    $success = false;
    $error_message = "ID User tidak valid.";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Hapus - GoRest API</title>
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

        .result-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 50px 40px;
            margin: 50px auto;
            max-width: 700px;
            text-align: center;
        }

        .success-icon {
            font-size: 100px;
            color: #28a745;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .error-icon {
            font-size: 100px;
            color: #dc3545;
        }

        .result-title {
            font-weight: 700;
            font-size: 2rem;
            margin: 20px 0;
        }

        .result-text {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .btn-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin: 25px 0;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="result-container">
            <?php if ($success): ?>
                <!-- Success -->
                <i class="bi bi-trash-fill success-icon"></i>
                <h2 class="result-title text-success">Berhasil Dihapus!</h2>
                <p class="result-text">User dengan ID <strong>#<?php echo $user_id; ?></strong> telah berhasil dihapus dari database</p>

                <div class="info-box">
                    <i class="bi bi-info-circle text-primary"></i>
                    <strong>Catatan:</strong> Data user telah dihapus secara permanen dari server GoRest dan tidak dapat dikembalikan.
                </div>

                <div class="mt-4">
                    <a href="index.php" class="btn-modern">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar User
                    </a>
                    <a href="tambah.php" class="btn-modern" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                        <i class="bi bi-plus-circle"></i> Tambah User Baru
                    </a>
                </div>

            <?php else: ?>
                <!-- Error -->
                <i class="bi bi-x-circle-fill error-icon"></i>
                <h2 class="result-title text-danger">Gagal Menghapus!</h2>
                <p class="result-text">User gagal dihapus dari database</p>

                <div class="alert alert-danger text-start">
                    <h6><i class="bi bi-exclamation-triangle"></i> Kemungkinan Penyebab:</h6>
                    <ul class="mb-0">
                        <li>User dengan ID tersebut tidak ditemukan</li>
                        <li>User sudah terhapus sebelumnya</li>
                        <li>Token API tidak valid atau expired</li>
                        <li>Koneksi internet bermasalah</li>
                        <li>Server GoRest sedang maintenance</li>
                    </ul>
                    <?php if (isset($error_message)): ?>
                        <hr>
                        <small><strong>Detail:</strong> <?php echo htmlspecialchars($error_message); ?></small>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <a href="index.php" class="btn-modern">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar User
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>