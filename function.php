// function tanpa parameter
<?php 
function tampilkanSalam() { 
    echo "Selamat belajar PHP modular!"; 
} 
 
tampilkanSalam(); 
?> 

// function dengan parameter
<?php 
function sapaPengguna($nama) { 
    echo "Halo, " . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); 
} 
 
sapaPengguna("Rina"); 
?>

// function dengan return value
<?php 
function hitungLuasPersegiPanjang($panjang, $lebar) { 
    return $panjang * $lebar; 
} 
 
$luas = hitungLuasPersegiPanjang(8, 5); 
echo "Luas: " . $luas; 
?> 

// function dengan default parameter
<?php 
function hitungDiskon(float $harga, float $persen = 10): float { 
    return $harga * ($persen / 100); 
} 
 
echo hitungDiskon(200000);     // diskon 10% 
echo hitungDiskon(200000, 15); // diskon 15% 
?> 

// Memisahkan fungsi ke dalam file terpisah
<?php 
function formatRupiah(float $angka): string { 
    return 'Rp ' . number_format($angka, 0, ',', '.'); 
} 
 
function e(string $nilai): string { 
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8'); 
} 
?> 
 
// contoh-panggil.php 
<?php 
require_once __DIR__ . '/helpers.php'; 
echo formatRupiah(150000); 
echo e('<script>alert("uji")</script>'); 
?> 