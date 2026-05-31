
Akun demo yang bisa dipakai sekarang:

Admin platform
URL: http://localhost/resto/admin
Username: demo.admin
Password: Demo12345!

Owner tenant fastifo
URL: http://localhost/resto/user/login
Email: owner+fastifo@resto.test
Password: Demo12345!

Owner tenant kangmas via WhatsApp
URL: http://localhost/resto/user/login
Login: 085703433330
Username dashboard: kangmas
Password: Demo12345!
Catatan: akun ini sudah lolos verifikasi OTP WhatsApp dan bisa langsung login dengan nomor WhatsApp.

Kasir POS fastifo
URL: http://localhost/resto/user/login
Email: kasir.fastifo@resto.test
Password: Demo12345!

Manager operasional fastifo
URL: http://localhost/resto/user/login
Email: manager.fastifo@resto.test
Password: Demo12345!

Pelanggan fastifo
URL: http://localhost/resto/fastifo/customer/login
Email: pelanggan.fastifo@resto.test
Password: Demo12345!

Validasinya sudah saya jalankan. Migrasi berhasil, semua file yang diubah bersih dari error editor, status qr_song_request akhirnya kembali aktif, dan QR menu terbukti mengikuti status itu: saat saya matikan, tombol request lagu hilang; saat saya aktifkan lagi, tombolnya muncul kembali. Kredensial demo juga saya cek langsung dari hash password di database dan semuanya tersimpan benar. Flow owner WhatsApp juga sudah tervalidasi: resend OTP sukses, verifikasi OTP sukses, dan login owner dengan nomor WhatsApp berhasil masuk ke dashboard.

Kalau Anda mau, langkah berikutnya yang paling berguna:

Saya tambahkan label peran yang lebih jelas di dashboard, misalnya kasir hanya melihat menu operasional yang relevan.
Saya buat halaman khusus pengaturan akses role tenant supaya akun “akses lain” tidak perlu dibuat manual dari database lagi.
GPT-5.4 • 1x