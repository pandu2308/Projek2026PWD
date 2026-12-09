// Logika frontend DompetKu. Data tersimpan lokal melalui localStorage.
(()=>{
    const root=document.getElementById('dompetku-preview');
    const data=window.DOMPETKU_SEED;
    const $=id=>root.querySelector('#'+id);
    const rupiah=n=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(n);
    const escape=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const cat=id=>data.categories.find(c=>c.id===id);
    const wallet=id=>data.wallets.find(w=>w.id===id);
    const titles={dashboard:'Ringkasan keuangan',transactions:'Catatan transaksi',budgets:'Anggaran bulanan',wallets:'Dompet pribadi'};
    // Data demo disimpan pada browser untuk origin yang sedang digunakan.
    const STORAGE_KEY='dompetku-vscode-transactions-v1';
    let storageAvailable=true;
    const seedTransactions=()=>data.transactions.map(t=>({...t}));
    function validStoredRows(rows){
      if(!Array.isArray(rows))return false;
      const ids=new Set();
      const running=Object.fromEntries(data.wallets.map(w=>[w.id,w.opening_balance]));
      for(const t of rows){
        if(!t||!Number.isSafeInteger(t.id)||t.id<1||ids.has(t.id))return false;
        ids.add(t.id);
        if(!['income','expense','transfer'].includes(t.kind)||!wallet(t.wallet_id))return false;
        if(!Number.isSafeInteger(t.amount)||t.amount<1||t.amount>1000000000)return false;
        if(typeof t.date!=='string'||!/^2026-11-\d{2}$/.test(t.date)||t.date<'2026-11-01'||t.date>'2026-11-30')return false;
        if(typeof t.note!=='string'||t.note.length>500)return false;
        if(t.kind==='transfer'){
          if(t.category_id!==null||!wallet(t.destination_wallet_id)||t.destination_wallet_id===t.wallet_id)return false;
        }else if(t.destination_wallet_id!==null||!cat(t.category_id)||cat(t.category_id).kind!==t.kind)return false;
        running[t.wallet_id]+=t.kind==='income'?t.amount:-t.amount;
        if(t.kind==='transfer')running[t.destination_wallet_id]+=t.amount;
      }
      return Object.values(running).every(n=>Number.isSafeInteger(n)&&n>=0);
    }
    let transactions=seedTransactions();
    try{
      const saved=window.localStorage.getItem(STORAGE_KEY);
      if(saved!==null){
        const rows=JSON.parse(saved);
        if(validStoredRows(rows))transactions=rows;
        else $('dk-status').textContent='Data lokal tidak valid. Data contoh ditampilkan.';
      }
    }catch{
      storageAvailable=false;
      $('dk-status').textContent='Penyimpanan browser tidak tersedia. Perubahan berlaku selama halaman dibuka.';
    }
    function persist(){
      try{window.localStorage.setItem(STORAGE_KEY,JSON.stringify(transactions));storageAvailable=true;return true;}
      catch{storageAvailable=false;return false;}
    }

    function balances(){const b=Object.fromEntries(data.wallets.map(w=>[w.id,w.opening_balance]));transactions.forEach(t=>{b[t.wallet_id]+=(t.kind==='income'?t.amount:-t.amount);if(t.kind==='transfer')b[t.destination_wallet_id]+=t.amount});return b;}
    function openPage(page){root.querySelectorAll('[data-page]').forEach(b=>b.setAttribute('aria-selected',String(b.dataset.page===page)));Object.keys(titles).forEach(k=>$('dk-'+k).hidden=k!==page);$('dk-title').textContent=titles[page];}
    root.querySelectorAll('[data-page]').forEach(b=>b.addEventListener('click',()=>openPage(b.dataset.page)));
    $('dk-see-all').addEventListener('click',()=>openPage('transactions'));
    function rows(list){return list.map(t=>{const title=t.kind==='transfer'?'Transfer ke '+wallet(t.destination_wallet_id).name:cat(t.category_id).name;const sign=t.kind==='income'?'+':t.kind==='expense'?'−':'';return '<tr><td class="dk-trans-date">'+Number(t.date.slice(-2))+' Nov</td><td>'+escape(title)+'<span class="dk-note">'+escape(t.note||'Tanpa catatan')+'</span></td><td>'+escape(wallet(t.wallet_id).name)+'<span class="dk-badge">'+(t.kind==='transfer'?' · Transfer':'')+'</span></td><td class="dk-number '+(t.kind==='income'?'dk-in':'dk-out')+'">'+sign+rupiah(t.amount)+'</td></tr>'}).join('')||'<tr><td colspan="4">Belum ada transaksi jenis ini.</td></tr>';}
    function budgetMarkup(list){return list.map(b=>{const spent=transactions.filter(t=>t.kind==='expense'&&t.category_id===b.category_id).reduce((s,t)=>s+t.amount,0);const percent=spent*100/b.amount;const remain=b.amount-spent;return '<div class="dk-budgetrow '+(remain<0?'dk-over':'')+'"><div class="dk-budgetlabel"><span>'+escape(cat(b.category_id).name)+'</span><span class="dk-budgetvalues">'+rupiah(spent)+' / '+rupiah(b.amount)+'</span></div><div class="dk-track" role="progressbar" aria-label="Pemakaian anggaran '+escape(cat(b.category_id).name)+'" aria-valuemin="0" aria-valuemax="100" aria-valuenow="'+Math.min(100,Math.round(percent))+'" aria-valuetext="'+Math.round(percent)+' persen"><div class="dk-bar" style="width:'+Math.min(100,percent)+'%"></div></div><div class="dk-budgetmeta"><span>'+Math.round(percent)+'% terpakai</span><span>'+(remain<0?'Melebihi '+rupiah(-remain):'Sisa '+rupiah(remain))+'</span></div></div>'}).join('');}
    function render(){const b=balances();$('dk-balance').textContent=rupiah(Object.values(b).reduce((s,n)=>s+n,0));$('dk-income').textContent=rupiah(transactions.filter(t=>t.kind==='income').reduce((s,t)=>s+t.amount,0));$('dk-expense').textContent=rupiah(transactions.filter(t=>t.kind==='expense').reduce((s,t)=>s+t.amount,0));const sorted=[...transactions].sort((a,b)=>b.date.localeCompare(a.date)||b.id-a.id);$('dk-recent').innerHTML=rows(sorted.slice(0,5));$('dk-all').innerHTML=rows(sorted.filter(t=>$('dk-filter').value==='all'||t.kind===$('dk-filter').value));$('dk-budget-short').innerHTML=budgetMarkup(data.budgets.filter(b=>[4,5,9].includes(b.category_id)));$('dk-budget-full').innerHTML=budgetMarkup(data.budgets);$('dk-wallet-grid').innerHTML=data.wallets.map(w=>'<section class="dk-section"><h3>'+escape(w.name)+'</h3><div class="dk-value">'+rupiah(b[w.id])+'</div><p class="dk-sub">Saldo awal '+rupiah(w.opening_balance)+'</p></section>').join('');}
    function syncKind(){const transfer=$('dk-kind').value==='transfer';$('dk-category-field').hidden=transfer;$('dk-destination-field').hidden=!transfer;$('dk-wallet-label').textContent=transfer?'Dompet asal':'Dompet';$('dk-category').innerHTML=data.categories.filter(c=>c.kind===$('dk-kind').value).map(c=>'<option value="'+c.id+'">'+escape(c.name)+'</option>').join('');}
    $('dk-kind').addEventListener('change',syncKind);$('dk-filter').addEventListener('change',render);
    $('dk-add').addEventListener('click',()=>{$('dk-entry').hidden=false;$('dk-error').hidden=true;$('dk-amount').focus()});
    $('dk-cancel').addEventListener('click',()=>{$('dk-entry').hidden=true;$('dk-error').hidden=true});
    $('dk-form').addEventListener('submit',event=>{event.preventDefault();const kind=$('dk-kind').value;const wid=Number($('dk-wallet').value);const dest=kind==='transfer'?Number($('dk-destination').value):null;const amount=Number($('dk-amount').value);const date=$('dk-date').value;let error='';if(!Number.isSafeInteger(amount)||amount<=0||amount>1000000000)error='Isi nominal rupiah bulat yang valid.';else if(date<'2026-11-01'||date>'2026-11-30')error='Pilih tanggal 1 sampai 30 November 2026 untuk data contoh.';else if(kind==='transfer'&&wid===dest)error='Dompet asal dan tujuan harus berbeda.';else if(kind!=='income'&&amount>balances()[wid])error='Saldo dompet tidak cukup.';if(error){$('dk-error').textContent=error;$('dk-error').hidden=false;return;}transactions.push({id:Math.max(0,...transactions.map(t=>t.id))+1,date,kind,wallet_id:wid,destination_wallet_id:dest,category_id:kind==='transfer'?null:Number($('dk-category').value),amount,note:$('dk-note').value.trim()});persist();render();$('dk-entry').hidden=true;$('dk-error').hidden=true;$('dk-amount').value='';$('dk-note').value='';$('dk-status').textContent=(storageAvailable?'Transaksi tersimpan di browser ini. Saldo dan anggaran diperbarui.':'Transaksi tersimpan sementara di halaman ini. Penyimpanan browser tidak tersedia.');openPage('dashboard');});
    $('dk-reset').addEventListener('click',()=>{
      if(!window.confirm('Kembalikan transaksi lokal ke 14 transaksi contoh awal?'))return;
      transactions=seedTransactions();persist();
      $('dk-entry').hidden=true;$('dk-error').hidden=true;
      $('dk-form').reset();syncKind();render();openPage('dashboard');
      $('dk-status').textContent=storageAvailable?'Data contoh berhasil dikembalikan.':'Data contoh ditampilkan. Penyimpanan browser tidak tersedia.';
    });
    syncKind();render();
  })();
