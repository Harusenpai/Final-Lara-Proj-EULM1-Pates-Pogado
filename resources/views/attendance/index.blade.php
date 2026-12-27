@extends('layouts.shell')
@section('title','Attendance')
@section('content')
<div class="page-heading"><div><h1>Attendance</h1><p>Track who attended each school organization event.</p></div><a class="btn primary" href="{{ route('attendance.create') }}">+ Record attendance</a></div>
<section class="panel">
<form class="toolbar" method="GET" action="{{ route('attendance.index') }}"><div class="search-input"><input type="search" aria-label="Search attendance" name="q" value="{{ $search }}" placeholder="Search member name or ID…" data-search></div><select aria-label="Filter by event" name="event_id"><option value="">All events</option>@foreach($events as $event)<option value="{{ $event->id }}" @selected(request('event_id')==$event->id)>{{ $event->title }}</option>@endforeach</select><select aria-label="Filter attendance status" name="status"><option value="">All statuses</option>@foreach(['Present','Absent','Late','Excused'] as $status)<option @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select><button class="btn secondary" type="submit">Filter</button>@if(request()->hasAny(['q','event_id','status']))<a class="text-action" href="{{ route('attendance.index') }}">Clear</a>@endif</form>
<div class="table-scroll"><table><thead><tr><th>Member</th><th>Event</th><th>Event date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($attendances as $attendance)
<tr><td><a class="record-name" href="{{ route('members.show',$attendance->member) }}">{{ $attendance->member->name }}</a><span class="cell-secondary">{{ $attendance->member->student_id }}</span></td><td>{{ $attendance->event->title }}</td><td>{{ $attendance->event->event_date->format('M j, Y') }}</td><td>@include('partials.status',['status'=>$attendance->status])</td><td><div class="actions"><a class="text-action" href="{{ route('attendance.show',$attendance) }}">View</a><a class="text-action" href="{{ route('attendance.edit',$attendance) }}">Edit</a>@include('partials.delete',['action'=>route('attendance.destroy',$attendance)])</div></td></tr>
@empty<tr><td colspan="5" class="empty">No attendance records found.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap"><span>{{ $attendances->total() }} records</span>{{ $attendances->links('partials.pagination') }}</div>
</section>
@endsection
