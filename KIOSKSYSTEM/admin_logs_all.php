<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
auth_require();
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>All Admin Logs - Registrar • DLSP</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    :root{
      --green:#0A3C2E;
      --mint:#0D8A58;
      --paper:#EEE7CA;
      --panel:#80928B;
      --ink:#2b3a35;
      --shadow:0 12px 28px rgba(0,0,0,.28);
    }
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;color:var(--green);background:#0d3d31}
    .hero-bg{position:fixed;inset:0;background:url('assets/images/university-entrance.png') center/cover no-repeat fixed;opacity:.2;pointer-events:none}
    .page{position:relative;min-height:100vh}
    .container{max-width:1200px;margin:0 auto;padding:20px}

    .topbar{background:#08281f;border-bottom:4px solid #0b2f24;}
    .topbar .wrap{display:flex;align-items:center;gap:12px;padding:10px 20px}
    .brand{display:flex;align-items:center;gap:12px;color:#fff}
    .brand img{height:54px;width:54px;border-radius:50%;object-fit:cover}
    .brand h1{font-size:22px;line-height:1.2;margin:0;font-weight:800}
    .brand .muted{font-size:13px;opacity:.9}

    .card{background:var(--paper);border:2px solid var(--green);border-radius:32px;box-shadow:var(--shadow);padding:26px 30px;margin-top:26px}

    .header-row{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:18px}
    .page-title{font-size:30px;font-weight:900;color:var(--ink);margin:0 0 6px 0}
    .summary{font-size:13px;line-height:1.5;color:#23433a;margin-top:4px}
    .summary .label{font-weight:700;display:inline-block;width:110px}

    .layout{display:grid;grid-template-columns:1.5fr .7fr;gap:26px;margin-top:4px;align-items:flex-start}

    @media (max-width:980px){.layout{grid-template-columns:1fr;}}

    .filters-panel{background:var(--panel);color:#edf3ef;border-radius:22px;padding:18px 20px;box-shadow:0 10px 18px rgba(0,0,0,.28) inset;}
    .filters-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
    .filters-title{font-weight:800;letter-spacing:.02em}
    .filters-row{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px;align-items:center}

    .pill-btn{border-radius:999px;border:1px solid #d5d0b0;background:#e7dfc1;color:#254135;font-size:12px;font-weight:700;padding:6px 11px;cursor:pointer;box-shadow:0 3px 6px rgba(0,0,0,.16);}
    .pill-btn.active{background:#bfd9c8;}
    .search-box{display:flex;align-items:center;gap:6px;margin-left:auto}
    .search-box input{border-radius:999px;border:1px solid #567266;padding:6px 10px;font-size:12px;min-width:120px;}

    .logs-table{width:100%;border-collapse:separate;border-spacing:0 6px;font-size:13px}
    .logs-table th{font-weight:800;text-align:left;opacity:.95}
    .logs-table th,.logs-table td{padding:6px 9px}
    .log-row{background:rgba(35,67,58,.9);color:#fff;border-radius:10px}

    .stats-title{font-size:22px;font-weight:900;color:var(--ink);margin-bottom:4px}
    .stats-group{font-size:13px;color:#23433a;margin:4px 0}
    .stats-group .label{font-weight:700;margin-right:4px}
    .tag-pill{display:inline-block;background:#d7e5d8;border-radius:999px;padding:4px 9px;font-size:12px;font-weight:700;border:1px solid #0c3e30;margin-left:4px}

    .controls-title{font-size:16px;font-weight:900;color:var(--ink);margin:14px 0 4px 0}
    .controls-line{height:1px;background:#23433a55;margin:4px 0 10px 0}

    .btn{background:var(--mint);color:#fff;border:none;border-radius:999px;padding:9px 18px;text-decoration:none;cursor:pointer;font-weight:700;display:inline-block;box-shadow:var(--shadow);font-size:13px}
    .btn.alt{background:var(--green)}
    .btn.ghost{background:#cfe3d7;color:var(--green);border:2px solid var(--green);box-shadow:0 6px 12px rgba(0,0,0,.2)}
    .btn.back{padding:8px 20px;border:2px solid #0b2f24;background:var(--green);border-radius:999px}

    .controls-grid{display:flex;flex-wrap:wrap;gap:10px}
  </style>
</head>
<body>
  <div class="hero-bg"></div>
  <div class="page">
    <div class="topbar">
      <div class="wrap container">
        <div class="brand">
          <img src="assets/images/441281302_977585947490493_7271137553168216114_n.jpg" alt="DLSP Logo" />
          <div>
            <h1>Admin Logs</h1>
            <div class="muted">Registrar • DLSP</div>
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="card">
        <div class="header-row">
          <div>
            <div class="page-title">All Admin Action</div>
            <div class="summary">
              <div><span class="label">Summary:</span> Today, <span id="summary-date-text">&mdash;</span></div>
              <div><span class="label">Total Actions:</span> <span id="total-logs">0</span></div>
              <div><span class="label">Active Admins:</span> <span id="active-admins-text">&mdash;</span></div>
              <div><span class="label">System Status:</span> <span id="system-status-text">Normal</span></div>
            </div>
          </div>
        </div>

        <div class="layout">
          <!-- Left: Filters + table in green panel -->
          <section>
            <div class="filters-panel">
              <div class="filters-header">
                <div class="filters-title">Filters:</div>
                <div class="search-box">
                  <input type="search" id="search-input" placeholder="Search" />
                </div>
              </div>
              <div class="filters-row">
                <select id="date-select" class="pill-btn" style="background:#e7dfc1;color:#254135;min-width:150px;">
                  <option value="today">Today</option>
                  <option value="yesterday">Yesterday</option>
                  <option value="last-3-days">Last 3 days</option>
                  <option value="last-7-days">Last 7 days</option>
                  <option value="last-30-days">Last 30 days</option>
                </select>
                <select id="admin-filter" class="pill-btn" style="background:#e7dfc1;color:#254135;">
                  <option value="">Admin: All</option>
                </select>
                <select id="action-filter" class="pill-btn" style="background:#e7dfc1;color:#254135;">
                  <option value="">Action: All</option>
                </select>
              </div>

              <div class="logs-table">
                <table>
                  <thead>
                    <tr>
                      <th>Time</th>
                      <th>Admin</th>
                      <th>Action</th>
                      <th>Queue</th>
                      <th>Details</th>
                    </tr>
                  </thead>
                  <tbody id="logs-table-body"></tbody>
                </table>
              </div>
            </div>
          </section>

          <!-- Right: Statistic Panel + Controls -->
          <aside>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
              <div class="stats-title">Statistic Panel</div>
              <button class="btn back" type="button" onclick="history.back()">Back</button>
            </div>
            <div class="controls-line"></div>
            <div class="stats-group">
              <span class="label">Most Active Admin:</span>
              <span class="tag-pill" id="stat-most-active">—</span>
            </div>
            <div class="stats-group">
              <span class="label">Most Common Action:</span>
              <span class="tag-pill" id="stat-most-common">—</span>
            </div>
            <div class="stats-group">
              <span class="label">System Alert:</span>
              <span class="tag-pill" id="stat-alert">No alerts</span>
            </div>

            <div class="controls-title">Controls</div>
            <div class="controls-line"></div>
            <div class="controls-grid">
              <button class="btn ghost" type="button">Export Full Log</button>
              <button class="btn ghost" type="button">Generate Report</button>
              <button class="btn ghost" type="button">Clear Old Logs</button>
              <button class="btn ghost" type="button">Settings</button>
            </div>
          </aside>
        </div>
      </div>
    </div>

  </div>
  <script>
    const searchInput = document.getElementById('search-input');
    const dateSelect = document.getElementById('date-select');
    const adminFilter = document.getElementById('admin-filter');
    const actionFilter = document.getElementById('action-filter');
    const logsTableBody = document.getElementById('logs-table-body');

    let logs = [];
    let currentFilters = {
      date: '', // YYYY-MM-DD
      adminId: '',
      action: '',
      search: ''
    };

    function fmtYmd(d){
      const y = d.getFullYear();
      const m = String(d.getMonth()+1).padStart(2,'0');
      const day = String(d.getDate()).padStart(2,'0');
      return `${y}-${m}-${day}`;
    }

    function initDateOptions(){
      const today = new Date();
      const options = [];
      options.push({ label: 'Today', date: new Date(today) });
      const yest = new Date(today); yest.setDate(yest.getDate()-1); options.push({ label: 'Yesterday', date: yest });
      for (let i=2;i<=7;i++){
        const d = new Date(today); d.setDate(d.getDate()-i);
        options.push({ label: fmtYmd(d), date: d });
      }
      dateSelect.innerHTML = '';
      options.forEach((o,idx)=>{
        const opt = document.createElement('option');
        opt.value = fmtYmd(o.date);
        opt.textContent = idx===0 ? 'Date/Today' : o.label;
        dateSelect.appendChild(opt);
      });
      currentFilters.date = fmtYmd(today);
    }

    async function loadSummary(){
      const date = currentFilters.date;
      const res = await fetch(`includes/admin_api.php?action=summary&date=${encodeURIComponent(date)}`);
      const data = await res.json();
      if (!data.ok) return;

      const dateLabelEl = document.getElementById('summary-date-text');
      if (dateLabelEl){ dateLabelEl.textContent = date; }
      document.getElementById('total-logs').textContent = data.totalActionsToday ?? 0;
      document.getElementById('active-admins-text').textContent = data.activeAdminsToday ?? 0;
      document.getElementById('system-status-text').textContent = (data.blockedAlerts && data.blockedAlerts.length) ? 'Attention' : 'Normal';

      const ma = data.mostActiveAdmin;
      const maEl = document.getElementById('stat-most-active');
      if (maEl){ maEl.textContent = ma ? `${ma.username} | ${ma.c} actions` : '—'; }

      const mc = data.mostCommonAction;
      const mcEl = document.getElementById('stat-most-common');
      if (mcEl){ mcEl.textContent = mc ? `${mc.action} | ${mc.c} times` : '—'; }

      const alerts = data.blockedAlerts || [];
      const alEl = document.getElementById('stat-alert');
      if (alEl){ alEl.textContent = alerts.length ? `${alerts.length} | ${alerts[0].username} - blocked` : 'No alerts'; }

      adminFilter.innerHTML = '<option value="">Admin: All</option>';
      (data.admins || []).forEach(a=>{
        const opt = document.createElement('option');
        opt.value = a.id;
        opt.textContent = a.username || a.name || a.window || a.id;
        adminFilter.appendChild(opt);
      });
    }

    async function loadLogs(){
      const params = new URLSearchParams();
      params.set('date', currentFilters.date);
      if (currentFilters.adminId) params.set('admin_id', currentFilters.adminId);
      if (currentFilters.action) params.set('action_filter', currentFilters.action);
      if (currentFilters.search) params.set('q', currentFilters.search);

      logsTableBody.innerHTML = '<tr class="log-row"><td colspan="5">Loading...</td></tr>';

      const res = await fetch(`includes/admin_api.php?action=activity_all&${params.toString()}`);
      const data = await res.json();
      if (!data.ok){
        logsTableBody.innerHTML = '<tr class="log-row"><td colspan="5">Failed to load logs.</td></tr>';
        return;
      }
      logs = data.items || [];
      updateActionFilter();
      renderLogs();
    }

    function renderLogs(){
      logsTableBody.innerHTML = '';
      if (!logs.length){
        logsTableBody.innerHTML = '<tr class="log-row"><td colspan="5">No logs found for this filter.</td></tr>';
        return;
      }
      logs.forEach(row => {
        const tr = document.createElement('tr');
        tr.classList.add('log-row');
        const created = row.created_at || '';
        const when = created ? new Date(created.replace(' ','T')).toLocaleString([], {year:'numeric',month:'short',day:'2-digit',hour:'2-digit',minute:'2-digit'}) : '';
        const meta = parseMeta(row.meta);
        const queue = extractQueue(meta);
        const details = buildDetails(meta, row.action || '');
        tr.innerHTML = `
          <td>${when}</td>
          <td>${row.admin_name || ''}</td>
          <td>${row.action || ''}</td>
          <td>${queue}</td>
          <td>${details}</td>
        `;
        logsTableBody.appendChild(tr);
      });
    }

    function parseMeta(meta){
      if (!meta) return {};
      if (typeof meta === 'object') return meta;
      try { return JSON.parse(meta); } catch(e){ return { _raw: String(meta) }; }
    }

    function extractQueue(m){
      if (!m) return '';
      if (m.queue || m.queue_number) return m.queue || m.queue_number;
      const raw = String(m._raw || '');
      const match = raw.match(/REG[- ]?(\d+)/i);
      return match ? `REG-${match[1]}` : '';
    }

    function buildDetails(m, action){
      const out = [];
      const push = (k,v)=>{ if (v!==undefined && v!==null && String(v)!=='') out.push(`${k}: ${v}`); };
      push('Student ID', m.student_id);
      push('Name', m.name);
      push('Department', m.department);
      push('Purpose', m.purpose);
      push('Window', m.window_number);
      if (action === 'block' && (m.reason || m._raw)) push('Reason', m.reason || m._raw);
      if (!out.length && m._raw) out.push(m._raw);
      return out.join(' • ');
    }

    function updateActionFilter(){
      const uniq = Array.from(new Set(logs.map(l => l.action || '').filter(Boolean)));
      const current = actionFilter.value;
      actionFilter.innerHTML = '<option value="">All Actions</option>';

      uniq.forEach(a => {
        const opt = document.createElement('option');
        opt.value = a;
        opt.textContent = a;
        actionFilter.appendChild(opt);
      });
      if (uniq.includes(current)) actionFilter.value = current;
    }

    function reload(){
      loadSummary();
      loadLogs();

    }

    searchInput.addEventListener('input', () => {
      currentFilters.search = searchInput.value.trim();
      loadLogs();
    });

    adminFilter.addEventListener('change', () => {
      currentFilters.adminId = adminFilter.value;
      loadLogs();
    });
    actionFilter.addEventListener('change', () => {
      currentFilters.action = actionFilter.value;
      loadLogs();
    });

    if (dateSelect){
      initDateOptions();
      dateSelect.addEventListener('change', () => {
        currentFilters.date = dateSelect.value;
        reload();
      });
    }

    // Initial load
    reload();
  </script>
</body>
</html>