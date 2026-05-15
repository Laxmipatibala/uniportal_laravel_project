<x-app-layout>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

:root {
    --bg: #07080f;
    --surface: #0f1120;
    --card: #13162a;
    --border: rgba(255,255,255,.07);
    --text: #eef0ff;
    --muted: rgba(238,240,255,.4);
    --accent: #6c63ff;
    --accent2: #00e5c0;
    --green: #00e5c0;
    --yellow: #ffc43d;
    --red: #ff5e7d;
    --blue: #4ea8ff;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.adm { min-height: 100vh; background: var(--bg); font-family: 'DM Sans', sans-serif; color: var(--text); padding: 36px 28px; position: relative; overflow: hidden; }
.orb { position: fixed; border-radius: 50%; pointer-events: none; filter: blur(120px); opacity: .07; z-index: 0; }
.orb-1 { width: 600px; height: 600px; background: #6c63ff; top: -200px; left: -150px; }
.orb-2 { width: 500px; height: 500px; background: #00e5c0; bottom: -150px; right: -100px; }
.wrap { position: relative; z-index: 1; max-width: 1200px; margin: 0 auto; }

/* Header */
.adm-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 32px; flex-wrap: wrap; gap: 16px; }
.adm-header h1 { font-family: 'Syne', sans-serif; font-size: 30px; font-weight: 800; letter-spacing: -.02em; background: linear-gradient(135deg, var(--text) 40%, var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.adm-header p { color: var(--muted); font-size: 13.5px; margin-top: 4px; }

.btn { display: inline-flex; align-items: center; gap: 7px; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; font-family: 'DM Sans', sans-serif; text-decoration: none; transition: all .2s; border: none; cursor: pointer; }
.btn-ghost { background: rgba(255,255,255,.05); border: 1px solid var(--border); color: var(--muted); }
.btn-ghost:hover { background: rgba(108,99,255,.12); border-color: rgba(108,99,255,.4); color: #a99eff; }

/* Flash */
.flash { display: flex; align-items: center; gap: 10px; background: rgba(0,229,192,.08); border: 1px solid rgba(0,229,192,.25); color: var(--green); padding: 13px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; }

/* Search / filter bar */
.toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.search-wrap { position: relative; flex: 1; min-width: 200px; }
.search-wrap svg { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
.search-inp { width: 100%; background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 10px 14px 10px 40px; font-size: 13.5px; color: var(--text); font-family: 'DM Sans', sans-serif; outline: none; transition: border .2s, box-shadow .2s; }
.search-inp::placeholder { color: var(--muted); }
.search-inp:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,.12); }

.filter-sel { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 10px 14px; font-size: 13.5px; color: var(--text); font-family: 'DM Sans', sans-serif; outline: none; cursor: pointer; transition: border .2s; }
.filter-sel:focus { border-color: var(--accent); }
.filter-sel option { background: #13162a; }

/* Table card */
.table-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; overflow: hidden; }
.table-card-header { display: flex; align-items: center; justify-content: space-between; padding: 20px 26px; border-bottom: 1px solid var(--border); }
.table-card-header h3 { font-family: 'Syne', sans-serif; font-size: 15px; font-weight: 700; }
.count-badge { background: rgba(108,99,255,.15); color: #a99eff; font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 999px; }

table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
thead tr { background: rgba(255,255,255,.03); }
th { padding: 11px 20px; text-align: left; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .08em; white-space: nowrap; }
td { padding: 15px 20px; color: var(--text); border-top: 1px solid var(--border); vertical-align: middle; }
tbody tr { transition: background .15s; }
tbody tr:hover { background: rgba(108,99,255,.05); }

.event-title { font-weight: 600; color: var(--text); max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.event-venue { font-size: 12px; color: var(--muted); margin-top: 2px; }

.avatar { width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--accent2)); display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: #fff; margin-right: 9px; flex-shrink: 0; }
.org-cell { display: flex; align-items: center; }

.cat-tag { display: inline-block; padding: 4px 11px; border-radius: 7px; font-size: 11px; font-weight: 600; background: rgba(255,255,255,.06); color: var(--muted); }
.cat-tag.Academic   { background: rgba(108,99,255,.15); color: #a99eff; }
.cat-tag.Cultural   { background: rgba(255,196,61,.12); color: var(--yellow); }
.cat-tag.Sports     { background: rgba(0,229,192,.12);  color: var(--green); }
.cat-tag.Technical  { background: rgba(78,168,255,.12); color: var(--blue); }
.cat-tag.Workshop   { background: rgba(255,94,125,.12); color: var(--red); }
.cat-tag.Seminar    { background: rgba(200,180,255,.1); color: #c8b4ff; }
.cat-tag.Other      { background: rgba(255,255,255,.07); color: var(--muted); }

.status-pill { display: inline-flex; align-items: center; gap: 5px; padding: 4px 11px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.status-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; }
.status-pill.published { background: rgba(0,229,192,.12); color: var(--green); }
.status-pill.published::before { background: var(--green); }
.status-pill.draft { background: rgba(255,255,255,.07); color: var(--muted); }
.status-pill.draft::before { background: var(--muted); }

.date-cell { color: var(--muted); font-size: 13px; white-space: nowrap; }

/* Action buttons */
.actions { display: flex; align-items: center; gap: 8px; }
.act-btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 13px; border-radius: 8px; font-size: 12px; font-weight: 600; font-family: 'DM Sans', sans-serif; text-decoration: none; transition: all .2s; cursor: pointer; border: none; }
.act-view { background: rgba(108,99,255,.12); color: #a99eff; border: 1px solid rgba(108,99,255,.25); }
.act-view:hover { background: rgba(108,99,255,.25); }
.act-del { background: rgba(255,94,125,.1); color: var(--red); border: 1px solid rgba(255,94,125,.2); }
.act-del:hover { background: rgba(255,94,125,.22); }

.empty { padding: 60px; text-align: center; color: var(--muted); font-size: 14px; }
.empty-icon { font-size: 40px; margin-bottom: 12px; }

/* Modal */
.modal-bg { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.65); backdrop-filter: blur(4px); z-index: 100; align-items: center; justify-content: center; }
.modal-bg.open { display: flex; }
.modal { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; max-width: 400px; width: 90%; box-shadow: 0 24px 60px rgba(0,0,0,.5); animation: popIn .2s ease; }
@keyframes popIn { from { transform: scale(.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
.modal h4 { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; margin-bottom: 10px; }
.modal p { color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 24px; }
.modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
.modal-cancel { background: rgba(255,255,255,.06); border: 1px solid var(--border); color: var(--muted); padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: background .2s; }
.modal-cancel:hover { background: rgba(255,255,255,.1); }
.modal-confirm { background: var(--red); border: none; color: #fff; padding: 10px 20px; border-radius: 10px; font-size: 13px; font-weight: 600; font-family: 'DM Sans', sans-serif; cursor: pointer; transition: opacity .2s; }
.modal-confirm:hover { opacity: .85; }

@media(max-width:768px) {
    .adm { padding: 20px 14px; }
    th:nth-child(3), td:nth-child(3),
    th:nth-child(4), td:nth-child(4) { display: none; }
}
</style>

{{-- Delete confirmation modal --}}
<div class="modal-bg" id="deleteModal">
    <div class="modal">
        <h4>🗑️ Remove Event?</h4>
        <p>This will permanently remove the event from the platform. This action cannot be undone.</p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeModal()">Cancel</button>
            <button class="modal-confirm" id="modalConfirmBtn">Yes, Remove</button>
        </div>
    </div>
</div>

<div class="adm">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="wrap">

        {{-- Flash --}}
        @if(session('success'))
        <div class="flash">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M8 12l3 3 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- Header --}}
        <div class="adm-header">
            <div>
                <h1>Manage Events</h1>
                <p>All events across the platform — review and moderate.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">← Back to Dashboard</a>
        </div>

        {{-- Toolbar --}}
        <div class="toolbar">
            <div class="search-wrap">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                <input class="search-inp" type="text" id="searchInp" placeholder="Search by title, organizer, venue…" oninput="filterTable()" />
            </div>
            <select class="filter-sel" id="catFilter" onchange="filterTable()">
                <option value="">All Categories</option>
                @foreach(['Academic','Cultural','Sports','Technical','Workshop','Seminar','Other'] as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
            <select class="filter-sel" id="statusFilter" onchange="filterTable()">
                <option value="">All Statuses</option>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
            </select>
        </div>

        {{-- Table --}}
        <div class="table-card">
            <div class="table-card-header">
                <h3>All Events</h3>
                <span class="count-badge" id="countBadge">{{ $events->count() }} events</span>
            </div>

            @if($events->isEmpty())
                <div class="empty">
                    <div class="empty-icon">🎯</div>
                    No events found on the platform.
                </div>
            @else
                <table id="eventsTable">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Organizer</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr data-title="{{ strtolower($event->title) }}"
                            data-organizer="{{ strtolower($event->organizer->name ?? '') }}"
                            data-venue="{{ strtolower($event->venue ?? '') }}"
                            data-category="{{ $event->category }}"
                            data-status="{{ $event->status }}">
                            <td>
                                <div class="event-title">{{ $event->title }}</div>
                                @if($event->venue)
                                    <div class="event-venue">📍 {{ $event->venue }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="org-cell">
                                    <div class="avatar">{{ strtoupper(substr($event->organizer->name ?? 'U', 0, 1)) }}</div>
                                    {{ $event->organizer->name ?? 'Unknown' }}
                                </div>
                            </td>
                            <td class="date-cell">
                                {{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('M d, Y') : 'N/A' }}
                            </td>
                            <td>
                                <span class="cat-tag {{ $event->category }}">{{ $event->category ?: 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="status-pill {{ $event->status ?? 'draft' }}">
                                    {{ ucfirst($event->status ?? 'draft') }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('events.show', $event) }}" class="act-btn act-view">👁 View</a>
                                    <button type="button" class="act-btn act-del"
                                        onclick="openModal('{{ route('admin.events.destroy', $event) }}')">
                                        🗑 Remove
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Hidden delete form --}}
                <form id="deleteForm" method="POST" style="display:none">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>

    </div>
</div>

<script>
// Modal
function openModal(action) {
    document.getElementById('deleteForm').action = action;
    document.getElementById('deleteModal').classList.add('open');
}
function closeModal() {
    document.getElementById('deleteModal').classList.remove('open');
}
document.getElementById('modalConfirmBtn').addEventListener('click', function () {
    document.getElementById('deleteForm').submit();
});
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Search & filter
function filterTable() {
    const q      = document.getElementById('searchInp').value.toLowerCase();
    const cat    = document.getElementById('catFilter').value;
    const status = document.getElementById('statusFilter').value;
    const rows   = document.querySelectorAll('#eventsTable tbody tr');
    let visible  = 0;

    rows.forEach(row => {
        const title    = row.dataset.title    || '';
        const org      = row.dataset.organizer || '';
        const venue    = row.dataset.venue    || '';
        const rowCat   = row.dataset.category || '';
        const rowStat  = row.dataset.status   || '';

        const matchQ   = !q      || title.includes(q) || org.includes(q) || venue.includes(q);
        const matchCat = !cat    || rowCat === cat;
        const matchSt  = !status || rowStat === status;

        const show = matchQ && matchCat && matchSt;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    document.getElementById('countBadge').textContent = visible + ' event' + (visible !== 1 ? 's' : '');
}
</script>
</x-app-layout>