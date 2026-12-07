PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS pegawai (
  id_pegawai   INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_pegawai TEXT NOT NULL,
  username     TEXT NOT NULL UNIQUE,
  password     TEXT NOT NULL,
  level        TEXT NOT NULL DEFAULT 'kasir' CHECK (level IN ('admin','kasir')),
  created_at   TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);

CREATE TABLE IF NOT EXISTS pelanggan (
  id_pelanggan   INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_pelanggan TEXT NOT NULL,
  no_hp          TEXT NOT NULL UNIQUE,
  poin           INTEGER NOT NULL DEFAULT 0,
  created_at     TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);

CREATE TABLE IF NOT EXISTS menu (
  id_menu     INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_produk TEXT NOT NULL,
  harga_jual  INTEGER NOT NULL DEFAULT 0 CHECK (harga_jual >= 0),
  kategori    TEXT NOT NULL CHECK (kategori IN ('pulsa','paket data','aksesoris','voucher')),
  foto_produk TEXT,
  stok        INTEGER NOT NULL DEFAULT 0 CHECK (stok >= 0),
  is_active   INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0,1)),
  created_at  TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);

CREATE TABLE IF NOT EXISTS bahan_baku (
  id_bahan   INTEGER PRIMARY KEY AUTOINCREMENT,
  nama_bahan TEXT NOT NULL,
  stok_sisa  INTEGER NOT NULL DEFAULT 0 CHECK (stok_sisa >= 0),
  satuan     TEXT DEFAULT 'unit',
  created_at TEXT NOT NULL DEFAULT (datetime('now','localtime')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now','localtime'))
);

CREATE TRIGGER IF NOT EXISTS trg_bahan_baku_updated
AFTER UPDATE ON bahan_baku
FOR EACH ROW WHEN NEW.updated_at = OLD.updated_at
BEGIN
  UPDATE bahan_baku SET updated_at = datetime('now','localtime') WHERE id_bahan = NEW.id_bahan;
END;

CREATE TABLE IF NOT EXISTS transaksi (
  id_transaksi      INTEGER PRIMARY KEY AUTOINCREMENT,
  tanggal_transaksi TEXT NOT NULL DEFAULT (datetime('now','localtime')),
  id_pelanggan      INTEGER REFERENCES pelanggan(id_pelanggan) ON DELETE SET NULL,
  id_pegawai        INTEGER NOT NULL REFERENCES pegawai(id_pegawai),
  total_bayar       INTEGER NOT NULL DEFAULT 0,
  bayar             INTEGER NOT NULL DEFAULT 0,
  kembalian         INTEGER NOT NULL DEFAULT 0,
  status            TEXT NOT NULL DEFAULT 'selesai' CHECK (status IN ('selesai','batal'))
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
  id_detail     INTEGER PRIMARY KEY AUTOINCREMENT,
  id_transaksi  INTEGER NOT NULL REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
  id_menu       INTEGER NOT NULL REFERENCES menu(id_menu),
  jumlah        INTEGER NOT NULL DEFAULT 1 CHECK (jumlah > 0),
  harga_satuan  INTEGER NOT NULL DEFAULT 0,
  subtotal      INTEGER NOT NULL DEFAULT 0,
  nomor_tujuan  TEXT
);

CREATE INDEX IF NOT EXISTS idx_transaksi_tanggal  ON transaksi(tanggal_transaksi);
CREATE INDEX IF NOT EXISTS idx_transaksi_pelanggan ON transaksi(id_pelanggan);
CREATE INDEX IF NOT EXISTS idx_transaksi_pegawai  ON transaksi(id_pegawai);
CREATE INDEX IF NOT EXISTS idx_detail_transaksi   ON detail_transaksi(id_transaksi);
CREATE INDEX IF NOT EXISTS idx_detail_menu        ON detail_transaksi(id_menu);
CREATE INDEX IF NOT EXISTS idx_menu_kategori      ON menu(kategori, is_active);
