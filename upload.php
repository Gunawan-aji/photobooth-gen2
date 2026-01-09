<?php
if (isset($_POST['image'])) {
    $img = $_POST['image'];
    $folderPath = "uploads/";
    
    // Buat folder jika belum ada
    if (!file_exists($folderPath)) {
        mkdir($folderPath, 0777, true);
    }

    // Pisahkan header base64 dari datanya
    $image_parts = explode(";base64,", $img);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
    $image_base64 = base64_decode($image_parts[1]);
    
    // Nama file unik
    $fileName = "booth_" . uniqid() . '.png';
    $file = $folderPath . $fileName;

    if (file_put_contents($file, $image_base64)) {
        echo "Berhasil disimpan: " . $fileName;
    } else {
        echo "Gagal menyimpan file.";
    }
}
?>