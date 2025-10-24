<?php
// Fungsi untuk generate nomor baris yang valid (genap, skip 4 dan 8, maksimal = umur)
function generateValidRowNumbers($umur) {
    $validNumbers = [];
    $number = 2; // Mulai dari nomor genap pertama
    
    while ($number <= $umur) {
        // Skip nomor 4 dan 8
        if ($number != 4 && $number != 8) {
            $validNumbers[] = $number;
        }
        $number += 2; // Loncat ke nomor genap berikutnya
    }
    
    return $validNumbers;
}

// Validasi data POST
$error = false;
$errorMessage = "";

if (isset($_POST['submit'])) {
    $namaDepan = isset($_POST['nama_depan']) ? htmlspecialchars(trim($_POST['nama_depan'])) : '';
    $namaBelakang = isset($_POST['nama_belakang']) ? htmlspecialchars(trim($_POST['nama_belakang'])) : '';
    $umurInput = isset($_POST['umur']) ? trim($_POST['umur']) : '';
    $asalKota = isset($_POST['asal_kota']) ? htmlspecialchars(trim($_POST['asal_kota'])) : '';
    
    // Validasi umur adalah angka
    if (!is_numeric($umurInput) || !ctype_digit($umurInput)) {
        $error = true;
        $errorMessage = "Umur harus berupa angka!";
    } else {
        $umur = intval($umurInput);
        
        // Validasi umur minimal 10
        if ($umur < 10) {
            $error = true;
            $errorMessage = "Umur harus minimal 10 tahun!";
        }
    }
    
    // Gabungkan nama lengkap
    if (!$error) {
        $namaLengkap = $namaDepan . " " . $namaBelakang;
        
        // Generate nomor baris yang valid
        $validRowNumbers = generateValidRowNumbers($umur);
    }
}
?>

<html>
    <head>
        <title>::Data Registrasi::</title>
        <style type="text/css">
            body{
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background-size: cover;
                background-image: url("https://cdn.arstechnica.net/wp-content/uploads/2023/06/bliss-update-1440x960.jpg");
                font-family: Arial, Helvetica, sans-serif;
                margin: 0;
                padding: 20px;
            }
            .container{
                background-color: white;
                border: 3px solid grey;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                max-width: 700px;
                width: 100%;
                max-height: 90vh;
                overflow-y: auto;
            }
            h1{
                text-align: center;
                color: #333;
                margin-bottom: 30px;
                font-size: 28px;
            }
            .success-message{
                background-color: #d4edda;
                color: #155724;
                padding: 15px;
                margin-bottom: 20px;
                border: 1px solid #c3e6cb;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            .error-message{
                background-color: #f8d7da;
                color: #721c24;
                padding: 15px;
                margin-bottom: 20px;
                border: 1px solid #f5c6cb;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            table.data-table{
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            table.data-table th, 
            table.data-table td{
                padding: 12px;
                text-align: center;
                border: 1px solid #ddd;
            }
            table.data-table th{
                background-color: #007bff;
                color: white;
                font-weight: bold;
            }
            table.data-table tr:nth-child(even){
                background-color: #f8f9fa;
            }
            table.data-table tr:hover{
                background-color: #e9ecef;
            }
            table.data-table td{
                color: #666;
            }
            .back-button{
                text-align: center;
                margin-top: 20px;
            }
            .back-button a{
                background-color: #007bff;
                color: white;
                padding: 12px 24px;
                text-decoration: none;
                border-radius: 5px;
                display: inline-block;
                transition: background-color 0.3s;
            }
            .back-button a:hover{
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Data Registrasi User</h1>
            
            <?php if (isset($_POST['submit'])): ?>
                <?php if ($error): ?>
                    <!-- Tampilkan Error -->
                    <div class="error-message">
                        <span style="font-size: 20px;">✘ Error!</span>
                        <div style="margin-top: 10px; font-size: 14px; font-weight: normal;">
                            <?php echo $errorMessage; ?>
                        </div>
                    </div>
                    <div class="back-button">
                        <a href="index.html">Kembali ke Form Registrasi</a>
                    </div>
                <?php else: ?>
                    <!-- Tampilkan Success -->
                    <div class="success-message">
                        Registrasi Berhasil!
                    </div>
                    
                    <!-- Tabel Data -->
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Umur</th>
                                <th>Asal Kota</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($validRowNumbers as $rowNumber): ?>
                                <tr>
                                    <td><?php echo $rowNumber; ?></td>
                                    <td><?php echo strtoupper($namaLengkap); ?></td>
                                    <td><?php echo $umur; ?> tahun</td>
                                    <td><?php echo strtoupper($asalKota); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="back-button">
                        <a href="index.html">Kembali ke Form Registrasi</a>
                    </div>
                <?php endif; ?>
                
            <?php else: ?>
                <!-- Data tidak ditemukan -->
                <div style="text-align: center; color: #dc3545; padding: 20px;">
                    <h3>Error: Data tidak ditemukan</h3>
                    <p>Silakan isi form registrasi terlebih dahulu.</p>
                    <div class="back-button">
                        <a href="index.html">Kembali ke Form Registrasi</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </body>
</html>