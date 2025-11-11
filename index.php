<?php
include "config_waktu.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Fungsi Date</title>
</head>
<body>
    <div class="container">
        <main>
            <header>
                <h1><?php echo salam_waktu(); ?></h1>
            </header>
    
            <div class="hari-tanggal">
                <h3>Hari ini <?php echo hari_ini(); ?> </h3>
                <h3><?php
                    $bulan = [
                    'January'=>'Januari','February'=>'Februari','March'=>'Maret',
                    'April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli',
                    'August'=>'Agustus','September'=>'September','October'=>'Oktober',
                    'November'=>'November','December'=>'Desember'
                    ];
                    echo date("d ") . $bulan[date("F")] . date(" Y");
                    ?>
                </h3>
            </div>
    
            <div class="jam">
                <h2 id="jam"><?php echo date("H:i:s"); ?></h2>
            </div>
        </main>
    </div>

    <footer>
        <p>&copy; 2024 Fungsi Date</p>
    </footer>

    <script>
        function updateJam() {
            const jam = new Date();
            const hours = String(jam.getHours()).padStart(2, '0');
            const minutes = String(jam.getMinutes()).padStart(2, '0');
            const seconds = String(jam.getSeconds()).padStart(2, '0');
            document.getElementById('jam').textContent = `${hours}:${minutes}:${seconds}`;
        }
        
        updateJam();
        setInterval(updateJam, 1000);
    </script>
</body>
</html>