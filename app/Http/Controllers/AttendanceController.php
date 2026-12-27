<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller {
    public function index(Request $request) {
        $filters = $request->validate([
            'q' => ['nullable','string','max:120'],
            'event_id' => ['nullable','exists:events,id'],
            'status' => ['nullable', Rule::in(['Present','Absent','Late','Excused'])],
        ]);
        $search = $filters['q'] ?? '';
        $attendances = Attendance::with(['member','event'])
            ->when($search !== '', fn ($q) => $q->whereHas('member', fn ($member) => $member
                ->where(fn ($m) => $m->where('name','like',"%{$search}%")->orWhere('student_id','like',"%{$search}%"))))
            ->when(!empty($filters['event_id']), fn ($q) => $q->where('event_id',$filters['event_id']))
            ->when(!empty($filters['status']), fn ($q) => $q->where('status',$filters['status']))
            ->latest('id')->paginate(8)->withQueryString();
        $events = Event::orderBy('title')->get();
        return view('attendance.index', compact('attendances','events','search'));
    }
    public function create(Request $request) {
        return $this->form(new Attendance(['event_id' => $request->query('event_id')]));
    }
    public function store(Request $request) {
        $attendance = Attendance::create($this->validated($request));
        return redirect()->route('attendance.show',$attendance)->with('success','Attendance recorded successfully.');
    }
    public function show(Attendance $attendance) {
        $attendance->load(['member','event']);
        return view('attendance.show', compact('attendance'));
    }
    public function edit(Attendance $attendance) { return $this->form($attendance); }
    public function update(Request $request, Attendance $attendance) {
        $attendance->update($this->validated($request,$attendance));
        return redirect()->route('attendance.show',$attendance)->with('success','Attendance updated successfully.');
    }
    public function destroy(Request $request, Attendance $attendance) {
        abort_unless($request->user()->role === 'admin',403);
        $attendance->delete();
        return redirect()->route('attendance.index')->with('success','Attendance deleted successfully.');
    }
    private function form(Attendance $attendance) {
        $members = Member::orderBy('name')->get();
        $events = Event::orderByDesc('event_date')->get();
        return view('attendance.form',compact('attendance','members','events'));
    }
    private function validated(Request $request, ?Attendance $attendance = null): array {
        return $request->validate([
            'member_id' => ['required','exists:members,id',
                Rule::unique('attendances','member_id')->where(fn($q) => $q->where('event_id',$request->input('event_id')))->ignore($attendance?->id)],
            'event_id' => ['required','exists:events,id'],
            'status' => ['required', Rule::in(['Present','Absent','Late','Excused'])],
            'remarks' => ['nullable','string','max:255'],
        ], ['member_id.unique' => 'This member already has attendance for the selected event. Edit the existing record instead.']);
    }
}
