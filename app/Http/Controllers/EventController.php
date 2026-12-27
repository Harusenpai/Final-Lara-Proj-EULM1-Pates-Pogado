<?php
namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller {
    public function index(Request $request) {
        $search = trim((string) $request->input('q', ''));
        $events = Event::query()->withCount('attendances')
            ->when($search !== '', fn ($q) => $q->where(fn($query) => $query
                ->where('title','like',"%{$search}%")->orWhere('venue','like',"%{$search}%")))
            ->latest('event_date')->paginate(8)->withQueryString();
        return view('events.index', compact('events', 'search'));
    }
    public function create() { return view('events.form', ['event' => new Event]); }
    public function store(Request $request) {
        $event = Event::create($this->validated($request));
        return redirect()->route('events.show', $event)->with('success', 'Event added successfully.');
    }
    public function show(Event $event) {
        $event->load('attendances.member');
        return view('events.show', compact('event'));
    }
    public function edit(Event $event) { return view('events.form', compact('event')); }
    public function update(Request $request, Event $event) {
        $event->update($this->validated($request));
        return redirect()->route('events.show', $event)->with('success', 'Event updated successfully.');
    }
    public function destroy(Request $request, Event $event) {
        abort_unless($request->user()->role === 'admin', 403);
        if ($event->attendances()->exists()) {
            return back()->with('error', 'Remove this event’s attendance records before deleting it.');
        }
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }
    private function validated(Request $request): array {
        return $request->validate([
            'title' => ['required','string','max:150'],
            'event_date' => ['required','date'],
            'venue' => ['required','string','max:150'],
            'description' => ['nullable','string','max:2000'],
            'status' => ['required', Rule::in(['Upcoming','Completed','Cancelled'])],
        ]);
    }
}
