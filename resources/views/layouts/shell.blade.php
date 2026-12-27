<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Dashboard') | OrgTrack</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="org-body">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><img class="brand-mark" src="{{ asset('images/orgtrack-logo.png') }}" alt="OrgTrack logo"><span>OrgTrack<small>School organization system</small></span></a>
        <div class="nav-caption">WORKSPACE</div>
        <nav>
            @foreach ([['dashboard','Dashboard','dashboard'],['members.index','Members','members'],['events.index','Events','events'],['attendance.index','Attendance','attendance']] as [$route,$label,$key])
                <a class="nav-link {{ request()->routeIs($key.'*') ? 'active' : '' }}" href="{{ route($route) }}">
                    @include('partials.icon',['name'=>$key])<span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-note"><span>Manage student participation in one place.</span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link logout" type="submit">@include('partials.icon',['name'=>'logout']) Log out</button></form>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left"><button class="menu-button" id="nav-toggle" type="button" aria-label="Toggle menu">☰</button><span class="breadcrumb">OrgTrack / @yield('title','Dashboard')</span></div>
            <div class="account"><div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><span>{{ ucfirst(auth()->user()->role) }} account</span></div></div>
        </header>
        <div class="page-wrap">
            @if(session('success')) <div class="flash success" role="status">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="flash error" role="alert">{{ session('error') }}</div> @endif
            @yield('content')
            <footer>OrgTrack · School Organization Event Management</footer>
        </div>
    </main>
</div>
<dialog id="delete-dialog" class="delete-dialog">
    <h2>Delete this record?</h2><p>This action cannot be undone.</p>
    <div class="form-actions"><button class="btn secondary" type="button" id="cancel-delete">Cancel</button><button class="btn danger" type="button" id="confirm-delete">Delete record</button></div>
</dialog>
</body>
</html>
