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
        $error = true;
    } else {
        $user = json_decode($response, true);
        if (isset($user['message'])) {
            $error = true;
        }
    }
} else {
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - GoRest API</title>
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
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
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
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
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
        
        .user-id-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <?php if (isset($error)): ?>
                <div class="text-center">
                    <i class="bi bi-exclamation-circle" style="font-size: 80px; color: #dc3545;"></i>
                    <h3 class="mt-3">User Tidak Ditemukan</h3>
                    <p class="text-muted">User yang ingin Anda edit tidak ditemukan atau sudah dihapus.</p>
                    <a href="index.php" class="btn btn-submit mt-3">Kembali ke Daftar</a>
                </div>
            <?php else: ?>
                <h2 class="header-title">
                    <i class="bi bi-pencil-square"></i> Edit User
                </h2>
                
                <div class="text-center">
                    <span class="user-id-badge">
                        <i class="bi bi-hash"></i> ID: <?php echo $user['id']; ?>
                    </span>
                </div>
                
                <form action="proses_edit.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                    
                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i> Nama Lengkap
                        </label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    
                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        <small class="text-muted">Email harus unik dan valid</small>
                    </div>
                    
                    <!-- Gender -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
                        </label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="gender" 
                                   id="male" value="male" <?php echo $user['gender'] == 'male' ? 'checked' : ''; ?> required>
                            <label class="form-check-label" for="male">
                                <i class="bi bi-gender-male text-primary"></i> Laki-laki
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="gender" 
                                   id="female" value="female" <?php echo $user['gender'] == 'female' ? 'checked' : ''; ?> required>
                            <label class="form-check-label" for="female">
                                <i class="bi bi-gender-female text-danger"></i> Perempuan
                            </label>
                        </div>
                    </div>
                    
                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="form-label">
                            <i class="bi bi-toggle-on"></i> Status
                        </label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>
                                Active (Aktif)
                            </option>
                            <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>
                                Inactive (Tidak Aktif)
                            </option>
                        </select>
                    </div>
                    
                    <!-- Tombol Submit -->
                    <button type="submit" class="btn btn-submit mb-3">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </form>
                
                <!-- Tombol Kembali -->
                <div class="text-center">
                    <a href="index.php" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>