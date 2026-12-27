@extends('layouts.shell')
@section('title','Members')
@section('content')
<div class="page-heading"><div><h1>Members</h1><p>Manage registered students and their organization membership.</p></div><a class="btn primary" href="{{ route('members.create') }}">+ Add member</a></div>
<section class="panel">
<form class="toolbar" method="GET" action="{{ route('members.index') }}"><div class="search-input"><input aria-label="Search members" type="search" name="q" value="{{ $search }}" placeholder="Search name, student ID, or course…" data-search></div><button class="btn secondary" type="submit">Search</button>@if($search)<a class="text-action" href="{{ route('members.index') }}">Clear</a>@endif</form>
<div class="table-scroll"><table><thead><tr><th>Student</th><th>Student ID</th><th>Course / Year</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($members as $member)
<tr><td><a class="record-name" href="{{ route('members.show',$member) }}">{{ $member->name }}</a><span class="cell-secondary">{{ $member->email }}</span></td><td>{{ $member->student_id }}</td><td>{{ $member->course }}<span class="cell-secondary">Year {{ $member->year_level }}</span></td><td>@include('partials.status',['status'=>$member->status])</td><td><div class="actions"><a class="text-action" href="{{ route('members.show',$member) }}">View</a><a class="text-action" href="{{ route('members.edit',$member) }}">Edit</a>@include('partials.delete',['action'=>route('members.destroy',$member)])</div></td></tr>
@empty<tr><td colspan="5" class="empty">No members found.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap"><span>{{ $members->total() }} members</span>{{ $members->links('partials.pagination') }}</div>
</section>
@endsection
