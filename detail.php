<?php
// Token API GoRest
$token = 'd97dcfce514ee1838455ed5313442e7d05d8b7a857b51a37d1b81e6e7917acb5';

// Ambil ID dari parameter URL
$user_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($user_id) {
    // URL API untuk mendapatkan detail user
    $url = "https://gorest.co.in/public/v2/users/$user_id";

    $options = [
        'http' => [
            'header' => "Authorization: Bearer $token\r\n"
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    if ($response === FALSE) {
        $error_message = "Gagal mengakses detail user. User mungkin tidak ditemukan atau API bermasalah.";
        $user = null;
    } else {
        $user = json_decode($response, true);

        if (isset($user['message'])) {
            $error_message = "User dengan ID $user_id tidak ditemukan.";
            $user = null;
        }
    }
} else {
    $error_message = "ID User tidak valid.";
    $user = null;
}

// Ambil posts dari user (jika ada)
$user_posts = [];
if ($user) {
    $posts_url = "https://gorest.co.in/public/v2/users/$user_id/posts";
    $posts_response = @file_get_contents($posts_url, false, $context);
    if ($posts_response !== FALSE) {
        $user_posts = json_decode($posts_response, true);
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail User - GoRest API</title>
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

        .detail-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 40px;
            margin: 20px auto;
            max-width: 900px;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            color: white;
            margin-bottom: 30px;
            position: relative;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border: 4px solid white;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .profile-email {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 15px;
        }

        .status-active {
            background: rgba(255, 255, 255, 0.9);
            color: #28a745;
        }

        .status-inactive {
            background: rgba(255, 255, 255, 0.9);
            color: #dc3545;
        }

        .info-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-table {
            width: 100%;
        }

        .info-table th {
            font-weight: 600;
            padding: 12px;
            width: 35%;
            color: #4a5568;
        }

        .info-table td {
            padding: 12px;
        }

        .info-table tr {
            border-bottom: 1px solid #e2e8f0;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .post-card {
            background: white;
            border-left: 4px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .post-title {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .post-body {
            color: #718096;
            line-height: 1.6;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn-modern {
            flex: 1;
            min-width: 200px;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-edit {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-delete {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #a0aec0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="detail-container">
            <?php if ($user): ?>
                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div class="profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
                    <div class="profile-email">
                        <i class="bi bi-envelope-fill"></i> <?php echo htmlspecialchars($user['email']); ?>
                    </div>
                    <div>
                        <span class="badge bg-light text-dark me-2">
                            <i class="bi bi-gender-<?php echo $user['gender']; ?>"></i>
                            <?php echo ucfirst($user['gender']); ?>
                        </span>
                        <span class="status-badge <?php echo $user['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                            <i class="bi bi-circle-fill"></i> <?php echo ucfirst($user['status']); ?>
                        </span>
                    </div>
                </div>

                <!-- Detail Information -->
                <div class="info-section">
                    <h5 class="section-title">
                        <i class="bi bi-info-circle-fill text-primary"></i> Informasi Detail
                    </h5>
                    <table class="info-table">
                        <tr>
                            <th>User ID</th>
                            <td><span class="badge bg-primary">#<?php echo $user['id']; ?></span></td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                        </tr>
                        <tr>
                            <th>Alamat Email</th>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>
                                <i class="bi bi-gender-<?php echo $user['gender']; ?>"></i>
                                <?php echo ucfirst($user['gender']); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status Akun</th>
                            <td>
                                <span class="badge <?php echo $user['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- User Posts -->
                <?php if (!empty($user_posts)): ?>
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="bi bi-file-post-fill text-success"></i>
                            Posts User (<?php echo count($user_posts); ?>)
                        </h5>
                        <?php foreach (array_slice($user_posts, 0, 5) as $post): ?>
                            <div class="post-card">
                                <div class="post-title"><?php echo htmlspecialchars($post['title']); ?></div>
                                <div class="post-body"><?php echo htmlspecialchars($post['body']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="info-section">
                        <h5 class="section-title">
                            <i class="bi bi-file-post-fill text-success"></i> Posts User
                        </h5>
                        <div class="empty-state">
                            <i class="bi bi-inbox" style="font-size: 50px;"></i>
                            <p>User ini belum memiliki posts</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="index.php" class="btn-modern btn-back">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn-modern btn-edit">
                        <i class="bi bi-pencil"></i> Edit User
                    </a>
                    <button onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')"
                        class="btn-modern btn-delete">
                        <i class="bi bi-trash"></i> Hapus User
                    </button>
                </div>

            <?php else: ?>
                <!-- Error State -->
                <div class="text-center py-5">
                    <i class="bi bi-exclamation-triangle" style="font-size: 100px; color: #fbbf24;"></i>
                    <h3 class="mt-4">User Tidak Ditemukan</h3>
                    <?php if (isset($error_message)): ?>
                        <p class="text-muted"><?php echo $error_message; ?></p>
                    <?php endif; ?>
                    <a href="index.php" class="btn-modern btn-back mt-4" style="max-width: 300px; margin: 20px auto;">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(userId, userName) {
            Swal.fire({
                title: 'Hapus User?',
                html: `Apakah Anda yakin ingin menghapus user<br><strong>${userName}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `hapus.php?id=${userId}`;
                }
            });
        }
    </script>
</body>

</html>