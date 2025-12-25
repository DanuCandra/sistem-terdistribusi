<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Token API GoRest
    $token = 'd97dcfce514ee1838455ed5313442e7d05d8b7a857b51a37d1b81e6e7917acb5';

    // Ambil data dari Form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];

    // URL API GoRest untuk POST
    $url = 'https://gorest.co.in/public/v2/users';

    // Siapkan data yang akan dikirim
    $data_kirim = [
        'name' => $name,
        'email' => $email,
        'gender' => $gender,
        'status' => $status
    ];

    // Konfigurasi untuk pengiriman data
    $options = [
        'http' => [
            'header' => "Content-type: application/json\r\n" .
                "Authorization: Bearer $token\r\n",
            'method' => 'POST',
            'content' => json_encode($data_kirim)
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);

    if ($result === FALSE) {
        $error = error_get_last();
        $error_message = isset($error['message']) ? $error['message'] : 'Unknown error';
    } else {
        $response = json_decode($result, true);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pengiriman Data - GoRest API</title>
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
            animation: checkmark 0.6s ease-in-out;
        }

        @keyframes checkmark {
            0% {
                transform: scale(0);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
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

        .data-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin: 30px 0;
            text-align: left;
        }

        .data-table {
            width: 100%;
            margin-top: 15px;
        }

        .data-table th {
            font-weight: 600;
            padding: 10px;
            background: white;
            border-radius: 8px;
        }

        .data-table td {
            padding: 10px;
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

        .btn-outline {
            border: 2px solid #667eea;
            color: #667eea;
            background: white;
        }

        .btn-outline:hover {
            background: #667eea;
            color: white;
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="result-container">
            <?php if (isset($response) && isset($response['id'])): ?>
                <!-- Success -->
                <i class="bi bi-check-circle-fill success-icon"></i>
                <h2 class="result-title text-success">Berhasil!</h2>
                <p class="result-text">Data user berhasil ditambahkan ke server GoRest API</p>

                <div class="data-card">
                    <h5 class="mb-3">
                        <i class="bi bi-info-circle text-primary"></i> Detail User yang Dibuat:
                    </h5>
                    <table class="data-table table table-borderless">
                        <tr>
                            <th width="35%">User ID</th>
                            <td><span class="badge bg-primary"><?php echo $response['id']; ?></span></td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td><?php echo htmlspecialchars($response['name']); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo htmlspecialchars($response['email']); ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                <i class="bi bi-gender-<?php echo $response['gender']; ?>"></i>
                                <?php echo ucfirst($response['gender']); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge <?php echo $response['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($response['status']); ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="alert alert-info text-start">
                    <i class="bi bi-info-circle"></i> <strong>Catatan:</strong>
                    Data berhasil tersimpan di server GoRest. Anda dapat melihat detail lengkap user ini.
                </div>

                <div class="mt-4">
                    <a href="detail.php?id=<?php echo $response['id']; ?>" class="btn-modern">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                    <a href="index.php" class="btn-modern btn-outline">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                    <a href="tambah.php" class="btn-modern btn-success-custom">
                        <i class="bi bi-plus-circle"></i> Tambah Lagi
                    </a>
                </div>

            <?php else: ?>
                <!-- Error -->
                <i class="bi bi-x-circle-fill error-icon"></i>
                <h2 class="result-title text-danger">Gagal!</h2>
                <p class="result-text">Data user gagal ditambahkan ke server GoRest API</p>

                <div class="alert alert-danger text-start">
                    <h6><i class="bi bi-exclamation-triangle"></i> Kemungkinan Penyebab:</h6>
                    <ul class="mb-0">
                        <li>Email sudah terdaftar di sistem GoRest</li>
                        <li>Token API tidak valid atau expired</li>
                        <li>Koneksi internet bermasalah</li>
                        <li>Server GoRest sedang maintenance</li>
                    </ul>
                    <?php if (isset($error_message)): ?>
                        <hr>
                        <small><strong>Detail Error:</strong> <?php echo htmlspecialchars($error_message); ?></small>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <a href="tambah.php" class="btn-modern">
                        <i class="bi bi-arrow-repeat"></i> Coba Lagi
                    </a>
                    <a href="index.php" class="btn-modern btn-outline">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>