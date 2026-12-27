<?php
namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller {
    public function index(Request $request) {
        $search = trim((string) $request->input('q', ''));
        $members = Member::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('student_id', 'like', "%{$search}%")
                ->orWhere('course', 'like', "%{$search}%")))
            ->orderBy('name')->paginate(8)->withQueryString();
        return view('members.index', compact('members', 'search'));
    }
    public function create() { return view('members.form', ['member' => new Member]); }
    public function store(Request $request) {
        $member = Member::create($this->validated($request));
        return redirect()->route('members.show', $member)->with('success', 'Member added successfully.');
    }
    public function show(Member $member) {
        $member->load('attendances.event');
        return view('members.show', compact('member'));
    }
    public function edit(Member $member) { return view('members.form', compact('member')); }
    public function update(Request $request, Member $member) {
        $member->update($this->validated($request, $member));
        return redirect()->route('members.show', $member)->with('success', 'Member updated successfully.');
    }
    public function destroy(Request $request, Member $member) {
        abort_unless($request->user()->role === 'admin', 403);
        if ($member->attendances()->exists()) {
            return back()->with('error', 'Remove this member’s attendance records first to preserve data integrity.');
        }
        $member->delete();
        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
    private function validated(Request $request, ?Member $member = null): array {
        return $request->validate([
            'student_id' => ['required', 'string', 'max:30', Rule::unique('members', 'student_id')->ignore($member?->id)],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120', Rule::unique('members', 'email')->ignore($member?->id)],
            'course' => ['required', 'string', 'max:100'],
            'year_level' => ['required', 'integer', 'between:1,5'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);
    }
}
