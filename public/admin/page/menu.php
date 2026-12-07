<?php
require_once __DIR__.'/../../../app/config.php';require_once __DIR__.'/../../../app/helpers.php';require_once __DIR__.'/../../../app/db.php';require_once __DIR__.'/../../../app/auth.php';requireAdmin();$pageTitle='Produk';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verifyCsrf())exit('CSRF tidak valid');
 if(isset($_POST['delete'])){
  $id=(int)$_POST['delete'];try{dbRun('DELETE FROM menu WHERE id_menu=?',[$id]);flash('Produk dihapus','success');}catch(PDOException$e){flash('Produk sudah punya riwayat transaksi, nonaktifkan saja','error');}header('Location:'.url('admin/page/menu.php'));exit;
 }
 if(isset($_POST['toggle'])){dbRun('UPDATE menu SET is_active=1-is_active WHERE id_menu=?',[(int)$_POST['toggle']]);header('Location:'.url('admin/page/menu.php'));exit;}
 $foto=$_POST['old_foto']??null;
 if(!empty($_FILES['foto']['name'])){$f=$_FILES['foto'];if($f['size']>2*1024*1024)exit('Ukuran foto maksimal 2 MB');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);if(!in_array($mime,['image/jpeg','image/png','image/webp','image/gif']))exit('Format foto tidak didukung');$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'][$mime];$foto='prod_'.bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($f['tmp_name'],PROJECT_ROOT.'/public/uploads/products/'.$foto);}
 $nama=trim((string)$_POST['nama']);$harga=max(0,(int)$_POST['harga']);$stok=max(0,(int)$_POST['stok']);$kat=$_POST['kategori'];$active=isset($_POST['is_active'])?1:0;
 if(!in_array($kat,['pulsa','paket data','aksesoris','voucher'],true))exit('Kategori tidak valid');
 if(!empty($_POST['id']))dbRun('UPDATE menu SET nama_produk=?,harga_jual=?,kategori=?,foto_produk=?,stok=?,is_active=? WHERE id_menu=?',[$nama,$harga,$kat,$foto,$stok,$active,(int)$_POST['id']]);else dbInsert('INSERT INTO menu(nama_produk,harga_jual,kategori,foto_produk,stok,is_active) VALUES(?,?,?,?,?,?)',[$nama,$harga,$kat,$foto,$stok,$active]);flash('Produk disimpan','success');header('Location:'.url('admin/page/menu.php'));exit;
}
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $keyword = '%' . $q . '%';

    $rows = dbAll(
        'SELECT * FROM menu
         WHERE nama_produk LIKE ? OR kategori LIKE ?
         ORDER BY kategori, nama_produk',
        [$keyword, $keyword]
    );
} else {
    $rows = dbAll(
        'SELECT * FROM menu ORDER BY kategori, nama_produk'
    );
}require_once __DIR__.'/../../../app/views/admin_header.php';?>
<div class="panel"><h3>Tambah / Ubah Produk</h3><form method="post" enctype="multipart/form-data" class="form-grid"><?=csrfField()?><input type="hidden" name="id" id="menuId"><input type="hidden" name="old_foto" id="oldFoto"><label>Nama<input name="nama" id="menuNama" required></label><label>Harga<input name="harga" id="menuHarga" type="number" required></label><label>Kategori<select name="kategori" id="menuKat"><?php foreach(['pulsa','paket data','aksesoris','voucher'] as$k):?><option><?=$k?></option><?php endforeach?></select></label><label>Stok<input name="stok" id="menuStok" type="number" value="0"></label><label>Foto<input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,.gif"></label><label><input type="checkbox" name="is_active" id="menuActive" checked> Aktif</label><button class="btn">Simpan</button></form></div>
<div class="panel mt-6">

    <h3>Daftar Produk</h3>

    <form method="GET" action="<?=e(url('admin/page/menu.php'))?>" style="margin-bottom:20px; display:flex; gap:10px;">

        <input
            type="text"
            name="q"
            placeholder="Cari nama atau kategori produk..."
            value="<?=e($q)?>"
        >

        <button type="submit" class="btn">Cari</button>

        <a href="<?=e(url('admin/page/menu.php'))?>" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <table class="table">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($rows)): ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">
                    Produk tidak ditemukan.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?=e($r['nama_produk'])?></td>
                    <td><?=e($r['kategori'])?></td>
                    <td><?=rupiah((int)$r['harga_jual'])?></td>
                    <td><?=e($r['stok'])?></td>
                    <td><?= $r['is_active'] ? 'Aktif' : 'Nonaktif' ?></td>

                    <td>
                        <button class="btn"
                            onclick='editmenu(<?=json_encode($r,JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>
                            Ubah
                        </button>

                        <form method="post" style="display:inline">
                            <?=csrfField()?>
                            <button class="btn btn-secondary"
                                name="toggle"
                                value="<?=$r['id_menu']?>">
                                <?= $r['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </button>
                        </form>

                        <form method="post"
                            style="display:inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            <?=csrfField()?>
                            <button class="btn btn-danger"
                                type="submit"
                                name="delete"
                                value="<?=$r['id_menu']?>">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>
<script>function editmenu(r){menuId.value=r.id_menu;menuNama.value=r.nama_produk;menuHarga.value=r.harga_jual;menuKat.value=r.kategori;menuStok.value=r.stok;oldFoto.value=r.foto_produk||'';menuActive.checked=!!r.is_active}</script>
<?php require_once __DIR__.'/../../../app/views/admin_footer.php';?>
