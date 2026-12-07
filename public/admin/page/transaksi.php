<?php
require_once __DIR__.'/../../../app/config.php';
require_once __DIR__.'/../../../app/helpers.php';
require_once __DIR__.'/../../../app/db.php';
require_once __DIR__.'/../../../app/auth.php';
requireLogin();
$pageTitle='Kasir / POS';
if($_SERVER['REQUEST_METHOD']==='POST'){
 header('Content-Type: application/json');
 if(!verifyCsrf()){http_response_code(403);echo json_encode(['ok'=>false,'msg'=>'CSRF tidak valid']);exit;}
 $items=json_decode((string)($_POST['items']??'[]'),true);$bayar=(int)($_POST['bayar']??0);$pelId=(int)($_POST['id_pelanggan']??0)?:null;
 if(!is_array($items)||!count($items)){echo json_encode(['ok'=>false,'msg'=>'Keranjang kosong']);exit;}
 $pdo=db();$validated=[];$total=0;$warning=[];
 try{
  $pdo->beginTransaction();
  foreach($items as$item){
   $qty=max(1,(int)($item['qty']??1));$id=(int)($item['id_menu']??0);
   $p=dbOne('SELECT * FROM menu WHERE id_menu=? AND is_active=1',[$id]);if(!$p)throw new RuntimeException('Produk tidak ditemukan atau tidak aktif');
   if($qty>$p['stok'])throw new RuntimeException('Stok '.$p['nama_produk'].' tidak cukup');
   $sub=(int)$p['harga_jual']*$qty;$total+=(int)$sub;
   $validated[]=['id'=>$id,'nama'=>$p['nama_produk'],'kategori'=>$p['kategori'],'qty'=>$qty,'harga'=>(int)$p['harga_jual'],'subtotal'=>$sub,'nomor'=>trim((string)($item['nomor_tujuan']??''))];
  }
  if($bayar<$total)throw new RuntimeException('Uang bayar kurang dari total');
  $trx=dbInsert('INSERT INTO transaksi (tanggal_transaksi,id_pelanggan,id_pegawai,total_bayar,bayar,kembalian,status) VALUES (?,?,?,?,?,?,\'selesai\')',[date('Y-m-d H:i:s'),$pelId,$_SESSION['pegawai']['id'],$total,$bayar,$bayar-$total]);
  foreach($validated as$v){
   dbRun('INSERT INTO detail_transaksi (id_transaksi,id_menu,jumlah,harga_satuan,subtotal,nomor_tujuan) VALUES (?,?,?,?,?,?)',[$trx,$v['id'],$v['qty'],$v['harga'],$v['subtotal'],in_array($v['kategori'],['pulsa','paket data','voucher'])&&$v['nomor']!==''?$v['nomor']:null]);
   if(dbRun('UPDATE menu SET stok=stok-? WHERE id_menu=? AND stok>=?',[$v['qty'],$v['id'],$v['qty']])===0)throw new RuntimeException('Stok '.$v['nama'].' tidak cukup');
   if(in_array($v['kategori'],['pulsa','paket data'])){
    $nama=bahanUntukProduk($v['nama']);if($nama){$bahan=dbOne('SELECT * FROM bahan_baku WHERE nama_bahan=?',[$nama]);if($bahan&&$bahan['stok_sisa']<$v['subtotal'])$warning[]='Saldo '.$nama.' tidak cukup';elseif($bahan)dbRun('UPDATE bahan_baku SET stok_sisa=stok_sisa-? WHERE id_bahan=?',[$v['subtotal'],$bahan['id_bahan']]);}
   }
  }
  if($pelId)dbRun('UPDATE pelanggan SET poin=poin+? WHERE id_pelanggan=?',[(int)floor($total/1000),$pelId]);
  $pdo->commit();echo json_encode(['ok'=>true,'trx_id'=>(int)$trx,'total'=>$total,'kembalian'=>$bayar-$total]+($warning?['warning'=>implode('; ',$warning)]:[]));
 }catch(Throwable$e){if($pdo->inTransaction())$pdo->rollBack();echo json_encode(['ok'=>false,'msg'=>$e->getMessage()]);}exit;
}
function bahanUntukProduk(string$name):?string{
 if(stripos($name,'Telkomsel')!==false)return'Saldo Telkomsel';if(stripos($name,'Indosat')!==false)return'Saldo Indosat';if(stripos($name,'XL')!==false||stripos($name,'Axis')!==false)return'Saldo XL/Axis';if(stripos($name,'Tri')!==false)return'Saldo Tri';if(stripos($name,'Smartfren')!==false)return'Saldo Smartfren';return null;
}
if(isset($_GET['search_pelanggan'])){header('Content-Type:application/json');$q='%'.trim((string)$_GET['search_pelanggan']).'%';echo json_encode(dbAll("SELECT id_pelanggan,nama_pelanggan,no_hp,poin FROM pelanggan WHERE nama_pelanggan LIKE ? OR no_hp LIKE ? LIMIT 8",[$q,$q]));exit;}
$products=dbAll('SELECT * FROM menu WHERE is_active=1 ORDER BY kategori,nama_produk');
require_once __DIR__.'/../../../app/views/admin_header.php';
?>
<div class="pos-layout">
<section class="pos-catalog">
 <div class="catalog-toolbar"><div><p class="section-kicker">PENJUALAN / KASIR</p><h2>Katalog produk</h2><p>Pilih produk untuk memulai transaksi.</p></div><label class="product-search"><i class="fa-solid fa-magnifying-glass"></i><input id="prodSearch" placeholder="Cari produk..." autocomplete="off"></label></div>
 <div id="filters" class="category-tabs"><button type="button" class="active" data-kat="">Semua</button><?php foreach(['pulsa','paket data','aksesoris','voucher'] as$cat):?><button type="button" data-kat="<?=e($cat)?>"><?=e(ucwords($cat))?></button><?php endforeach?></div>
 <div class="pos-grid" id="productGrid" data-card-grid><?php foreach($products as$p):?><div class="pos-product" data-id="<?= (int)$p['id_menu']?>" data-nama="<?=e($p['nama_produk'])?>" data-harga="<?= (int)$p['harga_jual']?>" data-stok="<?= (int)$p['stok']?>" data-kat="<?=e($p['kategori'])?>" data-card tabindex="0" role="button"><span class="pos-product-icon"><i class="fa-solid <?= $p['kategori']==='pulsa'?'fa-sim-card':($p['kategori']==='paket data'?'fa-wifi':($p['kategori']==='voucher'?'fa-ticket':'fa-headphones')) ?>"></i></span><span class="pos-product-category"><?=e(ucwords($p['kategori']))?></span><b><?=e($p['nama_produk'])?></b><span class="pos-product-bottom"><strong><?=rupiah((int)$p['harga_jual'])?></strong><small>Stok <?= (int)$p['stok']?></small></span><span class="pos-add"><i class="fa-solid fa-plus"></i></span></div><?php endforeach?></div>
</section>
<aside class="pos-checkout-panel">
 <div class="checkout-heading"><div><p class="section-kicker">TRANSAKSI BARU</p><h2>Keranjang</h2></div><span class="checkout-counter"><i class="fa-solid fa-basket-shopping"></i></span></div>
 <label class="customer-search-label">Pelanggan <span>opsional</span><div class="customer-search"><i class="fa-solid fa-user"></i><input id="pelSearch" placeholder="Nama atau nomor HP"></div></label><input type="hidden" id="pelId"><div id="pelResult" class="customer-results"></div>
 <div id="posItems" class="pos-cart-items"></div>
 <div class="checkout-summary"><div class="total-row"><span>Total pembayaran</span><strong id="posTotal">Rp 0</strong></div><label class="pay-label" for="bayar">Uang diterima</label><input id="bayar" type="number" min="0" class="pay-input" placeholder="Masukkan nominal"><div class="quick-pay"><button type="button" data-pay="50000">50 rb</button><button type="button" data-pay="100000">100 rb</button><button type="button" data-pay="200000">200 rb</button><button type="button" data-pay="exact">Uang pas</button></div><button id="checkout" class="checkout-submit"><i class="fa-solid fa-check"></i> Selesaikan transaksi</button><p class="checkout-footnote"><i class="fa-solid fa-lock"></i> Transaksi dicatat dengan aman</p></div>
</aside>
</div>
<script>
const cart=[];
const qs=s=>document.querySelector(s),rup=n=>'Rp '+Number(n).toLocaleString('id-ID');
function render(){let total=0;qs('#posItems').innerHTML='';cart.forEach((x,i)=>{total+=x.harga*x.qty;const d=document.createElement('div');d.className='mb-2 p-2 border-b border-white/10';d.innerHTML=`<b>${x.nama}</b><div><button data-m="${i}">-</button> ${x.qty} <button data-p="${i}">+</button></div><small>${rup(x.harga*x.qty)}</small>${['pulsa','paket data','voucher'].includes(x.kat)?`<input class="tujuan mt-2" data-i="${i}" placeholder="Nomor tujuan" value="${x.nomor||''}">`:''}`;qs('#posItems').appendChild(d)});qs('#posTotal').textContent=rup(total)}
document.querySelectorAll('.pos-product').forEach(el=>el.onclick=()=>{const d=el.dataset,x=cart.find(v=>v.id===d.id);if(x){if(x.qty>=+d.stok)return alert('Stok tidak cukup');x.qty++}else cart.push({id:d.id,nama:d.nama,harga:+d.harga,stok:+d.stok,kat:d.kat,qty:1,nomor:''});render()});
qs('#posItems').onclick=e=>{const p=e.target.dataset.p,m=e.target.dataset.m;if(p){if(cart[+p].qty<cart[+p].stok)cart[+p].qty++;else alert('Stok tidak cukup')}if(m){cart[+m].qty--;if(cart[+m].qty<1)cart.splice(+m,1)}render()};
qs('#posItems').oninput=e=>{if(e.target.classList.contains('tujuan'))cart[+e.target.dataset.i].nomor=e.target.value};
qs('#pelSearch').oninput=async e=>{if(!e.target.value){qs('#pelResult').innerHTML='';return}const r=await fetch('?search_pelanggan='+encodeURIComponent(e.target.value));const rows=await r.json();qs('#pelResult').innerHTML=rows.map(x=>`<button data-pel="${x.id_pelanggan}" data-name="${x.nama_pelanggan}">${x.nama_pelanggan} - ${x.no_hp}</button>`).join('')};
qs('#pelResult').onclick=e=>{if(e.target.dataset.pel){qs('#pelId').value=e.target.dataset.pel;qs('#pelSearch').value=e.target.dataset.name}};
let category='';
function filterProducts(){const term=qs('#prodSearch').value.trim().toLowerCase();document.querySelectorAll('.pos-product').forEach(el=>el.style.display=el.dataset.nama.toLowerCase().includes(term)&&(!category||el.dataset.kat===category)?'':'none')}
qs('#prodSearch').oninput=filterProducts;
qs('#filters').onclick=e=>{const btn=e.target.closest('[data-kat]');if(!btn)return;category=btn.dataset.kat;qs('#filters').querySelectorAll('button').forEach(b=>b.classList.toggle('active',b===btn));filterProducts()};
document.querySelector('.quick-pay').onclick=e=>{const btn=e.target.closest('[data-pay]');if(!btn)return;qs('#bayar').value=btn.dataset.pay==='exact'?cart.reduce((sum,item)=>sum+item.harga*item.qty,0):btn.dataset.pay};
qs('#checkout').onclick=async()=>{if(!cart.length)return alert('Keranjang kosong');for(const x of cart)if(['pulsa','paket data','voucher'].includes(x.kat)&&!x.nomor.trim())return alert('Nomor tujuan wajib diisi');const fd=new FormData();fd.append('csrf','<?=e(csrfToken())?>');fd.append('bayar',qs('#bayar').value||0);fd.append('id_pelanggan',qs('#pelId').value);fd.append('items',JSON.stringify(cart.map(x=>({id_menu:x.id,qty:x.qty,nomor_tujuan:x.nomor}))));const r=await fetch(location.href,{method:'POST',body:fd,headers:{'X-CSRF-Token':'<?=e(csrfToken())?>'}});const j=await r.json();if(j.ok){alert('Transaksi berhasil'+(j.warning?'\\n'+j.warning:''));location.reload()}else alert(j.msg)};
</script>
<?php require_once __DIR__.'/../../../app/views/admin_footer.php';?>
