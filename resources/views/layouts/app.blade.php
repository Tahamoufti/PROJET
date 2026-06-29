<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Gestion Territoriale – Maroc</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<style>
:root{
    --bg:#0b0f1a; --surface:#11162a; --surface-2:#161c34;
    --border:#252c4a; --ink:#eef1fb; --muted:#8c93b8;
    --brand:#7c6cff; --brand-2:#34d9c4; --gold:#f0b94d;
    --good:#34d399; --bad:#fb7185; --warn:#f59e0b; --radius:18px;
}
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter','Segoe UI',sans-serif;}
body{background:var(--bg);color:var(--ink);height:100vh;overflow:hidden;display:flex;}
::-webkit-scrollbar{width:6px;height:6px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:#33395c;border-radius:10px;}

/* SIDEBAR */
.sidebar{
    width:78px;background:var(--surface);height:100vh;display:flex;
    flex-direction:column;align-items:center;padding:26px 0;
    border-right:1px solid var(--border);flex-shrink:0;z-index:100;
}
.sidebar-brand{
    width:42px;height:42px;border-radius:13px;display:flex;align-items:center;
    justify-content:center;background:linear-gradient(135deg,var(--brand),var(--brand-2));
    color:white;font-size:19px;margin-bottom:38px;
}
.nav-menu{display:flex;flex-direction:column;gap:12px;width:100%;align-items:center;}
.nav-wrap{position:relative;display:flex;justify-content:center;width:100%;}
.nav-btn{
    width:50px;height:50px;color:var(--muted);display:flex;justify-content:center;
    align-items:center;border-radius:14px;cursor:pointer;transition:all .2s;
    border:none;background:transparent;font-size:19px;text-decoration:none;
}
.nav-btn:hover{background:var(--surface-2);color:var(--ink);}
.nav-btn.active{background:linear-gradient(135deg,var(--brand),#6354e0);color:white;box-shadow:0 8px 18px -6px rgba(124,108,255,.55);}
.nav-wrap .tip{
    visibility:hidden;width:160px;background:#1d2342;color:var(--ink);text-align:center;
    border-radius:10px;padding:9px;position:absolute;z-index:9999;left:115%;top:50%;
    transform:translateY(-50%);opacity:0;transition:opacity .15s;font-size:12px;font-weight:600;
    pointer-events:none;box-shadow:0 12px 24px -8px rgba(0,0,0,.5);border:1px solid var(--border);
}
.nav-wrap:hover .tip{visibility:visible;opacity:1;}
.sidebar-footer{margin-top:auto;display:flex;flex-direction:column;align-items:center;gap:14px;}
.user-avatar{
    width:42px;height:42px;border-radius:50%;
    background:linear-gradient(135deg,var(--gold),#e09a1f);color:#1a1300;
    display:flex;justify-content:center;align-items:center;font-weight:800;
    font-size:16px;cursor:pointer;text-decoration:none;
}

/* CONTENT */
.content{flex:1;height:100vh;overflow-y:auto;padding:26px;background:var(--bg);}
.page-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px;flex-wrap:wrap;gap:14px;}
.page-header h1{font-size:23px;font-weight:800;letter-spacing:-.4px;}
.page-header p{font-size:13px;color:var(--muted);margin-top:4px;}

/* FORMS */
.form-group{margin-bottom:18px;}
.form-group label{display:block;margin-bottom:7px;font-weight:600;font-size:12.5px;color:var(--muted);text-transform:uppercase;letter-spacing:.4px;}
.form-control{width:100%;padding:12px 15px;border:1.5px solid var(--border);border-radius:12px;font-size:13.5px;outline:none;transition:all .2s;color:var(--ink);background:var(--surface-2);}
.form-control:focus{border-color:var(--brand);box-shadow:0 0 0 3px rgba(124,108,255,.18);}
.form-control::placeholder{color:#5b6390;}
select.form-control{cursor:pointer;}
textarea.form-control{resize:none;height:90px;}
.btn-primary{padding:13px 20px;background:linear-gradient(135deg,var(--brand),#6354e0);color:white;border:none;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;transition:all .2s;box-shadow:0 10px 20px -8px rgba(124,108,255,.5);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 14px 26px -8px rgba(124,108,255,.65);}
.btn-success{background:linear-gradient(135deg,var(--good),#0ea571)!important;box-shadow:0 10px 20px -8px rgba(52,211,153,.4)!important;}
.btn-danger{background:linear-gradient(135deg,var(--bad),#d42a42)!important;box-shadow:0 10px 20px -8px rgba(251,113,133,.4)!important;padding:6px 12px;font-size:12px;}
.w-full{width:100%;}

/* ALERTS */
.alert{padding:11px 16px;border-radius:10px;margin-bottom:18px;font-size:13px;font-weight:500;border-left:3px solid;}
.alert-success{background:rgba(52,211,153,.1);color:var(--good);border-color:var(--good);}
.alert-error{background:rgba(251,113,133,.1);color:var(--bad);border-color:var(--bad);}

/* PANEL */
.panel{background:var(--surface);border-radius:var(--radius);border:1px solid var(--border);padding:22px;}

/* BADGES */
.badge{background:var(--surface-2);color:var(--muted);padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;border:1px solid var(--border);display:inline-block;}
.badge-good{background:rgba(52,211,153,.15);color:var(--good);border:none;}
.badge-warn{background:rgba(245,158,11,.15);color:var(--gold);border:none;}
.badge-bad{background:rgba(251,113,133,.15);color:var(--bad);border:none;}
</style>
@stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand"><i class="fa-solid fa-star-of-life"></i></div>
    <nav class="nav-menu">
        <div class="nav-wrap">
            <a href="{{ route('explorer.index') }}" class="nav-btn {{ request()->routeIs('explorer.*','communes.*') ? 'active' : '' }}">
                <i class="fa-solid fa-city"></i>
            </a>
            <span class="tip">Explorateur Communes</span>
        </div>
        <div class="nav-wrap">
            <a href="{{ route('analytics.index') }}" class="nav-btn {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
            </a>
            <span class="tip">Statistiques & KPIs</span>
        </div>
        <div class="nav-wrap">
            <a href="{{ route('database.index') }}" class="nav-btn {{ request()->routeIs('database.*') ? 'active' : '' }}">
                <i class="fa-solid fa-database"></i>
            </a>
            <span class="tip">Base Territoriale</span>
        </div>
        <div class="nav-wrap">
            <a href="{{ route('projets.index') }}" class="nav-btn {{ request()->routeIs('projets.*') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i>
            </a>
            <span class="tip">Planification Projets</span>
        </div>
        @if(auth()->user()->isAdmin())
        <div class="nav-wrap">
            <a href="{{ route('comptes.index') }}" class="nav-btn {{ request()->routeIs('comptes.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear"></i>
            </a>
            <span class="tip">Gestion des Comptes</span>
        </div>
        @endif
        <div class="nav-wrap">
            <a href="{{ route('settings.index') }}" class="nav-btn {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i>
            </a>
            <span class="tip">Paramètres</span>
        </div>
    </nav>
    <div class="sidebar-footer">
        <a href="#" class="user-avatar" title="{{ auth()->user()->fullname }}">
            {{ strtoupper(substr(auth()->user()->fullname, 0, 1)) }}
        </a>
        <div class="nav-wrap">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-btn" title="Se déconnecter">
                    <i class="fa-solid fa-power-off" style="color:var(--muted);"></i>
                </button>
            </form>
            <span class="tip">Se déconnecter</span>
        </div>
    </div>
</aside>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $err) <div>⚠ {{ $err }}</div> @endforeach
        </div>
    @endif

    @yield('content')
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@stack('scripts')
</body>
</html>
