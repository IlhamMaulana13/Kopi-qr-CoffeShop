# PRD: KopiQR (Sistem Pemesanan Meja Berbasis Web)

## 1. Tech Stack & Arsitektur
- **Framework:** Laravel (PHP) terbaru
- **Frontend:** Blade + Livewire + Tailwind CSS
- **Database:** MySQL (SQL Relasional)
- **Real-time:** Laravel Reverb (WebSocket)

## 2. Alur Workflow Sistem
1. **Pelanggan Scan QR:** URL mengarah ke `/order?meja={table_number}`. Sistem menyimpan nomor meja di session.
2. **Pilih Menu & Cart:** Pelanggan memilih produk, varian/catatan (misal: less sugar, iced), lalu checkout.
3. **Pembayaran:**
   - Pilih bayar di kasir -> `payment_status: unpaid`, `order_status: pending`.
   - Pilih QRIS otomatis -> Setelah callback sukses -> `payment_status: paid`, `order_status: pending`.
4. **Dapur/Barista (Real-time):** Pesanan baru masuk ke dashboard `/admin/orders` secara otomatis tanpa refresh.
5. **Penyelesaian:** Barista mengubah status: `pending` -> `processing` -> `completed`.

## 3. Skema Database (5 Tabel Inti)
- `tables`: id, table_number (unique), qr_code_path, status (available/occupied).
- `categories`: id, name, slug (unique).
- `products`: id, category_id (FK), name, description, price (unsignedInteger), image_url, is_available (boolean).
- `orders`: id, order_code (unique), table_id (FK), customer_name (nullable), total_price (unsignedInteger), payment_status (unpaid/paid), order_status (pending/processing/completed/cancelled).
- `order_items`: id, order_id (FK), product_id (FK), quantity, unit_price, notes (nullable).

## 4. Konvensi Kode (Aturan untuk AI Agent)
- Gunakan Eloquent ORM dan relationship yang jelas.
- Gunakan Form Validation atau Livewire validation di setiap input.
- Pastikan desain responsif (mobile-first untuk halaman pelanggan `/order`, desktop-first untuk `/admin`).