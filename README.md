Latihan
 3 — Refleksi Singkat
Jawab pertanyaan berikut dengan bahasa kalian sendiri (maksimal 3-4 kalimat per soal):
1. Mengapa validasi has('umur') penting sebelum membandingkan nilai umur dengan angka 18?
2. Jika kalian punya 15 halaman yang semuanya butuh middleware CekLogin, pendekatan apa
yang lebih efisien dibandingkan menulis ->middleware('cek.login') di 15 tempat berbeda?
Jelaskan alasannya.
3. Apa yang akan terjadi pada halaman jika baris return $next($request); terlupa ditulis? Jelaskan
mengapa hal itu bisa terjadi.

jawaban:
1. Karena kalau parameter umur tidak ada, maka nilai yang dibaca bisa null atau tidak ada sama sekali. Jika kita langsung bandingkan seperti $umur < 18, PHP bisa error atau hasilnya tidak valid, karena data belum ada. Dengan has('umur')
2. Pendekatan yang lebih efisien adalah mengelompokkan middleware ke dalam grup route atau middleware global, jadi kita cukup daftarkan satu kali dan semua halaman otomatis memakai aturan login.
3. Kalau return $next($request); tidak ditulis, maka middleware tidak akan meneruskan request ke halaman tujuan.