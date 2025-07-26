<?php

$target = __DIR__ . '/storage/app/public'; // folder asli
$link = __DIR__ . '/public/storage';       // lokasi link symlink

// Hapus link lama jika sudah ada
if (file_exists($link)) {
    unlink($link);
    echo "Link lama dihapus.<br>";
}

// Buat symlink baru
if (symlink($target, $link)) {
    echo "✅ Symlink berhasil dibuat.";
} else {
    echo "❌ Gagal membuat symlink.";
}
