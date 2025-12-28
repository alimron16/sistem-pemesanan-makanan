
# Pemesanan Makanan (Laravel)

Aplikasi pemesanan makanan berbasis Laravel untuk kebutuhan kasir, admin, dan customer. Mendukung pembayaran tunai, QRIS, transfer, serta cetak struk offline.

## Fitur Utama
- Manajemen menu, kategori, dan stok
- Pemesanan online (customer) dan offline (kasir)
- Keranjang belanja (cart) untuk customer
- Pembayaran: tunai, QRIS, transfer
- Upload bukti pembayaran (online)
- Verifikasi pembayaran oleh admin/kasir
- Status pesanan: pending, proses, dikirim, selesai, batal
- Cetak struk pesanan offline (kasir)
- Laporan transaksi
- Manajemen akun bank (admin)

## Instalasi
1. **Clone repository**
	```bash
	git clone <repo-url>
	cd pemesanan-makanan
	```
2. **Install dependency**
	```bash
	composer install
	npm install && npm run build
	```
3. **Copy .env**
	```bash
	cp .env.example .env
	php artisan key:generate
	```
4. **Atur koneksi database**
	- Edit `.env` dan sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD
5. **Migrasi dan seed database**
	```bash
	php artisan migrate --seed
	```
6. **Jalankan server**
	```bash
	php artisan serve
	```

## Akun Default
- Admin: admin@mail.com / password
- Kasir: cashier@mail.com / password
- Customer: customer@mail.com / password

## Struktur Folder Penting
- `app/Models` : Model Eloquent (Order, Menu, Payment, dsb)
- `app/Http/Controllers` : Controller utama (OrderController, ShopController, PaymentController)
- `resources/views` : Blade template (orders, payments, shop, layouts)
- `routes/web.php` : Routing aplikasi
- `database/migrations` : Struktur tabel

## Alur Pemesanan
### Online (Customer)
1. Customer login, pilih menu, tambah ke keranjang
2. Checkout, pilih metode pembayaran (QRIS/transfer), upload bukti
3. Admin/kasir verifikasi pembayaran, status pesanan berubah
4. Customer/CS konfirmasi pesanan diterima

### Offline (Kasir)
1. Kasir login, buat pesanan offline
2. Input pembayaran (tunai/QRIS/transfer)
3. Jika tunai, input uang diterima, kembalian dihitung otomatis
4. Setelah selesai, cetak struk

## Fitur Khusus
- **Pembayaran Tunai:** Input uang diterima, otomatis hitung kembalian
- **Cetak Struk:** Hanya untuk pesanan offline yang sudah selesai
- **Verifikasi Pembayaran:** Admin/kasir bisa verifikasi pembayaran online
- **Manajemen Akun Bank:** Admin bisa tambah/edit/hapus akun bank untuk transfer

## Pengembangan
- Laravel 12.x, PHP 8.2+
- Bootstrap 5, Blade, Eloquent ORM
- Migrasi dan seeder siap pakai

## Kontribusi
Pull request dan issue sangat diterima!

## Lisensi
MIT
