
'use strict';
const el=id=>document.getElementById(id);
let token='',registration=true;
const rp=v=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',minimumFractionDigits:0,maximumFractionDigits:2}).format(Number(v));
function mode(create){
 registration=create;el('signup').setAttribute('aria-pressed',String(create));el('signin').setAttribute('aria-pressed',String(!create));
 el('nameLabel').hidden=!create;el('nama').disabled=!create;el('pass').autocomplete=create?'new-password':'current-password';
 el('caption').textContent=create?'Buat akun uji':'Masuk ke akun uji';el('go').textContent=create?'Daftar dan masuk':'Masuk';el('msg').textContent='';
}
el('signup').onclick=()=>mode(true);el('signin').onclick=()=>mode(false);
function showAuth(){token=''; el('rows').replaceChildren();el('records').hidden=true;el('who').textContent='';el('session').textContent='';el('jwtResult').textContent='Sesi berakhir. Silakan masuk kembali.';el('change').close();el('pass').value='';el('auth').hidden=false;el('home').hidden=true;mode(false)}
async function api(method,path,body,probe=false){
 const headers={Accept:'application/json'};
 if(token)headers.Authorization='Bearer '+token;
 if(body)headers['Content-Type']='application/json';
 const res=await fetch('/api/'+path,{method,headers,body:body?JSON.stringify(body):undefined,cache:'no-store'});
 const item=document.createElement('div');item.className='trace'; item.textContent=method+' /api/'+path+'  ·  '+res.status;
 el('log').prepend(item);if(el('log').children.length>9)el('log').lastChild.remove();
 if(probe){if(res.status!==401)throw new Error('Periksa status server.');return;}
 const json=res.status===204?{}:await res.json();
 if(!res.ok){
  if(res.status===401){if(token)showAuth();throw new Error(path==='auth/login'?'Email atau kata sandi tidak cocok.':'Silakan masuk kembali.');}
  if(res.status===409&&path==='auth/register'){mode(false);throw new Error('Email sudah terdaftar. Silakan masuk.');}
  throw new Error(json.errors?Object.values(json.errors).flat().join(' '):json.message||'Periksa isian.');
 }
 return json.data;
}
async function busy(work){
 el('msg').textContent=''; const buttons=[...document.querySelectorAll('button')];
 buttons.forEach(b=>b.disabled=true);
 try{await work()}catch(e){el('msg').textContent=e instanceof TypeError?'Periksa server di jendela terminal.':e.message}
 finally{buttons.forEach(b=>b.disabled=false)}
}
async function summary(){
 const d=await api('GET','dashboard'); el('balance').textContent=rp(d.total_balance);el('inc').textContent=rp(d.summary.income);el('out').textContent=rp(d.summary.expense);await historyRows();
}
el('account').onsubmit=e=>{e.preventDefault();busy(async()=>{
 const info={email:el('email').value.trim(),password:el('pass').value};
 if(registration){await api('POST','auth/register',{nama:el('nama').value.trim(),...info});mode(false)}
 const session=await api('POST','auth/login',info);
 el('pass').value='';token=session.access_token;el('session').textContent='Masa berlaku JWT saat terbit: '+(session.expires_in/60)+' menit.';
 const account=await api('GET','me'); el('who').textContent=account.nama;el('jwtResult').textContent='HTTP 200 · Akses profil diizinkan dengan JWT.';await summary();el('auth').hidden=true;el('home').hidden=false;
})};
el('logout').onclick=()=>busy(async()=>{await api('POST','auth/logout',{});
 try{await api('GET','me',undefined,true);showAuth();el('jwtResult').textContent='HTTP 401 · Token lama ditolak setelah keluar.';}
 catch(e){showAuth();throw new Error('Sesi ditutup. Pemeriksaan ulang token belum berhasil.')}});
function cat(){return el('kind').value==='income'?'Uang saku':'Makan'}
function describe(){el('saveinfo').textContent='Tombol ini menyimpan transaksi ke dompet Tunai uji dengan kategori '+cat()+'. Dompet dan kategori dibuat jika belum ada.'}
el('kind').onchange=describe;describe();
el('add').onsubmit=e=>{e.preventDefault();busy(async()=>{
 const date=new Intl.DateTimeFormat('sv-SE',{timeZone:'Asia/Jakarta',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());
 const kind=el('kind').value,amount=String(el('amount').value)+'.00',nama=cat();
 if(!/^[1-9][0-9]{0,11}\.00$/.test(amount))throw new Error('Masukkan angka rupiah tanpa titik atau koma.');
 let wallet=(await api('GET','wallets')).find(w=>w.nama==='Tunai uji');
 let category=(await api('GET','categories')).find(c=>c.nama===nama&&c.kind===kind);
 if(wallet&&!wallet.is_active||category&&!category.is_active)throw new Error('Dompet atau kategori sudah diarsipkan. Aktifkan kembali lewat API.');
 if(!wallet)wallet=await api('POST','wallets',{nama:'Tunai uji',wallet_type:'cash',opening_balance:'0.00',opening_date:date});
 if(!category)category=await api('POST','categories',{nama,kind});
 await api('POST','transactions',{wallet_id:wallet.id,category_id:category.id,kind,amount,occurred_on:date});
 el('amount').value='';await summary()
})};

async function probe(){
 if(token){await api('GET','me');el('jwtResult').textContent='HTTP 200 · Akses profil diizinkan dengan JWT.';}
 else {await api('GET','me',undefined,true);el('jwtResult').textContent='HTTP 401 · Profil terlindungi sebelum masuk.';}
 el('ping').textContent='API aktif';
}
el('probe').onclick=()=>busy(probe);
el('refresh').onclick=()=>busy(summary);
let editedId=null;
async function historyRows(){
 const data=await api('GET','transactions');
 const rows=el('rows');rows.replaceChildren();el('records').hidden=false;
 if(!data.length)rows.textContent='Belum ada transaksi.';
 for(const t of data){
  const row=document.createElement('div');row.className='entry';
  const info=document.createElement('div');
  const label=document.createElement('strong');
  label.textContent=({income:'Pemasukan',expense:'Pengeluaran',transfer:'Transfer'}[t.kind]||t.kind)+' · '+rp(t.amount);
  const line=document.createElement('small');line.textContent='#'+t.id+' · '+t.occurred_on+(t.note?' · '+t.note:'');
  info.append(label,line);
  const change=document.createElement('button');change.className='quiet';change.type='button';change.textContent='Ubah';
  change.onclick=()=>busy(async()=>{
   const v=await api('GET','transactions/'+t.id);
   editedId=v.id;el('value').value=v.amount;el('note').value=v.note||'';el('warning').textContent='';el('change').showModal();
  });
  const del=document.createElement('button');del.type='button';del.className='quiet danger';del.textContent='Hapus';
  del.onclick=()=>{if(confirm('Hapus transaksi #'+t.id+' senilai '+rp(t.amount)+' dan hitung ulang saldo?'))busy(async()=>{
   await api('DELETE','transactions/'+t.id);await summary();
  })};
  row.append(info,change,del);rows.append(row);
 }
}
el('cancel').onclick=()=>el('change').close();
el('edit').onsubmit=e=>{e.preventDefault();busy(async()=>{
 const amount=el('value').value.trim().replace(',','.');
 if(!/^(0|[1-9][0-9]{0,15})([.][0-9]{1,2})?$/.test(amount)){el('warning').textContent='Tulis nominal tanpa pemisah ribuan.';return}
 try {await api('PATCH','transactions/'+editedId,{amount,note:el('note').value.trim()||null})}
 catch(err){if(!el('change').open)throw err;el('warning').textContent=err.message;return}
 el('change').close();await summary();
})};
busy(probe);
