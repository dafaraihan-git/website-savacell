<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/helpers.php';
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/auth.php';
requireLogin();
$pageTitle='Dashboard';
$revenue=dbOne("SELECT COALESCE(SUM(total_bayar),0) v FROM transaksi WHERE status='selesai'")['v'];
$count=dbOne("SELECT COUNT(*) v FROM transaksi WHERE status='selesai'")['v'];
$customers=dbOne("SELECT COUNT(*) v FROM pelanggan")['v'];
$products=dbOne("SELECT COUNT(*) v FROM menu")['v'];
$today=dbOne("SELECT COALESCE(SUM(total_bayar),0) v FROM transaksi WHERE date(tanggal_transaksi)=date('now','localtime') AND status='selesai'")['v'];
$chart=dbAll("SELECT date(tanggal_transaksi) tgl, SUM(total_bayar) total FROM transaksi WHERE tanggal_transaksi>=date('now','localtime','-6 days') AND status='selesai' GROUP BY date(tanggal_transaksi) ORDER BY tgl");
$kategori=dbAll("SELECT m.kategori,SUM(dt.subtotal) total FROM detail_transaksi dt JOIN menu m ON m.id_menu=dt.id_menu JOIN transaksi t ON t.id_transaksi=dt.id_transaksi WHERE t.status='selesai' GROUP BY m.kategori");
$recent=dbAll("SELECT t.*,p.nama_pelanggan,g.nama_pegawai FROM transaksi t LEFT JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan JOIN pegawai g ON g.id_pegawai=t.id_pegawai ORDER BY t.tanggal_transaksi DESC LIMIT 8");
require_once __DIR__ . '/../../app/views/admin_header.php';
$defaultPassword=false;
foreach(['admin','kasir1'] as $u){$pw=dbOne('SELECT password FROM pegawai WHERE username=?',[$u]);if($pw && password_verify('12345',$pw['password'])){$defaultPassword=true;}}
if($defaultPassword):?><div class="flash error">Segera ganti password default</div><?php endif;?>
<div class="dashboard-intro"><div><p class="section-kicker">RINGKASAN TOKO</p><h2>Selamat datang kembali.</h2><p>Berikut aktivitas Sava Cell sejauh ini.</p></div><a class="button-primary" href="<?= url('admin/page/transaksi.php') ?>"><i class="fa-solid fa-plus"></i> Transaksi baru</a></div>
<div class="card-grid" data-card-grid>
  <div class="summary-card metric-card" data-card><span class="metric-icon"><i class="fa-solid fa-wallet"></i></span><small>Total pendapatan</small><b><?= rupiah((int)$revenue) ?></b><span class="metric-note">Semua transaksi selesai</span></div>
  <div class="summary-card metric-card" data-card><span class="metric-icon icon-violet"><i class="fa-solid fa-receipt"></i></span><small>Transaksi</small><b><?= (int)$count ?></b><span class="metric-note">Jumlah seluruh transaksi</span></div>
  <div class="summary-card metric-card" data-card><span class="metric-icon icon-amber"><i class="fa-solid fa-users"></i></span><small>Pelanggan</small><b><?= (int)$customers ?></b><span class="metric-note">Terdaftar di toko</span></div>
  <div class="summary-card metric-card" data-card><span class="metric-icon icon-green"><i class="fa-solid fa-boxes-stacked"></i></span><small>Produk</small><b><?= (int)$products ?></b><span class="metric-note">Termasuk produk nonaktif</span></div>
</div>
<div class="today-strip"><span class="today-icon"><i class="fa-regular fa-sun"></i></span><span><small>Pendapatan hari ini</small><b><?= rupiah((int)$today) ?></b></span><span class="today-side-note">Terus pantau perkembangan tokomu.</span></div>
<div class="chart-grid" data-card-grid><section class="panel chart-panel" data-card><div class="panel-heading"><div><p class="section-kicker">PERFORMA</p><h3>Penjualan 7 hari terakhir</h3></div><span class="panel-unit">Dalam rupiah</span></div><canvas id="lineChart"></canvas></section><section class="panel chart-panel category-panel" data-card><div class="panel-heading"><div><p class="section-kicker">KOMPOSISI</p><h3>Penjualan per kategori</h3></div></div><canvas id="donutChart"></canvas></section></div>
<section class="panel table-panel"><div class="panel-heading"><div><p class="section-kicker">AKTIVITAS</p><h3>Transaksi terbaru</h3></div><a href="<?= url('admin/page/laporan.php') ?>" class="text-link">Lihat laporan <i class="fa-solid fa-arrow-right"></i></a></div><div class="table-scroll"><table class="table"><thead><tr><th>ID</th><th>Tanggal</th><th>Pelanggan</th><th>Kasir</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach($recent as$r):?><tr><td class="mono">#<?= (int)$r['id_transaksi']?></td><td><?= e(tglIndo($r['tanggal_transaksi']))?></td><td><?= e($r['nama_pelanggan']??'-')?></td><td><?= e($r['nama_pegawai'])?></td><td class="amount"><?= rupiah((int)$r['total_bayar'])?></td><td><span class="status-pill status-<?= e($r['status']) ?>"><?= e(ucfirst($r['status']))?></span></td></tr><?php endforeach?></tbody></table></div></section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('lineChart'),{type:'line',data:{labels:<?=json_encode(array_map(fn($r)=>date('d/m',strtotime($r['tgl'])),$chart))?>,datasets:[{label:'Pendapatan',data:<?=json_encode(array_map(fn($r)=>(int)$r['total'],$chart))?>,borderColor:'#00c4f5',tension:.4,fill:true,backgroundColor:'rgba(0,196,245,.08)'}]},options:{plugins:{legend:{display:false}}}});
new Chart(document.getElementById('donutChart'),{type:'doughnut',data:{labels:<?=json_encode(array_map(fn($r)=>ucfirst($r['kategori']),$kategori))?>,datasets:[{data:<?=json_encode(array_map(fn($r)=>(int)$r['total'],$kategori))?>,backgroundColor:['#00c4f5','#8b5cf6','#10b981','#f59e0b']}]}});
</script>
<?php require_once __DIR__.'/../../app/views/admin_footer.php';?>
