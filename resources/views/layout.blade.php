<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buku Tugas</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--hijau:#1f4d3f;--muda:#e3ece6;--kertas:#f1f3ef;--tinta:#17241f;--kuning:#f2b83a;--merah:#b4412f;--garis:#d5ddd7}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;background:var(--kertas);color:var(--tinta);font:16px/1.55 'Plus Jakarta Sans',sans-serif}
h1,h2,h3{margin:0;line-height:1.2} h1{font-size:2rem;font-weight:800} h2{font-size:1.15rem} a{color:inherit} form{margin:0}
.kepala{background:var(--hijau);color:#fff}
.lebar{max-width:1120px;margin:auto;padding:0 24px}
.kepala .lebar{display:flex;justify-content:space-between;align-items:center;height:66px}
.merek{font-weight:800;font-size:1.3rem}.merek:before{content:"";display:inline-block;width:14px;height:20px;background:var(--kuning);margin-right:10px;vertical-align:-3px}
input,select,textarea,button,.tombol{font:inherit;color:var(--tinta);padding:10px 14px;border:1.5px solid var(--garis);border-radius:8px;background:#fff}
button,.tombol{cursor:pointer;font-weight:600;text-decoration:none;text-align:center}
.utama{background:var(--hijau);border-color:var(--hijau);color:#fff}
.aksen{background:var(--kuning);border-color:var(--kuning)}
:focus-visible{outline:3px solid var(--kuning);outline-offset:2px}
.sapa{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin:28px auto 18px}
.angka{display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border:1.5px solid var(--garis);border-radius:12px}
.angka div{padding:16px 20px;border-left:1.5px solid var(--garis)}.angka div:first-child{border:0}
.angka b{display:block;font-size:2rem;font-weight:800;color:var(--hijau)}
.dua{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:24px;margin-top:24px;margin-bottom:40px;align-items:start}
.panel{background:#fff;border:1.5px solid var(--garis);border-radius:12px;padding:20px;margin-bottom:20px}
.cari{display:grid;grid-template-columns:1fr 1fr auto;gap:10px;margin-bottom:8px}
.cari>*{min-width:0}.cari input{grid-column:1/-1}
.judulgrup{margin:22px 0 4px;padding-bottom:8px;border-bottom:3px solid var(--hijau)}
.baris{display:flex;gap:14px;padding:16px 0;border-bottom:1.5px solid var(--garis);align-items:flex-start}
.tgl{width:60px;flex:none;text-align:center;background:var(--muda);border-radius:8px;padding:6px 0;font-weight:600}.tgl b{display:block;font-size:1.5rem;font-weight:800}
.isi{flex:1;min-width:0;overflow-wrap:anywhere}
.label{display:inline-block;font-size:.8rem;font-weight:600;padding:2px 10px;border-radius:99px;background:var(--muda);margin:6px 4px 0 0}
.tinggi{background:var(--kuning)}.telat{background:var(--merah);color:#fff}
.cek{width:32px;height:32px;padding:0;border-radius:50%;border-color:var(--hijau);flex:none}
.usai strong{text-decoration:line-through;opacity:.55}.usai .cek{background:var(--hijau);color:#fff}
.aksi{display:flex;gap:8px}.aksi a,.aksi button{font-size:.85rem;padding:5px 12px;border:1.5px solid var(--garis);border-radius:6px;background:#fff;text-decoration:none;font-weight:600}
progress{width:100%;height:10px;accent-color:var(--hijau)}
.kosong{text-align:center;padding:56px 20px}
.belah{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.sisi{background:var(--hijau);color:#fff;display:flex;flex-direction:column;justify-content:center;padding:8%}
.sisi h1{font-size:2.8rem;margin:28px 0 14px}
.fitur{list-style:none;padding:0;margin:12px 0;max-width:400px}.fitur li{padding:12px 0 12px 16px;margin-bottom:10px;border-left:6px solid var(--kuning)}
.tengah{display:flex;align-items:center;justify-content:center;padding:32px}
.kolom{display:grid;gap:14px;width:100%;max-width:380px}
.kolom input:not([type=checkbox]),.kolom select,.kolom textarea{width:100%;display:block;margin-top:4px}
.kolom .penuh{grid-column:1/-1}
.isian{max-width:720px;margin:32px auto}.isian .kolom{max-width:none;grid-template-columns:1fr 1fr;margin-top:18px}
.info{max-width:1072px;margin:16px auto 0;padding:10px 16px;background:var(--kuning);border-radius:8px}
@media(max-width:820px){.dua,.belah{grid-template-columns:1fr}.sisi{padding:32px 24px}.fitur{display:none}.angka{grid-template-columns:1fr 1fr}.cari,.isian .kolom{grid-template-columns:1fr}.baris{flex-wrap:wrap}}
</style></head><body>
@auth
<header class="kepala"><div class="lebar"><span class="merek">Buku Tugas</span>
<form method="POST" action="{{ route('logout') }}">@csrf <button class="aksen">Keluar</button></form></div></header>
@endauth
@if(session('pesan'))<p class="info">{{ session('pesan') }}</p>@endif
@if($errors->any())<p class="info">{{ $errors->first() }}</p>@endif
@yield('isi')
</body></html>
