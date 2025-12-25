<?php
// Token API GoRest
$token = 'd97dcfce514ee1838455ed5313442e7d05d8b7a857b51a37d1b81e6e7917acb5';

// Ambil keyword pencarian jika ada
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

// Ambil halaman saat ini (default halaman 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10; // Jumlah data per halaman

// URL API GoRest dengan pagination
$url = "https://gorest.co.in/public/v2/users?page=$page&per_page=$per_page";

// Konfigurasi header untuk GET request
$options = [
    'http' => [
        'header' => "Authorization: Bearer $token\r\n"
    ]
];

$context = stream_context_create($options);

// Ambil data dari API
$response = @file_get_contents($url, false, $context);

// Cek apakah API berhasil diakses
if ($response === FALSE) {
    $error_message = "Gagal mengakses API GoRest. Silakan cek koneksi internet atau token API Anda.";
    $data_users = [];
} else {
    // Decode JSON menjadi array PHP
    $data_users = json_decode($response, true);

    // Filter data jika ada pencarian
    if (!empty($keyword)) {
        $data_users = array_filter($data_users, function ($user) use ($keyword) {
            return stripos($user['name'], $keyword) !== false ||
                stripos($user['email'], $keyword) !== false ||
                stripos($user['status'], $keyword) !== false;
        });
    }
}

// Ambil informasi pagination dari header response
$total_pages = 10; // Asumsi ada 10 halaman (karena GoRest tidak memberikan total di response body)
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal User GoRest API</title>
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

        .main-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 40px;
            margin: 20px auto;
            backdrop-filter: blur(10px);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .header-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header-subtitle {
            color: #6c757d;
            font-size: 1rem;
            font-weight: 300;
        }

        .search-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .search-input {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .search-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        }

        .btn-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-add {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            box-shadow: 0 4px 15px rgba(17, 153, 142, 0.3);
        }

        .btn-add:hover {
            box-shadow: 0 6px 25px rgba(17, 153, 142, 0.4);
        }

        .user-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid #f0f0f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: scaleY(0);
            transition: transform 0.3s;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .user-card:hover::before {
            transform: scaleY(1);
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-right: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex-shrink: 0;
        }

        .user-avatar.female {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .user-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .user-email {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
            color: #155724;
        }

        .status-inactive {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-action {
            flex: 1;
            padding: 8px 15px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            border: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-view {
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

        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination .page-link {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            color: #667eea;
            padding: 10px 18px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .pagination .page-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .info-box {
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            border-radius: 12px;
            padding: 15px 20px;
            margin-top: 20px;
            border-left: 4px solid #667eea;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 80px;
            color: #cbd5e0;
            margin-bottom: 20px;
        }

        .alert-modern {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="main-container">
            <!-- Header -->
            <div class="header-section">
                <h1 class="header-title">
                    <i class="bi bi-people-fill"></i> Portal User Management
                </h1>
                <p class="header-subtitle">Kelola data user dengan mudah dan modern</p>
            </div>

            <!-- Error Alert -->
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Search Section -->
            <div class="search-section">
                <div class="row align-items-center">
                    <div class="col-lg-8 mb-3 mb-lg-0">
                        <form method="GET" action="index.php" class="d-flex gap-2">
                            <input type="text" name="search" class="form-control search-input"
                                placeholder="🔍 Cari nama, email, atau status..."
                                value="<?php echo htmlspecialchars($keyword); ?>">
                            <button type="submit" class="btn btn-modern">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </form>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="tambah.php" class="btn btn-modern btn-add">
                            <i class="bi bi-plus-circle-fill"></i> Tambah User
                        </a>
                    </div>
                </div>
            </div>

            <!-- Empty Search Result -->
            <?php if (!empty($keyword) && empty($data_users)): ?>
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h4>Tidak Ada Hasil</h4>
                    <p class="text-muted">Pencarian untuk "<strong><?php echo htmlspecialchars($keyword); ?></strong>" tidak ditemukan</p>
                    <a href="index.php" class="btn btn-modern mt-3">Lihat Semua Data</a>
                </div>
            <?php endif; ?>

            <!-- User Cards -->
            <div class="row">
                <?php if (!empty($data_users)): ?>
                    <?php foreach ($data_users as $user): ?>
                        <div class="col-lg-6 mb-3">
                            <div class="user-card">
                                <div class="d-flex">
                                    <div class="user-avatar <?php echo $user['gender'] == 'female' ? 'female' : ''; ?>">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                        <div class="user-email">
                                            <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge bg-light text-dark">
                                                <i class="bi bi-gender-<?php echo $user['gender']; ?>"></i>
                                                <?php echo ucfirst($user['gender']); ?>
                                            </span>
                                            <span class="status-badge <?php echo $user['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo ucfirst($user['status']); ?>
                                            </span>
                                        </div>
                                        <div class="action-buttons">
                                            <a href="detail.php?id=<?php echo $user['id']; ?>" class="btn-action btn-view">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                            <a href="edit.php?id=<?php echo $user['id']; ?>" class="btn-action btn-edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <button onclick="confirmDelete(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')"
                                                class="btn-action btn-delete">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php elseif (empty($keyword)): ?>
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h4>Belum Ada Data</h4>
                            <p class="text-muted">Mulai dengan menambahkan user baru</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info Box -->
            <?php if (!empty($data_users)): ?>
                <div class="info-box">
                    <i class="bi bi-info-circle"></i>
                    <strong>Halaman <?php echo $page; ?></strong> - Menampilkan <?php echo count($data_users); ?> user
                    <?php if (!empty($keyword)): ?>
                        untuk pencarian: <strong>"<?php echo htmlspecialchars($keyword); ?>"</strong>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if (!empty($data_users) && empty($keyword)): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>">
                                    <i class="bi bi-chevron-left"></i> Previous
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>">
                                    Next <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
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