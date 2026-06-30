<?php
session_start();

if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 50000000;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$STATUS_PATCH = true; 

$pesan = "";
$csrf_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;

    if ($STATUS_PATCH) {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            $csrf_error = true;
        } else {
            if ($jumlah > 0 && $_SESSION['saldo'] >= $jumlah) {
                $_SESSION['saldo'] -= $jumlah;
                $pesan = "✅ [AMAN] Transfer berhasil sebesar Rp " . number_format($jumlah, 0, ',', '.');
            }
        }
    } else {
        if ($jumlah > 0 && $_SESSION['saldo'] >= $jumlah) {
            $_SESSION['saldo'] -= $jumlah;
            $pesan = "⚠️ [RENTAN] Saldo terpotong via Request! Sebesar Rp " . number_format($jumlah, 0, ',', '.');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Banking Simulator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f6f9; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 450px; margin: 0 auto; }
        .saldo { font-size: 24px; color: #2c3e50; font-weight: bold; margin-bottom: 20px; background: #ecf0f1; padding: 10px; border-radius: 4px; text-align: center; }
        .btn { background: #3498db; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 4px; width: 100%; font-size: 16px; }
        .error-box { background: #e74c3c; color: white; padding: 20px; text-align: center; font-weight: bold; border-radius: 5px; max-width: 450px; margin: 20px auto; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 4px; color: white; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<?php if ($csrf_error): ?>
    <div class="error-box">
        ⛔ ERROR: SERANGAN CSRF TERDETEKSI!
    </div>
    <div style="text-align: center;"><a href="index.php">Kembali ke Bank</a></div>
<?php else: ?>

    <div class="container">
        <h2>Secure Bank Asia</h2>
        
        <?php if ($STATUS_PATCH): ?>
            <span class="badge" style="background: #2ecc71;">Status: Anti-CSRF Aktif</span>
        <?php else: ?>
            <span class="badge" style="background: #e74c3c;">Status: Rentan (No Patch)</span>
        <?php endif; ?>

        <div class="saldo">Saldo Anda: Rp <?php echo number_format($_SESSION['saldo'], 0, ',', '.'); ?></div>
        
        <?php if($pesan) echo "<p style='color: green; font-weight:bold;'>$pesan</p>"; ?>

        <form action="index.php" method="POST">
            <label>Jumlah Transfer (Rp):</label><br>
            <input type="number" name="jumlah" value="500000" min="10000" style="margin: 10px 0; padding: 8px; width: 95%;"><br>
            
            <?php if ($STATUS_PATCH): ?>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <?php endif; ?>

            <button type="submit" class="btn">Transfer Sekarang</button>
        </form>
    </div>

<?php endif; ?>

</body>
</html>