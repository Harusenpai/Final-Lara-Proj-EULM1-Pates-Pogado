@extends('layouts.shell')
@section('title',$member->exists?'Edit member':'Add member')
@section('content')
<div class="page-heading"><div><a class="text-action" href="{{ route('members.index') }}">← Back to members</a><h1 class="mt-3">{{ $member->exists?'Edit member':'Add member' }}</h1><p>Enter the student's membership information.</p></div></div>
<section class="panel form-panel"><form method="POST" action="{{ $member->exists?route('members.update',$member):route('members.store') }}">@csrf @if($member->exists)@method('PUT')@endif
<div class="form-grid">
<div class="field"><label for="student_id">Student ID</label><input id="student_id" name="student_id" required maxlength="30" value="{{ old('student_id',$member->student_id) }}" placeholder="2026-0013">@include('partials.field-error',['field'=>'student_id'])</div>
<div class="field"><label for="name">Full name</label><input id="name" name="name" required maxlength="120" value="{{ old('name',$member->name) }}" placeholder="Full name">@include('partials.field-error',['field'=>'name'])</div>
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" required value="{{ old('email',$member->email) }}" placeholder="student@example.test">@include('partials.field-error',['field'=>'email'])</div>
<div class="field"><label for="course">Course</label><input id="course" name="course" required value="{{ old('course',$member->course) }}" placeholder="BS Information Technology">@include('partials.field-error',['field'=>'course'])</div>
<div class="field"><label for="year_level">Year level</label><select id="year_level" name="year_level" required><option value="">Choose year</option>@for($i=1;$i<=5;$i++)<option value="{{ $i }}" @selected(old('year_level',$member->year_level)==$i)>Year {{ $i }}</option>@endfor</select>@include('partials.field-error',['field'=>'year_level'])</div>
<div class="field"><label for="status">Membership status</label><select id="status" name="status">@foreach(['Active','Inactive'] as $status)<option @selected(old('status',$member->status ?? 'Active')===$status)>{{ $status }}</option>@endforeach</select>@include('partials.field-error',['field'=>'status'])</div>
</div><div class="form-actions"><a class="btn secondary" href="{{ route('members.index') }}">Cancel</a><button type="submit" class="btn primary">{{ $member->exists?'Save changes':'Add member' }}</button></div></form></section>
@endsection
