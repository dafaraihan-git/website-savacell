<?php
require_once __DIR__.'/../../../app/config.php';require_once __DIR__.'/../../../app/helpers.php';require_once __DIR__.'/../../../app/db.php';require_once __DIR__.'/../../../app/auth.php';requireLogin();$pageTitle='Pelanggan';
if($_SERVER['REQUEST_METHOD']==='POST'){if(!verifyCsrf()){http_response_code(403);exit('CSRF tidak valid');}if(isset($_POST['delete'])){dbRun('DELETE FROM pelanggan WHERE id_pelanggan=?',[(int)$_POST['delete']]);flash('Pelanggan dihapus');}elseif(isset($_POST['id'])&&$_POST['id']){dbRun('UPDATE pelanggan SET nama_pelanggan=?,no_hp=?,poin=? WHERE id_pelanggan=?',[trim($_POST['nama']),trim($_POST['no_hp']),max(0,(int)$_POST['poin']),(int)$_POST['id']]);flash('Pelanggan diperbarui');}else{dbInsert('INSERT INTO pelanggan(nama_pelanggan,no_hp,poin) VALUES(?,?,?)',[trim($_POST['nama']),trim($_POST['no_hp']),max(0,(int)$_POST['poin'])]);flash('Pelanggan ditambahkan');}header('Location:'.url('admin/page/pelanggan.php'));exit;}
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $keyword = '%' . $q . '%';
    $rows = dbAll(
        'SELECT * FROM pelanggan
         WHERE nama_pelanggan LIKE ? OR no_hp LIKE ?
         ORDER BY nama_pelanggan',
        [$keyword, $keyword]
    );
} else {
    $rows = dbAll('SELECT * FROM pelanggan ORDER BY nama_pelanggan');
}
require_once __DIR__.'/../../../app/views/admin_header.php';?>
<div class="panel"><h3>Tambah / Ubah Pelanggan</h3><form method="post" class="form-grid"><?=csrfField()?><?= '<input type="hidden" name="id" id="editId">'?><label>Nama<input name="nama" id="editNama" required></label><label>No HP<input name="no_hp" id="editHp" required></label><label>Poin<input name="poin" id="editPoin" type="number" value="0"></label><button class="btn">Simpan</button></form></div>
<div class="panel mt-6">

<form method="GET" action="<?=e(url('admin/page/pelanggan.php'))?>" style="margin-bottom:20px; display:flex; gap:10px;">
    <input type="text"
           name="q"
           placeholder="Cari nama atau nomor HP pelanggan..."
           value="<?=e($q)?>">
    <button type="submit" class="btn">Cari</button>
    <a href="<?=e(url('admin/page/pelanggan.php'))?>" class="btn btn-secondary">Reset</a>
</form>

<table class="table">
    <tr><th>Nama</th><th>No HP</th><th>Poin</th><th>Aksi</th></tr>
    <?php if (empty($rows)): ?>
    <tr>
        <td colspan="4" style="text-align:center; padding:20px;">
            Pelanggan tidak ditemukan.
        </td>
    </tr>
<?php else: ?>
    <?php foreach($rows as $r): ?>
        <tr>
            <td><?=e($r['nama_pelanggan'])?></td>
            <td><?=e($r['no_hp'])?></td>
            <td><?=e($r['poin'])?></td>
            <td>
                <button class="btn" onclick='edit(<?=json_encode($r,JSON_HEX_APOS|JSON_HEX_QUOT)?>)'>
                    Ubah
                </button>

                <form method="post"
                      style="display:inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                    <?=csrfField()?>
                    <button class="btn btn-danger"
                            name="delete"
                            value="<?=$r['id_pelanggan']?>">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
    </table></div>
<script>function edit(r){document.querySelector('#editId').value=r.id_pelanggan;document.querySelector('#editNama').value=r.nama_pelanggan;document.querySelector('#editHp').value=r.no_hp;document.querySelector('#editPoin').value=r.poin}</script>
<?php require_once __DIR__.'/../../../app/views/admin_footer.php';?>
