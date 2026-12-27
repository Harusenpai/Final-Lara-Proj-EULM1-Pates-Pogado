@extends('layouts.shell')
@section('title',$event->exists?'Edit event':'Create event')
@section('content')
<div class="page-heading"><div><a class="text-action" href="{{ route('events.index') }}">← Back to events</a><h1 class="mt-3">{{ $event->exists?'Edit event':'Create event' }}</h1><p>Enter the activity details and schedule.</p></div></div>
<section class="panel form-panel"><form method="POST" action="{{ $event->exists?route('events.update',$event):route('events.store') }}">@csrf @if($event->exists)@method('PUT')@endif
<div class="form-grid"><div class="field wide"><label for="title">Event title</label><input id="title" name="title" required value="{{ old('title',$event->title) }}" placeholder="Organization event name">@include('partials.field-error',['field'=>'title'])</div>
<div class="field"><label for="event_date">Event date</label><input id="event_date" name="event_date" type="date" required value="{{ old('event_date',$event->event_date?->format('Y-m-d')) }}">@include('partials.field-error',['field'=>'event_date'])</div>
<div class="field"><label for="venue">Venue</label><input id="venue" name="venue" required value="{{ old('venue',$event->venue) }}" placeholder="Campus location">@include('partials.field-error',['field'=>'venue'])</div>
<div class="field wide"><label for="status">Event status</label><select id="status" name="status">@foreach(['Upcoming','Completed','Cancelled'] as $status)<option @selected(old('status',$event->status ?? 'Upcoming')===$status)>{{ $status }}</option>@endforeach</select>@include('partials.field-error',['field'=>'status'])</div>
<div class="field wide"><label for="description">Description (optional)</label><textarea id="description" name="description" maxlength="2000" placeholder="Brief activity description">{{ old('description',$event->description) }}</textarea>@include('partials.field-error',['field'=>'description'])</div></div>
<div class="form-actions"><a class="btn secondary" href="{{ route('events.index') }}">Cancel</a><button type="submit" class="btn primary">{{ $event->exists?'Save changes':'Create event' }}</button></div></form></section>
@endsection
