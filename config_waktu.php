<?php 
function salam_waktu() {
    date_default_timezone_set("Asia/Jakarta");
    $jam = date("H");

    if ($jam >= 4 && $jam < 10) {
        return "Selamat Pagi!";
    } elseif ($jam >= 10 && $jam < 15) {
        return "Selamat Siang!";
    } elseif ($jam >= 15 && $jam < 18) {
        return "Selamat Sore!";
    } else {
        return "Selamat Malam!";
    }
}

function hari_ini() {
    $hari = date("D");

    switch ($hari) {
        case 'Sun':
            return "Minggu";
        case 'Mon':
            return "Senin";
        case 'Tue':
            return "Selasa";
        case 'Wed':
            return "Rabu";
        case 'Thu':
            return "Kamis";
        case 'Fri':
            return "Jumat";
        case 'Sat':
            return "Sabtu";
        default:
            return "Hari tidak dikenali";
    }
}

?>