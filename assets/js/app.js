(() => {
 const root=document.documentElement;
 const saved=localStorage.getItem('classroom-theme');
 if(saved) root.dataset.theme=saved;
 const theme=document.getElementById('themeToggle');
 theme?.addEventListener('click',()=>{const next=root.dataset.theme==='dark'?'light':'dark';root.dataset.theme=next;localStorage.setItem('classroom-theme',next);});
 document.getElementById('menuToggle')?.addEventListener('click',()=>document.getElementById('sidebar')?.classList.toggle('open'));
 const search=document.getElementById('globalSearch'), results=document.getElementById('searchResults');let timer;
 search?.addEventListener('input',()=>{clearTimeout(timer);const q=search.value.trim();if(q.length<2){results.classList.add('hidden');return;}timer=setTimeout(async()=>{try{const r=await fetch('api/search.php?q='+encodeURIComponent(q));const data=await r.json();results.innerHTML=data.length?data.map(x=>`<a href="${escapeHtml(x.url)}"><span>${escapeHtml(x.label)}</span><small>${escapeHtml(x.category)}</small></a>`).join(''):'<p class="empty">Tidak ditemukan.</p>';results.classList.remove('hidden');}catch{results.innerHTML='<p class="empty">Pencarian gagal.</p>';results.classList.remove('hidden');}},180);});
 document.addEventListener('click',e=>{if(!e.target.closest('.global-search'))results?.classList.add('hidden');});
 document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();search?.focus();}});
 function escapeHtml(v){return String(v).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
 document.querySelectorAll('.toast').forEach(t=>setTimeout(()=>t.classList.add('fade'),4500));
})();