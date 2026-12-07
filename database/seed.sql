INSERT INTO bahan_baku (id_bahan,nama_bahan,stok_sisa,satuan,created_at,updated_at) VALUES
(1,'Saldo Telkomsel',6000000,'Rupiah','2026-06-06 11:38:11','2026-06-07 11:29:23'),
(2,'Saldo Indosat',2963000,'Rupiah','2026-06-06 11:38:11','2026-10-09 14:21:05'),
(3,'Saldo XL/Axis',2000000,'Rupiah','2026-06-06 11:38:11','2026-06-06 11:38:11'),
(4,'Saldo Tri',1500000,'Rupiah','2026-06-06 11:38:11','2026-06-06 11:38:11'),
(5,'Aksesoris Bulk - Kabel USB',35,'Pcs','2026-06-06 11:38:11','2026-06-07 09:59:16'),
(6,'Aksesoris Bulk - Case HP',150,'Pcs','2026-06-06 11:38:11','2026-06-07 09:59:02');

INSERT INTO menu (id_menu,nama_produk,harga_jual,kategori,foto_produk,stok,is_active,created_at) VALUES
(1,'Pulsa Telkomsel 10.000',11500,'pulsa',NULL,999,1,'2026-06-06 11:38:11'),
(2,'Pulsa Telkomsel 20.000',21500,'pulsa',NULL,999,1,'2026-06-06 11:38:11'),
(3,'Pulsa Telkomsel 50.000',52000,'pulsa',NULL,999,1,'2026-06-06 11:38:11'),
(4,'Pulsa Indosat 10.000',11000,'pulsa',NULL,997,1,'2026-06-06 11:38:11'),
(5,'Pulsa Indosat 25.000',26000,'pulsa',NULL,997,1,'2026-06-06 11:38:11'),
(6,'Paket Data Telkomsel 1GB 7 Hari',13000,'paket data','prod_6a2555d552859.webp',999,1,'2026-06-06 11:38:11'),
(7,'Paket Data Telkomsel 5GB 30 Hari',50000,'paket data',NULL,999,0,'2026-06-06 11:38:11'),
(8,'Paket Data Indosat Freedom 10GB',35000,'paket data',NULL,999,1,'2026-06-06 11:38:11'),
(9,'Paket Data XL Xtra 8GB',40000,'paket data',NULL,999,1,'2026-06-06 11:38:11'),
(10,'Kabel Data USB Type-C 1m',25000,'aksesoris',NULL,20,1,'2026-06-06 11:38:11'),
(11,'Case HP Universal Murah',35000,'aksesoris','prod_6a25619e37c09.jpg',15,1,'2026-06-06 11:38:11'),
(12,'Voucher Netflix 1 Bulan',54000,'voucher',NULL,9,1,'2026-06-06 11:38:11'),
(13,'Voucher Spotify 1 Bulan',19000,'voucher',NULL,10,0,'2026-06-06 11:38:11'),
(14,'Hp Iphone',14000000,'aksesoris','prod_6a25552322e69.jpg',5,1,'2026-06-07 09:54:18');

INSERT INTO pelanggan (id_pelanggan,nama_pelanggan,no_hp,poin,created_at) VALUES
(1,'Budi Santoso','081234567890',150,'2026-06-06 11:38:11'),
(2,'Siti Rahayu','082345678901',80,'2026-06-06 11:38:11'),
(3,'Ahmad Fauzi','083456789012',200,'2026-06-06 11:38:11'),
(4,'Kyle','081234567899',14000,'2026-06-07 11:37:50');

INSERT INTO transaksi (id_transaksi,tanggal_transaksi,id_pelanggan,id_pegawai,total_bayar,bayar,kembalian,status) VALUES
(1,'2026-06-06 18:38:35',NULL,1,11000,20000,9000,'selesai'),
(2,'2026-06-07 18:00:13',NULL,1,26000,100000,74000,'selesai'),
(3,'2026-06-07 18:36:28',NULL,1,54000,55000,1000,'selesai'),
(4,'2026-06-07 18:38:08',4,1,14000000,15000000,1000000,'selesai'),
(5,'2026-10-09 21:21:05',NULL,1,37000,100000,63000,'selesai');

INSERT INTO detail_transaksi (id_detail,id_transaksi,id_menu,jumlah,harga_satuan,subtotal,nomor_tujuan) VALUES
(1,1,4,1,11000,11000,NULL),(2,2,5,1,26000,26000,NULL),
(3,3,12,1,54000,54000,'081234567899'),(4,4,14,1,14000000,14000000,NULL),
(5,5,4,1,11000,11000,NULL),(6,5,5,1,26000,26000,NULL);
