<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/db.php';
$pulsa = dbAll("SELECT * FROM menu WHERE kategori='pulsa' AND is_active=1 ORDER BY harga_jual ASC LIMIT 12");
$data = dbAll("SELECT * FROM menu WHERE kategori='paket data' AND is_active=1 ORDER BY harga_jual ASC LIMIT 12");
$aksesoris = dbAll("SELECT * FROM menu WHERE kategori='aksesoris' AND is_active=1 ORDER BY harga_jual ASC LIMIT 6");
function operatorColor(string $name): array {
    foreach ([['Telkomsel','#e63946'],['Indosat','#f59e0b'],['XL','#3b82f6'],['Axis','#a855f7'],['Tri','#10b981'],['Smartfren','#ef4444']] as $op) if (stripos($name,$op[0])!==false) return $op;
    return ['Sava Cell','#00c4f5'];
}
?>
<!doctype html><html lang="id" class="js"><head>
<script>document.documentElement.className+=' js';</script>
<script>document.documentElement.dataset.theme=localStorage.getItem('sava-cell-theme')==='light'?'light':'dark';</script>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sava Cell - Counter HP & Pulsa Terpercaya</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
<link rel="stylesheet" href="<?= asset('css/design.css') ?>"></head>
<body class="storefront">
<div class="progress-bar"></div>
<nav class="navbar site-nav">
  <div class="site-nav-inner">
    <a href="#" class="site-brand"><span class="brand-mark">S</span><span>Sava<span class="brand-light">Cell</span></span></a>
    <div class="site-links"><a href="#layanan">Layanan</a><a href="#harga-pulsa">Pulsa</a><a href="#harga-data">Paket data</a><a href="#aksesoris">Aksesoris</a><a href="#lokasi">Lokasi</a></div>
    <div class="nav-actions"><button class="theme-toggle" data-theme-toggle type="button" aria-label="Tema terang"><i class="fa-solid fa-sun" aria-hidden="true"></i><span>Tema terang</span></button><a class="nav-contact" href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener">Hubungi <i class="fa-solid fa-arrow-up-right-from-square"></i></a><button class="mobile-menu" type="button" aria-label="Buka navigasi" aria-expanded="false"><i class="fa-solid fa-bars"></i></button></div>
  </div>
</nav>
<main>
<section class="hero-section">
  <div class="hero-decor decor-one" data-hero-background></div><div class="hero-decor decor-two" data-hero-background></div>
  <div class="hero-wrap">
    <div class="hero-copy" data-hero-text>
      <p class="eyebrow"><span class="eyebrow-dot"></span> TOKO SELULER LOKAL · TANJUNGTANI</p>
      <h1 data-hero-title>Semua kebutuhan<br>ponsel, <span class="text-gradient">lebih dekat.</span></h1>
      <p class="hero-description">Isi pulsa, pilih paket data, atau cari aksesoris harian. Pesan dengan mudah, kami siapkan untuk Anda.</p>
      <div class="hero-actions"><a href="#harga-pulsa" class="button-primary">Lihat pilihan <i class="fa-solid fa-arrow-down"></i></a><a class="button-quiet" href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Tanya dulu</a></div>
      <div class="hero-proof"><span class="proof-icon"><i class="fa-solid fa-location-dot"></i></span><span><b>Melayani sekitar Prambon</b><small>Ramah, praktis, dekat rumah</small></span></div>
    </div>
    <div class="hero-visual" data-hero-foreground>
      <div class="visual-caption">TEMUKAN YANG ANDA BUTUHKAN <span>01 — 04</span></div>
      <div class="feature-tile tile-main"><span class="tile-icon"><i class="fa-solid fa-sim-card"></i></span><span class="tile-label">PULSA & DATA</span><strong>Selalu<br>terhubung.</strong><i class="fa-solid fa-arrow-up-right-from-square tile-arrow"></i></div>
      <div class="feature-tile tile-small"><span class="tile-icon"><i class="fa-solid fa-headphones"></i></span><span class="tile-label">AKSESORIS</span><strong>Teman<br>perangkatmu.</strong></div>
      <div class="visual-note"><span class="note-star">✳</span><span>Yang penting, ada<br>di Sava Cell.</span></div>
      <div class="visual-orbit orbit-a"></div><div class="visual-orbit orbit-b"></div>
    </div>
  </div>
  <a href="#layanan" class="scroll-cue"><span>JELAJAHI TOKO</span><i class="fa-solid fa-arrow-down"></i></a>
</section>

<section id="layanan" class="content-section services-section">
 <div class="section-shell">
  <div class="section-heading"><div><p class="section-kicker">01 / LAYANAN</p><h2 data-split-title>Layanan yang<br>membuat mudah.</h2></div><p class="section-intro">Dari kebutuhan rutin sampai aksesori baru, semua bisa ditemukan di satu tempat.</p></div>
  <div class="service-grid" data-card-grid>
  <?php foreach ([['fa-sim-card','Isi Pulsa','Semua operator'],['fa-wifi','Paket Data','Internet hemat'],['fa-headphones','Aksesoris','Pelengkap HP'],['fa-ticket','Voucher','Hiburan digital'],['fa-mobile-screen','Service HP','Perawatan unit'],['fa-credit-card','Bayar Tagihan','Praktis'],['fa-gift','Produk Spesial','Penawaran menarik'],['fa-comments','Bantuan','Siap membantu']] as $i=>$s): ?>
    <div data-card><div class="card-face service-card"><span class="service-icon"><i class="fa-solid <?= e($s[0]) ?>"></i></span><span class="service-index">0<?= $i+1 ?></span><h3><?= e($s[1]) ?></h3><p><?= e($s[2]) ?></p></div></div>
  <?php endforeach; ?>
  </div>
 </div>
</section>

<?php function productCard(array $p): void { $op=operatorColor($p['nama_produk']); ?>
  <div data-card class="shop-card product-card" data-id="<?= (int)$p['id_menu'] ?>" data-nama="<?= e($p['nama_produk']) ?>" data-harga="<?= (int)$p['harga_jual'] ?>" data-stok="<?= (int)$p['stok'] ?>" data-kat="<?= e($p['kategori']) ?>" tabindex="0" role="button" aria-label="Tambahkan <?= e($p['nama_produk']) ?> ke keranjang">
    <div class="card-face product-face">
      <div class="product-art">
       <span class="operator-tag" style="--operator:<?= e($op[1]) ?>"><?= e($op[0]) ?></span>
       <?php if ($p['foto_produk']): ?><img src="<?= url('uploads/products/' . $p['foto_produk']) ?>" alt="<?= e($p['nama_produk']) ?>"><?php else: ?><span class="product-placeholder"><i class="fa-solid <?= $p['kategori']==='paket data'?'fa-wifi':'fa-sim-card' ?>"></i></span><?php endif; ?>
       <span class="add-product"><i class="fa-solid fa-plus"></i></span>
      </div>
      <div class="product-info"><span class="product-category"><?= e(ucwords($p['kategori'])) ?></span><h3><?= e($p['nama_produk']) ?></h3><p><?= rupiah((int)$p['harga_jual']) ?></p></div>
    </div>
  </div>
<?php } ?>

<section id="harga-pulsa" class="content-section catalog-section"><div class="section-shell"><div class="section-heading"><div><p class="section-kicker">02 / PILIHAN HARI INI</p><h2 data-split-title>Pulsa, siap<br>dalam sekejap.</h2></div><a class="text-link" href="#harga-data">Lihat paket data <i class="fa-solid fa-arrow-right"></i></a></div><div class="product-grid" data-card-grid><?php if($pulsa){foreach($pulsa as$p)productCard($p);}else echo '<p class="empty-state">Produk pulsa belum tersedia.</p>'?></div></div></section>
<section id="harga-data" class="content-section data-section"><div class="section-shell"><div class="section-heading"><div><p class="section-kicker">03 / INTERNET</p><h2 data-split-title>Paket data untuk<br>setiap aktivitas.</h2></div><p class="section-intro">Pilih kuota yang pas untuk hari-hari Anda.</p></div><div class="product-grid" data-card-grid><?php if($data){foreach($data as$p)productCard($p);}else echo '<p class="empty-state">Paket data belum tersedia.</p>'?></div></div></section>
<section id="aksesoris" class="content-section catalog-section"><div class="section-shell"><div class="section-heading"><div><p class="section-kicker">04 / PELENGKAP</p><h2 data-split-title>Aksesoris pilihan,<br>untuk perangkatmu.</h2></div><p class="section-intro">Barang sederhana yang bikin penggunaan ponsel jadi lebih nyaman.</p></div><div class="product-grid accessory-grid" data-card-grid><?php if($aksesoris){foreach($aksesoris as$p)productCard($p);}else echo '<p class="empty-state">Aksesoris belum tersedia.</p>'?></div></div></section>

<section class="visit-banner"><div class="section-shell visit-inner"><div><p class="section-kicker">PESAN DENGAN MUDAH</p><h2>Butuh isi ulang hari ini?</h2><p>Masukkan pilihan Anda ke keranjang, lalu lanjutkan pesanan lewat WhatsApp.</p></div><a href="#harga-pulsa" class="button-light">Mulai belanja <i class="fa-solid fa-arrow-right"></i></a></div></section>
<section id="lokasi" class="content-section location-section"><div class="section-shell"><div class="section-heading"><div><p class="section-kicker">05 / TEMUKAN KAMI</p><h2 data-split-title>Singgah sebentar,<br>kami dekat.</h2></div><p class="section-intro">Toko lokal untuk kebutuhan digital dan perangkat sehari-hari.</p></div><div class="location-grid" data-card-grid><div data-card><div class="card-face location-card"><span class="location-icon"><i class="fa-solid fa-location-dot"></i></span><p class="section-kicker">ALAMAT TOKO</p><h3>Datang langsung</h3><p>gg kades, RT.14/RW.04, Tanjungtani, Kec. Prambon, Kabupaten Nganjuk, Jawa Timur 64484</p><a href="https://maps.google.com/?q=gg+kades,+Tanjungtani,+Nganjuk" target="_blank" rel="noopener">Buka peta <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div></div><div data-card><div class="card-face location-card hours-card"><span class="location-icon"><i class="fa-regular fa-clock"></i></span><p class="section-kicker">JAM OPERASIONAL</p><h3>Setiap hari</h3><p class="hours-value">08.00 <span>sampai</span> 21.00</p><p>Waktu Indonesia Barat</p></div></div></div></div></section>
<section class="help-section"><div class="section-shell help-inner"><span class="help-mark"><i class="fa-brands fa-whatsapp"></i></span><div><p class="section-kicker">ADA YANG BISA KAMI BANTU?</p><h2 data-split-title>Tanya langsung saja.</h2><p>Tim Sava Cell siap membantu memilih kebutuhan yang sesuai.</p></div><a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" target="_blank" rel="noopener" class="button-primary">Chat WhatsApp <i class="fa-solid fa-arrow-up-right-from-square"></i></a></div></section>
</main>
<footer class="site-footer"><div class="section-shell"><a href="#" class="site-brand"><span class="brand-mark">S</span><span>Sava<span class="brand-light">Cell</span></span></a><span>&copy; <?= date('Y') ?> Sava Cell · Tanjungtani</span></div></footer>

<button id="cartFab" aria-label="Keranjang"><i class="fa-solid fa-bag-shopping"></i><span id="cartBadge">0</span></button>
<div class="cart-overlay" id="cartOverlay"></div><aside class="cart-drawer" id="cartDrawer" aria-hidden="true">
  <div class="p-5 flex justify-between border-b border-white/10"><b>Keranjang</b><button id="closeCart">Tutup</button></div>
  <div id="cartItems" class="cart-items flex-1 p-4" data-lenis-prevent></div>
  <div class="p-5 border-t border-white/10"><div class="flex justify-between mb-4"><span>Total</span><b id="cartTotal">Rp 0</b></div><button id="checkoutOpen" class="w-full py-3 rounded-xl font-bold" style="background:linear-gradient(135deg,#00c4f5,#0077aa)">Checkout via WhatsApp</button></div>
</aside>
<div class="checkout-modal" id="checkoutModal"><div class="modal-box" data-lenis-prevent><div class="flex justify-between"><h3 class="font-bold text-lg">Ringkasan Pesanan</h3><button id="checkoutClose">Tutup</button></div><div id="checkoutSummary" class="my-5 text-sm"></div><label>Nama Pemesan<input id="buyerName" class="ph-input mt-2" placeholder="Nama Anda"></label><button id="checkoutWa" class="w-full mt-5 py-3 rounded-xl font-bold bg-emerald-500">Kirim ke WhatsApp</button></div></div>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>
<script type="module" src="<?= asset('js/main.js') ?>"></script>
<script src="<?= asset('js/theme.js') ?>"></script>
<script>
window.cart=[];
const $=s=>document.querySelector(s), rup=n=>'Rp '+Number(n).toLocaleString('id-ID');
function renderCart(){
 const box=$('#cartItems'),badge=$('#cartBadge');let total=0,count=0;
 box.innerHTML=window.cart.length?'':'<p class="text-slate-500 text-center">Keranjang kosong</p>';
 window.cart.forEach((it,i)=>{total+=it.harga*it.qty;count+=it.qty;
 const row=document.createElement('div');row.className='mb-3 p-3 rounded-xl border border-white/10';
 row.innerHTML=`<div class="flex justify-between gap-2"><b class="text-sm">${it.nama}</b><button data-remove="${i}">&times;</button></div><p class="text-cyan-400 text-sm">${rup(it.harga*it.qty)}</p><div class="flex items-center gap-2 mt-2"><button class="qty-btn" data-minus="${i}">-</button><span>${it.qty}</span><button class="qty-btn" data-plus="${i}">+</button></div>${['pulsa','paket data','voucher'].includes(it.kat)?`<input class="ph-input mt-3 tujuan" data-index="${i}" placeholder="Nomor tujuan" value="${it.nomor||''}">`:''}`;
 box.appendChild(row)});
 $('#cartTotal').textContent=rup(total);badge.textContent=count;badge.style.display=count?'block':'none';
}
function openCart(){document.querySelector('#cartDrawer').classList.add('open');document.querySelector('#cartOverlay').classList.add('show');document.querySelector('#cartDrawer').setAttribute('aria-hidden','false');window.lenis?.stop()}
function closeCart(){document.querySelector('#cartDrawer').classList.remove('open');document.querySelector('#cartOverlay').classList.remove('show');document.querySelector('#cartDrawer').setAttribute('aria-hidden','true');window.lenis?.start()}
document.querySelectorAll('.shop-card').forEach(card=>card.addEventListener('click',()=>{
 const d=card.dataset,id=Number(d.id),ex=window.cart.find(x=>x.id===id);
 if(ex){if(ex.qty>=Number(d.stok))return alert('Stok tidak mencukupi');ex.qty++}else window.cart.push({id:id,nama:d.nama,harga:Number(d.harga),stok:Number(d.stok),kat:d.kat,qty:1,nomor:''});
 renderCart();
}));
document.querySelectorAll('.shop-card').forEach(card=>card.addEventListener('keydown',e=>{
 if(e.key==='Enter'||e.key===' '){e.preventDefault();card.click()}
}));
$('#cartFab').onclick=openCart;$('#closeCart').onclick=closeCart;$('#cartOverlay').onclick=closeCart;
document.querySelector('#cartItems').addEventListener('click',e=>{
 const plus=e.target.dataset.plus,minus=e.target.dataset.minus,remove=e.target.dataset.remove;
 if(plus===undefined&&minus===undefined&&remove===undefined)return;
 if(plus!==undefined){const i=Number(plus);if(window.cart[i].qty<window.cart[i].stok)window.cart[i].qty++;else alert('Stok tidak mencukupi')}
 if(minus!==undefined){const i=Number(minus);window.cart[i].qty--;if(window.cart[i].qty<=0)window.cart.splice(i,1)}
 if(remove!==undefined)window.cart.splice(Number(remove),1);renderCart();
});
document.querySelector('#cartItems').addEventListener('input',e=>{if(e.target.classList.contains('tujuan'))window.cart[Number(e.target.dataset.index)].nomor=e.target.value});
$('#checkoutOpen').onclick=()=>{if(!window.cart.length)return alert('Keranjang kosong');for(const i of window.cart)if(['pulsa','paket data','voucher'].includes(i.kat)&&!i.nomor?.trim())return alert('Nomor tujuan wajib diisi');
 $('#checkoutModal').classList.add('show');window.lenis?.stop();
 let total=0;$('#checkoutSummary').innerHTML=window.cart.map(i=>{total+=i.harga*i.qty;return `<div class="flex justify-between border-b border-white/10 py-2"><span>${i.nama} x${i.qty}${i.nomor?`<br><small>Tujuan: ${i.nomor}</small>`:''}</span><b>${rup(i.harga*i.qty)}</b></div>`}).join('')+`<div class="flex justify-between mt-3"><b>Total</b><b>${rup(total)}</b></div>`;
};
$('#checkoutClose').onclick=()=>{$('#checkoutModal').classList.remove('show');window.lenis?.start()};
$('#checkoutWa').onclick=()=>{
 const nama=$('#buyerName').value.trim();if(!nama)return alert('Nama pemesan wajib diisi');
 let total=0,lines=[`Halo Sava Cell, saya ${nama} ingin memesan:`];
 window.cart.forEach((i,n)=>{const sub=i.harga*i.qty;total+=sub;lines.push(`${n+1}. ${i.nama} x${i.qty} - ${rup(sub)}${i.nomor?` (Tujuan: ${i.nomor})`:''}`)});
 lines.push(`Total: ${rup(total)}`);location.href='https://wa.me/<?= e(WHATSAPP_NUMBER) ?>?text='+encodeURIComponent(lines.join('\n'));
};
</script>
</body></html>
