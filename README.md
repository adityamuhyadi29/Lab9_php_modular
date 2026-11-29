# Lab9_php_modular
Belajar modular php

Hasil uji include

![Gambar uji include](screenshot/ss1.png)

Hasil uji include setelah nama file pesan.php dirubah menjadi pesann.php

![Gambar uji include](screenshot/ss2.png)

Berdasarkan percobaan, include digunakan untuk memanggil file PHP lain. Jika file tidak ditemukan, program tetap melanjutkan eksekusi meskipun muncul peringatan.
Sedangkan require digunakan untuk memanggil file yang wajib tersedia. Jika file tidak ditemukan, program akan mengalami fatal error dan baris kode berikutnya tidak dijalankan.

Tampilan home.php

![Tampilan Home](screenshot/ss3.png)

Tampilan about.php

![Tampilan about](screenshot/ss4.png)

Analisis hasil praktikum

1. Bagian mana yang digunakan bersama oleh semua halaman?

Bagian yang digunakan bersama adalah header.php dan footer.php. Header berisi struktur awal HTML, judul aplikasi, dan navigasi. Footer berisi bagian penutup halaman serta informasi hak cipta.

2. Apa yang terjadi jika teks navigasi diubah pada header.php?

Jika teks navigasi diubah pada header.php, perubahan tersebut akan otomatis tampil pada semua halaman yang menggunakan file header tersebut, seperti home.php, about.php, dan kontak.php. Hal ini memudahkan pengelolaan tampilan website.

3. Mengapa konten halaman tidak diletakkan seluruhnya di header.php?

Karena setiap halaman memiliki isi dan tujuan yang berbeda. Jika seluruh konten diletakkan di header.php, maka semua halaman akan menampilkan konten yang sama. Dengan memisahkan konten, setiap halaman dapat memiliki informasi tersendiri tanpa mengubah template utama.

4. Apa manfaat menggunakan require_once dibanding menyalin kode header ke setiap halaman?

require_once memungkinkan file dipanggil dan digunakan kembali tanpa harus menyalin kode yang sama ke setiap halaman. Selain itu, require_once mencegah file yang sama dimuat lebih dari satu kali dalam satu eksekusi. Penggunaan ini membuat kode lebih rapi, efisien, mudah diperbaiki, dan mudah dikembangkan.

Kesimpulan
Berdasarkan praktikum PHP Modular, penggunaan header.php dan footer.php dapat mempermudah pembuatan website dengan beberapa halaman. Bagian tampilan yang sama cukup dibuat satu kali, kemudian dipanggil menggunakan require_once.
Dengan metode ini, pengelolaan website menjadi lebih efektif karena perubahan pada header atau footer dapat diterapkan ke seluruh halaman tanpa harus mengedit satu per satu. Sementara itu, setiap halaman tetap dapat memiliki konten yang berbeda sesuai kebutuhan.