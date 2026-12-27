@extends('layouts.shell')
@section('title','Dashboard')
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ now()->format('l, F j, Y') }}</div><h1>Dashboard</h1><p>Overview of your organization’s events and participation.</p></div><a class="btn primary" href="{{ route('attendance.create') }}">+ Record attendance</a></div>
<div class="stat-grid">
    @foreach ([['members','Total members','members'],['events','Total events','events'],['attendance','Attendance records','attendance'],['upcoming','Upcoming events','clock']] as [$key,$label,$icon])
    <div class="stat-card"><div class="stat-top"><span>{{ $label }}</span><div class="stat-icon {{ $key }}">@include('partials.icon',['name'=>$icon])</div></div><strong>{{ $stats[$key] }}</strong><span class="stat-caption">{{ $key==='upcoming'?'Scheduled activities':'Recorded in the system' }}</span></div>
    @endforeach
</div>
<div class="dashboard-grid">
    <section class="panel chart-panel"><div class="panel-heading"><div><h2>Attendance breakdown</h2><p>All recorded attendance by status</p></div><span class="small-pill">{{ array_sum($counts) }} records</span></div>
    <div class="chart-area"><canvas id="attendance-chart" data-labels='@json($statuses)' data-values='@json($counts)' aria-label="Attendance breakdown chart" role="img"></canvas></div>
    <div class="chart-legend">@foreach($statuses as $i=>$status)<div><span class="legend-dot legend-{{ $i }}"></span>{{ $status }} <strong>{{ $counts[$i] }}</strong></div>@endforeach</div></section>
    <section class="panel quick-panel"><div class="panel-heading"><div><h2>Quick actions</h2><p>Manage daily organization tasks</p></div></div>
    @foreach ([['members.create','members','Add a member','Register a student'],['events.create','events','Create an event','Schedule an organization activity'],['attendance.create','attendance','Record attendance','Mark a member’s participation']] as [$route,$icon,$label,$sub])
    <a class="quick-action" href="{{ route($route) }}"><span class="quick-icon">@include('partials.icon',['name'=>$icon])</span><span><strong>{{ $label }}</strong><small>{{ $sub }}</small></span><span class="quick-arrow">›</span></a>
    @endforeach</section>
</div>
<section class="panel"><div class="panel-heading"><div><h2>Recent and upcoming events</h2><p>Latest scheduled activities</p></div><a href="{{ route('events.index') }}" class="text-action">View all events →</a></div>
<div class="table-scroll"><table><thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Attendance records</th><th>Status</th></tr></thead><tbody>
@forelse($recent as $event)<tr><td><a class="record-name" href="{{ route('events.show',$event) }}">{{ $event->title }}</a></td><td>{{ $event->event_date->format('M j, Y') }}</td><td>{{ $event->venue }}</td><td>{{ $event->attendances_count }}</td><td>@include('partials.status',['status'=>$event->status])</td></tr>@empty<tr><td colspan="5" class="empty">No events yet.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
