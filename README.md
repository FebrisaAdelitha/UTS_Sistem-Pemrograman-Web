# UTS_Sistem-Pemrograman-Web
BAGIAN I: Analisis Kode & Debugging Singkat (Bobot 25 Poin)
Berikut adalah jawaban lengkap untuk 5 soal analisis kode:

(P2) Kutip & Operator

Output di browser: Total: $harga2000 (atau terjadi Notice tergantung pengaturan error reporting jika variabel di dalam string interpolasi tunggal diperlakukan berbeda, namun secara spesifik: string kutip tunggal 'Total: $harga' tidak mengevaluasi variabel di dalamnya, lalu diikuti operasi perkalian ($harga * $jml) yaitu 500 * 4 = 2000).

Alasan: Variabel di dalam string dengan tanda kutip tunggal (' ') tidak akan di-parsing nilainya oleh PHP (tetap tercetak literal $harga), melainkan digabungkan langsung dengan hasil ekspresi matematika di luar string.

(P3) Operator == vs ===

Huruf yang tercetak: B

Mengapa === bernilai false? Karena operator === (identik) memeriksa kecocokan nilai sekaligus tipe data. Variabel $kode bertipe data string ("01"), sedangkan angka 1 bertipe data integer. Karena tipe datanya berbeda, kondisi "$kode === 1" bernilai false. Sebaliknya, == mengabaikan perbedaan tipe data (melakukan type coercion), sehingga "01" == 1 bernilai true dan mencetak B.

(P5) Scope Variabel

Error yang muncul: Notice: Undefined variable: diskon atau Warning: Undefined variable $diskon.

Perbaikan fungsi: Variabel $diskon berada di luar fungsi (global scope) sehingga tidak dapat diakses di dalam local scope fungsi tanpa kata kunci global atau melewatkannya sebagai parameter. Perbaikannya:

function hitung($h) {
    $diskon = 0.10;
    return $h * (1 - $diskon);
}

(P6) Array & Key

Pesan Warning PHP: Warning: Undefined array key "member"
Solusi dengan ??: Gunakan null coalescing operator (??) untuk memberikan nilai default jika key tidak ditemukan:

echo $trx['member'] ?? 'Tidak';

(P7) Keamanan XSS

Dampak di browser: Browser akan mengeksekusi string sebagai skrip JavaScript (menampilkan pop-up alert bertuliskan 'XSS'), yang menunjukkan celah Cross-Site Scripting berbahaya.

Fungsi pencegahnya: htmlspecialchars($teks, ENT_QUOTES, 'UTF-8') atau menggunakan fungsi kustom bersihkan().
