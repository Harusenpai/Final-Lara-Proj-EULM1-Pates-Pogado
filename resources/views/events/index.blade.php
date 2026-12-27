@extends('layouts.shell')
@section('title','Events')
@section('content')
<div class="page-heading"><div><h1>Events</h1><p>Schedule and manage school organization activities.</p></div><a class="btn primary" href="{{ route('events.create') }}">+ Create event</a></div>
<section class="panel">
<form class="toolbar" method="GET" action="{{ route('events.index') }}"><div class="search-input"><input type="search" aria-label="Search events" name="q" value="{{ $search }}" placeholder="Search event title or venue…" data-search></div><button class="btn secondary" type="submit">Search</button>@if($search)<a class="text-action" href="{{ route('events.index') }}">Clear</a>@endif</form>
<div class="table-scroll"><table><thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Records</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($events as $event)
<tr><td><a class="record-name" href="{{ route('events.show',$event) }}">{{ $event->title }}</a></td><td>{{ $event->event_date->format('M j, Y') }}</td><td>{{ $event->venue }}</td><td>{{ $event->attendances_count }}</td><td>@include('partials.status',['status'=>$event->status])</td><td><div class="actions"><a class="text-action" href="{{ route('events.show',$event) }}">View</a><a class="text-action" href="{{ route('events.edit',$event) }}">Edit</a>@include('partials.delete',['action'=>route('events.destroy',$event)])</div></td></tr>
@empty<tr><td colspan="6" class="empty">No events found.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap"><span>{{ $events->total() }} events</span>{{ $events->links('partials.pagination') }}</div>
</section>
@endsection
