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
                max-width: 600px;
                width: 100%;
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
            table{
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td{
                padding: 12px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            th{
                background-color: #f8f9fa;
                font-weight: bold;
                color: #333;
                width: 30%;
            }
            td{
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
            <?php
            // Ambil & sanitasi input
            $nama_depan     = isset($_POST['nama_depan'])    ? trim($_POST['nama_depan'])    : '';
            $nama_belakang  = isset($_POST['nama_belakang']) ? trim($_POST['nama_belakang']) : '';
            $asal_kota      = isset($_POST['asal_kota'])     ? trim($_POST['asal_kota'])     : '';
            $umur_raw       = $_POST['umur'] ?? '';

            if ($umur_raw === '' || !is_numeric($umur_raw)) {
                echo '<div class="success-message" style="background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;">Error: Umur harus berupa angka.</div>';
                echo '<div class="back-button"><a href="index.html">Kembali ke Form Registrasi</a></div>';
            } else {
                $umur = (int)$umur_raw;
                if ($umur < 10) {
                echo '<div class="success-message" style="background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;">Error: Jumlah umur minimal 10. Anda memasukkan: '.htmlspecialchars((string)$umur).'.</div>';
                echo '<div class="back-button"><a href="index.html">Kembali ke Form Registrasi</a></div>';
                } else {
                echo '<div class="success-message">Registrasi Berhasil!</div>';

                echo '<table>';
                echo '<tr><th>No</th><th>Nama Lengkap</th><th>Asal Kota</th><th>Umur</th></tr>';

                $nama_lengkap = trim($nama_depan.' '.$nama_belakang);

                for ($i = 1; $i <= $umur; $i++) {
                    if ($i == 7 || $i == 13) continue;
                    if ($i % 2 == 0) continue;

                    echo '<tr>';
                    echo '<td>'.$i.'</td>';
                    echo '<td>'.htmlspecialchars($nama_lengkap).'</td>';
                    echo '<td>'.htmlspecialchars($asal_kota).'</td>';
                    echo '<td>'.htmlspecialchars((string)$umur).'</td>';
                    echo '</tr>';
                }

                echo '</table>';

                echo '<div class="back-button"><a href="index.html">Kembali ke Form Registrasi</a></div>';
                }
            }
            ?>
            <?php else: ?>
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
