@extends('layouts.shell')
@section('title','Attendance details')
@section('content')
<div class="page-heading"><div><a class="text-action" href="{{ route('attendance.index') }}">← Back to attendance</a><h1 class="mt-3">Attendance details</h1><p>View the member’s participation record.</p></div><a class="btn primary" href="{{ route('attendance.edit',$attendance) }}">Edit attendance</a></div>
<section class="panel"><div class="panel-heading"><h2>Record information</h2>@include('partials.status',['status'=>$attendance->status])</div><dl class="detail-grid"><div><dt>Member</dt><dd><a class="text-action" href="{{ route('members.show',$attendance->member) }}">{{ $attendance->member->name }}</a></dd></div><div><dt>Student ID</dt><dd>{{ $attendance->member->student_id }}</dd></div><div><dt>Event</dt><dd><a class="text-action" href="{{ route('events.show',$attendance->event) }}">{{ $attendance->event->title }}</a></dd></div><div><dt>Date</dt><dd>{{ $attendance->event->event_date->format('F j, Y') }}</dd></div><div class="wide"><dt>Remarks</dt><dd>{{ $attendance->remarks ?: 'No remarks.' }}</dd></div></dl></section>
@endsection
