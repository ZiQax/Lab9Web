<!-- Function Konversi Celcius to Fahrenheit -->
<?php
   function KonversiCelciusToFahrenheit($c) {
       return ($c * 9/5) + 32;
   }

   $celcius = 25;
   $fahrenheit = KonversiCelciusToFahrenheit($celcius);
   echo "Suhu dalam Celcius: $celcius °C<br>";
   echo "Suhu dalam Fahrenheit: $fahrenheit °F";
?>

<!-- Function Konversi Status Nilai -->
<?php
   function KonversiStatusNilai($nilai, $nama_mahasiswa) {
       if ($nilai >= 80) {
           return "A";
       } elseif ($nilai >= 70) {
           return "B";
       } else {
           return "C";
       }
   }

   $nilai = 85;
   $nama_mahasiswa = "Angga Qomaruzzaman";
   $status = KonversiStatusNilai($nilai, $nama_mahasiswa);
   echo "Nama Mahasiswa: $nama_mahasiswa<br>";
   echo "Nilai: $nilai<br>";
   echo "Status: $status";
?>

<!-- Function Total Belanja -->

<?php
function hitungTotalBelanja($harga, $jumlah) {
    return $harga * $jumlah;
}
$nama_pembeli = "Angga Qomaruzzaman";
$harga = 50000;
$jumlah = 3;
$_COOKIE['harga'] = $harga;
$_COOKIE['jumlah'] = $jumlah;
$totalBelanja = hitungTotalBelanja($harga, $jumlah);
echo "Nama Pembeli: $nama_pembeli<br>";
echo "Total belanja: Rp " . number_format($totalBelanja, 0, ',', '.') . "<br>";
?>