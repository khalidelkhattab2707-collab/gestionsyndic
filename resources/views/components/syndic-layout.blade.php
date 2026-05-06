<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Dashboard') — SyndicPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: {
                primary: { 50:'#EEF3FB',100:'#D5E2F5',200:'#AAC4EB',300:'#80A6E1',400:'#5588D7',500:'#2B6ACD',600:'#2457A8',700:'#1C4483',800:'#14315E',900:'#0D1F3C' },
                gold: { 400:'#F5B942', 500:'#E8A020', 600:'#C4851A' }
            }}}
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{font-family:'Inter',sans-serif}
        .sidebar-item{display:flex;align-items:center;gap:10px;padding:9px 14px;border-radius:10px;font-size:13px;font-weight:500;color:rgba(255,255,255,0.7);transition:all .15s;cursor:pointer;text-decoration:none}
        .sidebar-item:hover{background:rgba(255,255,255,0.1);color:#fff}
        .sidebar-item.active{background:rgba(255,255,255,0.15);color:#fff;box-shadow:inset 0 0 0 1px rgba(255,255,255,0.1)}
        .sidebar-item svg{width:17px;height:17px;flex-shrink:0}
        .card{background:#fff;border-radius:16px;border:1px solid #F1F5F9;box-shadow:0 1px 3px rgba(0,0,0,.04)}
        .stat-card{background:#fff;border-radius:16px;border:1px solid #F1F5F9;padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:10px;font-size:13px;font-weight:600;transition:all .15s;cursor:pointer;border:none}
        .btn-primary{background:#1C4483;color:#fff} .btn-primary:hover{background:#14315E}
        .btn-secondary{background:#F8FAFC;color:#1C4483;border:1px solid #E2E8F0} .btn-secondary:hover{background:#EEF3FB}
        .btn-success{background:#059669;color:#fff} .btn-success:hover{background:#047857}
        .btn-danger{background:#DC2626;color:#fff} .btn-danger:hover{background:#B91C1C}
        .btn-warning{background:#D97706;color:#fff} .btn-warning:hover{background:#B45309}
        .badge{display:inline-flex;align-items:center;padding:2px 10px;border-radius:99px;font-size:11px;font-weight:600}
        .badge-green{background:#DCFCE7;color:#166534}
        .badge-yellow{background:#FEF9C3;color:#854D0E}
        .badge-red{background:#FEE2E2;color:#991B1B}
        .badge-blue{background:#DBEAFE;color:#1E40AF}
        .badge-gray{background:#F1F5F9;color:#475569}
        .badge-orange{background:#FED7AA;color:#9A3412}
        .badge-purple{background:#EDE9FE;color:#5B21B6}
        .form-input{width:100%;padding:9px 12px;border:1px solid #E2E8F0;border-radius:10px;font-size:13px;color:#1E293B;transition:border-color .15s,box-shadow .15s;outline:none}
        .form-input:focus{border-color:#2B6ACD;box-shadow:0 0 0 3px rgba(43,106,205,.12)}
        .form-label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:5px;text-transform:uppercase;letter-spacing:.04em}
        .table-head th{background:#F8FAFC;padding:10px 14px;font-size:11px;font-weight:700;color:#64748B;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #F1F5F9}
        .table-row td{padding:13px 14px;font-size:13px;color:#334155;border-bottom:1px solid #F8FAFC}
        .table-row:hover td{background:#FAFCFF}
        .table-row:last-child td{border-bottom:none}
        select.form-input{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B'%3E%3Cpath stroke-linecap='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;background-size:16px;padding-right:36px}
        .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
        .alert-success{background:#F0FDF4;border:1px solid #BBF7D0;color:#166534;padding:12px 16px;border-radius:12px;font-size:13px;display:flex;align-items:center;gap:8px}
        .alert-error{background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;padding:12px 16px;border-radius:12px;font-size:13px}
        ::-webkit-scrollbar{width:4px} ::-webkit-scrollbar-track{background:transparent} ::-webkit-scrollbar-thumb{background:#CBD5E1;border-radius:99px}
    </style>
    @stack('styles')
</head>
<body class="h-full" style="background:#F8FAFC">
<div style="display:flex;height:100vh;overflow:hidden">

<aside style="width:240px;flex-shrink:0;background:linear-gradient(175deg,#0D1F3C 0%,#1C4483 100%);display:flex;flex-direction:column;overflow-y:auto">
    <div style="padding:20px 16px 16px;border-bottom:1px solid rgba(255,255,255,.08)">
        <div style="display:flex;align-items:center;gap:10px">
            <div style="width:36px;height:36px;background:linear-gradient(135deg,#F5B942,#E8A020);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <svg style="width:20px;height:20px;color:#0D1F3C" fill="currentColor" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            </div>
            <div>
                <p style="color:#fff;font-weight:700;font-size:14px;line-height:1">SyndicPro</p>
                <p style="color:rgba(255,255,255,.5);font-size:11px;margin-top:2px">Administration</p>
            </div>
        </div>
    </div>

    <nav style="flex:1;padding:12px 10px">
        <p style="color:rgba(255,255,255,.35);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:0 6px;margin-bottom:6px">Principal</p>

        <a href="{{ route('syndic.dashboard') }}" class="sidebar-item {{ request()->routeIs('syndic.dashboard') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Tableau de bord
        </a>

        <p style="color:rgba(255,255,255,.35);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:0 6px;margin:14px 0 6px">Gestion</p>

        <a href="{{ route('syndic.residences.index') }}" class="sidebar-item {{ request()->routeIs('syndic.residences*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M2.25 12l8.954-8.955a1.5 1.5 0 012.092 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
            Résidences
        </a>

        <a href="{{ route('syndic.coproprietaires.index') }}" class="sidebar-item {{ request()->routeIs('syndic.coproprietaires*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
            Copropriétaires
        </a>

        <p style="color:rgba(255,255,255,.35);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:0 6px;margin:14px 0 6px">Finances</p>

        <a href="{{ route('syndic.charges.index') }}" class="sidebar-item {{ request()->routeIs('syndic.charges*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/></svg>
            Charges
        </a>

        <a href="{{ route('syndic.paiements.index') }}" class="sidebar-item {{ request()->routeIs('syndic.paiements*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
            Paiements
        </a>

        <a href="{{ route('syndic.rapports.index') }}" class="sidebar-item {{ request()->routeIs('syndic.rapports*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
            Rapports PDF
        </a>

        <p style="color:rgba(255,255,255,.35);font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:0 6px;margin:14px 0 6px">Communication</p>

        <a href="{{ route('syndic.reclamations.index') }}" class="sidebar-item {{ request()->routeIs('syndic.reclamations*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
            Réclamations
            @if($openReclamations > 0)<span style="margin-left:auto;background:#EF4444;color:#fff;font-size:10px;font-weight:700;border-radius:99px;min-width:18px;height:18px;display:flex;align-items:center;justify-content:center;padding:0 4px">{{ $openReclamations }}</span>@endif
        </a>

        <a href="{{ route('syndic.annonces.index') }}" class="sidebar-item {{ request()->routeIs('syndic.annonces*') ? 'active' : '' }}">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" d="M10.34 15.84c-.196-.138-.396-.27-.6-.395a7.507 7.507 0 01-.25-.159 3.75 3.75 0 01-1.5-3.046v-.5a3.75 3.75 0 013.75-3.75h.375a3.75 3.75 0 013.75 3.75v.5a3.75 3.75 0 01-1.5 3.046 7.5 7.5 0 01-.25.159c-.204.124-.404.257-.6.395m-5.25 0A7.5 7.5 0 0012 16.5a7.5 7.5 0 002.16-.66M10.34 15.84V18m3.32-2.16V18m-6.66 0h10"/></svg>
            Annonces
        </a>
    </nav>

    <div style="padding:12px 10px;border-top:1px solid rgba(255,255,255,.08)">
        <div style="display:flex;align-items:center;gap:10px;padding:8px 10px">
            <div style="width:32px;height:32px;border-radius:99px;background:linear-gradient(135deg,#F5B942,#E8A020);display:flex;align-items:center;justify-content:center;color:#0D1F3C;font-weight:700;font-size:13px;flex-shrink:0">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </div>
            <div style="flex:1;min-width:0">
                <p style="color:#fff;font-size:12px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ auth()->user()->name }}</p>
                <p style="color:rgba(255,255,255,.4);font-size:11px">Syndic</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" title="Déconnexion" style="background:none;border:none;cursor:pointer;color:rgba(255,255,255,.4);padding:4px">
                    <svg style="width:16px;height:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<div style="flex:1;display:flex;flex-direction:column;overflow:hidden">
    <header style="height:56px;background:#fff;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;padding:0 24px;flex-shrink:0">
        <div>
            <h1 style="font-size:15px;font-weight:700;color:#0F172A">@yield('page-title','Tableau de bord')</h1>
            @hasSection('breadcrumb')<p style="font-size:11px;color:#94A3B8;margin-top:1px">@yield('breadcrumb')</p>@endif
        </div>
        <div style="display:flex;align-items:center;gap:10px">@yield('header-actions')</div>
    </header>

    @if(session('success'))
    <div style="margin:16px 24px 0;padding:12px 16px;background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;font-size:13px;color:#166534;display:flex;align-items:center;gap:8px" x-data x-init="setTimeout(()=>$el.remove(),4000)">
        <svg style="width:16px;height:16px;color:#16A34A;flex-shrink:0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="margin:16px 24px 0;padding:12px 16px;background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;font-size:13px;color:#991B1B">{{ session('error') }}</div>
    @endif
    @if($errors->any())
    <div style="margin:16px 24px 0;padding:12px 16px;background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;font-size:13px;color:#991B1B">
        <ul style="margin:0;padding-left:16px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
    @endif

    <main style="flex:1;overflow-y:auto;padding:20px 24px">
        @yield('content')
    </main>
</div>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@stack('scripts')
</body>
</html>