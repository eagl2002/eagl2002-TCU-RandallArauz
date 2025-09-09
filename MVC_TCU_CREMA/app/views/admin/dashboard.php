<section class="section container">
  <div class="section__head">
    <h2>Panel de Administración</h2>
    <p class="muted">Gestiona Organizaciones, Proyectos y Perfil desde una sola página.</p>
  </div>

  <div class="card glass" style="padding:12px">
    <!-- Tabs -->
    <nav style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px">
      <button class="btn btn--ghost" data-tab="orgs">Organizaciones</button>
      <button class="btn btn--ghost" data-tab="projects">Proyectos</button>
      <button class="btn btn--ghost" data-tab="profile">Perfil</button>
    </nav>

    <!-- ================= ORGANIZATIONS ================= -->
    <section data-panel="orgs" hidden>
      <div style="display:flex; gap:12px; align-items:center; justify-content:space-between; margin:8px 0 12px">
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap">
          <h3 style="margin:0">Organizaciones</h3>
          <input id="orgSearch" placeholder="Buscar..." style="padding:8px 10px;border-radius:10px;border:1px solid var(--stroke);background:rgba(255,255,255,.06);color:var(--ink)">
        </div>
        <div style="display:flex; gap:8px">
          <button class="btn btn--primary" id="orgNewBtn">Nueva</button>
          <button class="btn btn--outline" id="orgRefresh">Refrescar</button>
        </div>
      </div>

      <div class="card" style="overflow:auto">
        <table id="orgTable" style="width:100%; border-collapse:collapse">
          <thead>
            <tr>
              <th data-sort="id"   style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">ID</th>
              <th data-sort="name" style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Nombre</th>
              <th data-sort="website" style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Web</th>
              <th style="text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <form id="orgForm" class="form card glass" style="margin-top:14px">
        <input type="hidden" name="id">
        <div class="grid grid--2">
          <label>Nombre
            <input name="name" required>
          </label>
          <label>Logo URL
            <input name="logo_url" placeholder="https://...">
          </label>
        </div>
        <label>Descripción
          <textarea name="description" rows="3"></textarea>
        </label>
        <label>Sitio web
          <input name="website" placeholder="https://...">
        </label>
        <div style="display:flex;gap:8px">
          <button class="btn btn--primary" type="submit" id="orgSaveBtn">Guardar</button>
          <button class="btn btn--outline" type="button" id="orgCancel">Cancelar</button>
        </div>
      </form>
    </section>

    <!-- ================= PROJECTS ================= -->
    <section data-panel="projects" hidden>
      <div style="display:flex; gap:12px; align-items:center; justify-content:space-between; margin:8px 0 12px">
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap">
          <h3 style="margin:0">Proyectos</h3>
          <input id="projSearch" placeholder="Buscar..." style="padding:8px 10px;border-radius:10px;border:1px solid var(--stroke);background:rgba(255,255,255,.06);color:var(--ink)">
        </div>
        <div style="display:flex; gap:8px">
          <button class="btn btn--primary" id="projNewBtn">Nuevo</button>
          <button class="btn btn--outline" id="projRefresh">Refrescar</button>
        </div>
      </div>

      <div class="card" style="overflow:auto">
        <table id="projTable" style="width:100%; border-collapse:collapse">
          <thead>
            <tr>
              <th data-sort="id"     style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">ID</th>
              <th data-sort="title"  style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Título</th>
              <th data-sort="date"   style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Fecha</th>
              <th data-sort="organization_name" style="cursor:pointer;text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Organización</th>
              <th style="text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">PDF</th>
              <th style="text-align:left;padding:8px;border-bottom:1px solid var(--stroke)">Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <form id="projForm" class="form card glass" style="margin-top:14px">
        <input type="hidden" name="id">
        <div class="grid grid--2">
          <label>Título
            <input name="title" required>
          </label>
          <label>Fecha
            <input type="date" name="date">
          </label>
        </div>

        <label>Organización
          <select name="organization_id" id="projOrgSelect">
            <option value="">— Sin organización —</option>
          </select>
        </label>

        <label>Resumen
          <textarea name="summary" rows="3"></textarea>
        </label>

        <label>PDF URL
          <input name="pdf_url" placeholder="https://...">
        </label>

        <div style="display:flex;gap:8px">
          <button class="btn btn--primary" type="submit" id="projSaveBtn">Guardar</button>
          <button class="btn btn--outline" type="button" id="projCancel">Cancelar</button>
        </div>
      </form>
    </section>

    <!-- ================= PROFILE ================= -->
    <section data-panel="profile" hidden>
      <h3 style="margin:8px 0 12px">Perfil</h3>
      <form id="profileForm" class="form card glass">
        <label>Nombre
          <input name="name" required>
        </label>
        <label>Biografía
          <textarea name="bio" rows="5"></textarea>
        </label>
        <label>Foto (URL)
          <input name="photo_url" placeholder="https://...">
        </label>
        <label>CV (URL)
          <input name="cv_url" placeholder="https://...">
        </label>
        <div style="display:flex;gap:8px">
          <button class="btn btn--primary" type="submit" id="profSaveBtn">Guardar</button>
        </div>
      </form>
    </section>
  </div>
</section>

<!-- ===== Toast minimal ===== -->
<div id="toast" style="position:fixed;right:14px;bottom:14px;max-width:60ch;z-index:9999;display:none"></div>

<script>
/* ================= jfetch: CSRF + Method Override ================= */
async function jfetch(url, opts = {}) {
  const originalMethod = (opts.method || 'GET').toUpperCase();

  const headers = Object.assign(
    {'Accept':'application/json','Content-Type':'application/json','X-Requested-With':'XMLHttpRequest'},
    (window.CSRF_TOKEN ? {'X-CSRF': window.CSRF_TOKEN} : {})
  );

  // Fallback: si el server/proxy no acepta PUT/PATCH/DELETE, enviamos POST con override
  let method = originalMethod;
  if (!['GET','POST'].includes(originalMethod)) {
    headers['X-HTTP-Method-Override'] = originalMethod;
    method = 'POST';
  }

  const res = await fetch(url, {
    method,
    headers,
    body: opts.body ?? null,
    credentials: 'same-origin',
    cache: 'no-store'
  });

  const text = await res.text();
  let data = null;
  try { data = text ? JSON.parse(text) : null; } catch {}
  if (!res.ok) throw new Error((data && data.error) || `HTTP ${res.status}`);
  return data;
}

/* ================= Helpers ================= */
const $  = (s, r=document) => r.querySelector(s);
const $$ = (s, r=document) => Array.from(r.querySelectorAll(s));
function toast(msg, type='ok') {
  const el = $('#toast');
  el.textContent = msg;
  el.style.display = 'block';
  el.style.padding = '10px 14px';
  el.style.borderRadius = '12px';
  el.style.border = '1px solid var(--stroke)';
  el.style.background = type==='ok' ? 'rgba(42, 255, 157, .14)' : 'rgba(255, 99, 71, .16)';
  el.style.color = 'var(--ink)';
  clearTimeout(el.__t);
  el.__t = setTimeout(()=> el.style.display='none', 2400);
}
function readForm(form) {
  const d = {};
  new FormData(form).forEach((v,k)=>{ d[k] = (v === '' ? null : v); });
  return d;
}
function resetForm(form){ form.reset(); const idEl=form.elements.namedItem('id'); if(idEl) idEl.value=''; }
function fillForm(form, data) {
  Object.entries(data || {}).forEach(([k,v])=>{
    const el = form.elements.namedItem(k);
    if (el) el.value = v ?? '';
  });
}
function setBusy(btn, busy=true){
  if (!btn) return;
  btn.disabled = !!busy;
  btn.dataset.prevText = btn.dataset.prevText || btn.textContent;
  btn.textContent = busy ? 'Guardando...' : btn.dataset.prevText;
}
function setHash(tab){ location.hash = tab; }

/* ================= Tabs ================= */
const tabs = $$('button[data-tab]');
const panels = $$('section[data-panel]');
function showTab(name){
  panels.forEach(p=>p.hidden = p.getAttribute('data-panel') !== name);
  tabs.forEach(b=> b.classList.toggle('btn--primary', b.dataset.tab===name));
  setHash(name);
}
tabs.forEach(b=> b.addEventListener('click', ()=> showTab(b.dataset.tab)));
window.addEventListener('hashchange', ()=> showTab(location.hash.replace('#','') || 'orgs'));

/* ================= State ================= */
const state = {
  orgs: [],
  orgSort: {key:'id', dir:1},
  proj: [],
  projSort: {key:'id', dir:1},
};

/* ================= ORGS ================= */
const orgTbody = $('#orgTable tbody');
const orgForm  = $('#orgForm');
const orgSearch = $('#orgSearch');

function renderOrgs(){
  const q = (orgSearch.value||'').toLowerCase().trim();
  const data = state.orgs
    .filter(o => !q || (o.name||'').toLowerCase().includes(q) || (o.website||'').toLowerCase().includes(q))
    .sort((a,b)=>{
      const k = state.orgSort.key;
      if (k === 'id') return (Number(a.id) - Number(b.id)) * state.orgSort.dir;
      const av = (a[k] ?? '').toString().toLowerCase();
      const bv = (b[k] ?? '').toString().toLowerCase();
      if (av < bv) return -1*state.orgSort.dir;
      if (av > bv) return  1*state.orgSort.dir;
      return 0;
    });

  orgTbody.innerHTML = '';
  data.forEach(o=>{
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td style="padding:8px">${o.id}</td>
      <td style="padding:8px">${o.name ?? ''}</td>
      <td style="padding:8px">${o.website ? `<a href="${o.website}" target="_blank" rel="noopener noreferrer">Abrir</a>` : '<span class="muted">—</span>'}</td>
      <td style="padding:8px">
        <button class="btn btn--ghost" data-edit="${o.id}">Editar</button>
        <button class="btn btn--outline" data-del="${o.id}">Eliminar</button>
      </td>`;
    orgTbody.appendChild(tr);
  });
  // Rellenar select de proyectos
  const sel = $('#projOrgSelect');
  if (sel){
    const prev = sel.value;
    sel.innerHTML = '<option value="">— Sin organización —</option>';
    state.orgs.forEach(o => {
      const opt = document.createElement('option');
      opt.value = o.id;
      opt.textContent = o.name || ('#'+o.id);
      sel.appendChild(opt);
    });
    if (Array.from(sel.options).some(x=>x.value===prev)) sel.value = prev;
  }
}
async function loadOrgs(){
  const data = await jfetch('/admin/api/organizations');
  state.orgs = Array.isArray(data) ? data : [];
  renderOrgs();
}
orgTbody.addEventListener('click', async (e)=>{
  const idEdit = e.target?.dataset?.edit;
  const idDel  = e.target?.dataset?.del;
  if (idEdit){
    const row = state.orgs.find(x=> String(x.id)===String(idEdit));
    if (row) fillForm(orgForm, row);
    showTab('orgs');
  }
  if (idDel){
    if (!confirm('¿Eliminar organización?')) return;
    try {
      await jfetch('/admin/api/organizations?id='+idDel, {method:'DELETE', body: JSON.stringify({id:+idDel})});
      toast('Organización eliminada');
      await loadOrgs();
      const id = orgForm.elements.namedItem('id'); if (id && id.value==idDel) resetForm(orgForm);
      await loadProjects(); // actualizar referencia de nombres
    } catch(err){ toast('Error: '+err.message, 'err'); }
  }
});
$('#orgTable thead').addEventListener('click', e=>{
  const key = e.target?.dataset?.sort; if (!key) return;
  state.orgSort.dir = (state.orgSort.key===key) ? -state.orgSort.dir : 1;
  state.orgSort.key = key;
  renderOrgs();
});
orgSearch.addEventListener('input', renderOrgs);
$('#orgNewBtn').addEventListener('click', ()=>{
  resetForm(orgForm);
  orgForm.querySelector('input[name="name"]')?.focus();
});
$('#orgRefresh').addEventListener('click', ()=> loadOrgs());
$('#orgCancel').addEventListener('click', ()=> resetForm(orgForm));
orgForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const btn = $('#orgSaveBtn'); setBusy(btn,true);
  try {
    const d = readForm(orgForm);
    const method = d.id ? 'PUT' : 'POST';
    await jfetch('/admin/api/organizations', {method, body: JSON.stringify(d)});
    toast('Organización guardada');
    await loadOrgs(); resetForm(orgForm);
  } catch(err){ toast('Error: '+err.message, 'err'); }
  finally { setBusy(btn,false); }
});

/* ================= PROJECTS ================= */
const projTbody = $('#projTable tbody');
const projForm  = $('#projForm');
const projSearch = $('#projSearch');

function renderProjects(){
  const q = (projSearch.value||'').toLowerCase().trim();
  const data = state.proj
    .filter(p=>{
      const org = p.organization_name || (p.organization_id ? ('#'+p.organization_id) : '');
      return !q
          || (p.title||'').toLowerCase().includes(q)
          || (p.summary||'').toLowerCase().includes(q)
          || (org||'').toLowerCase().includes(q);
    })
    .sort((a,b)=>{
      const k = state.projSort.key;
      if (k === 'id') return (Number(a.id) - Number(b.id)) * state.projSort.dir;
      if (k === 'date') {
        const av = (a.date || '');
        const bv = (b.date || '');
        return (av < bv ? -1 : av > bv ? 1 : 0) * state.projSort.dir;
      }
      const av = (a[k] ?? '').toString().toLowerCase();
      const bv = (b[k] ?? '').toString().toLowerCase();
      if (av < bv) return -1*state.projSort.dir;
      if (av > bv) return  1*state.projSort.dir;
      return 0;
    });

  projTbody.innerHTML = '';
  data.forEach(p=>{
    const org = p.organization_name || (p.organization_id ? ('#'+p.organization_id) : '—');
    const date = (p.date||'').toString().slice(0,10);
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td style="padding:8px">${p.id}</td>
      <td style="padding:8px">${p.title ?? ''}</td>
      <td style="padding:8px">${date}</td>
      <td style="padding:8px">${org}</td>
      <td style="padding:8px">${p.pdf_url ? `<a href="${p.pdf_url}" target="_blank" rel="noopener noreferrer">Abrir</a>` : '<span class="muted">—</span>'}</td>
      <td style="padding:8px">
        <button class="btn btn--ghost" data-edit="${p.id}">Editar</button>
        <button class="btn btn--outline" data-del="${p.id}">Eliminar</button>
      </td>`;
    projTbody.appendChild(tr);
  });
}
async function loadProjects(){
  const data = await jfetch('/admin/api/projects');
  state.proj = Array.isArray(data) ? data : [];
  renderProjects();
}
projTbody.addEventListener('click', async (e)=>{
  const idEdit = e.target?.dataset?.edit;
  const idDel  = e.target?.dataset?.del;
  if (idEdit){
    const row = state.proj.find(x=> String(x.id)===String(idEdit));
    if (row) {
      fillForm(projForm, row);
      // Ajusta select org por id
      if (row.organization_id != null) {
        const sel = $('#projOrgSelect'); if (sel) sel.value = String(row.organization_id);
      }
    }
    showTab('projects');
  }
  if (idDel){
    if (!confirm('¿Eliminar proyecto?')) return;
    try {
      await jfetch('/admin/api/projects?id='+idDel, {method:'DELETE', body: JSON.stringify({id:+idDel})});
      toast('Proyecto eliminado');
      await loadProjects();
      const id = projForm.elements.namedItem('id'); if (id && id.value==idDel) resetForm(projForm);
    } catch(err){ toast('Error: '+err.message, 'err'); }
  }
});
$('#projTable thead').addEventListener('click', e=>{
  const key = e.target?.dataset?.sort; if (!key) return;
  state.projSort.dir = (state.projSort.key===key) ? -state.projSort.dir : 1;
  state.projSort.key = key;
  renderProjects();
});
projSearch.addEventListener('input', renderProjects);
$('#projNewBtn').addEventListener('click', ()=>{
  resetForm(projForm);
  projForm.querySelector('input[name="title"]')?.focus();
});
$('#projRefresh').addEventListener('click', ()=> loadProjects());
$('#projCancel').addEventListener('click', ()=> resetForm(projForm));
projForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const btn = $('#projSaveBtn'); setBusy(btn,true);
  try {
    const d = readForm(projForm);
    // normaliza select y fecha
    d.organization_id = (d.organization_id === '' || d.organization_id === null) ? null : +d.organization_id;
    d.date = (d.date === '' ? null : d.date);
    const method = d.id ? 'PUT' : 'POST';
    await jfetch('/admin/api/projects', {method, body: JSON.stringify(d)});
    toast('Proyecto guardado');
    await loadProjects(); resetForm(projForm);
  } catch(err){ toast('Error: '+err.message, 'err'); }
  finally { setBusy(btn,false); }
});

/* ================= PROFILE ================= */
const profForm = $('#profileForm');
profForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const btn = $('#profSaveBtn'); setBusy(btn,true);
  try {
    const d = readForm(profForm);
    await jfetch('/admin/api/profile', {method:'PUT', body: JSON.stringify(d)});
    toast('Perfil guardado');
  } catch(err){ toast('Error: '+err.message, 'err'); }
  finally { setBusy(btn,false); }
});
async function loadProfile(){
  try {
    const p = await jfetch('/admin/api/profile');
    fillForm(profForm, p || {});
  } catch(_) {}
}

/* ================= Init ================= */
(async function init(){
  const tab = location.hash.replace('#','') || 'orgs';
  showTab(tab);
  await loadOrgs();
  await loadProjects();
  await loadProfile();
})();
</script>
