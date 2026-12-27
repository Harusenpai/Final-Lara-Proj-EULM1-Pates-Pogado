<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;

class DashboardController extends Controller {
    public function __invoke() {
        $stats = [
            'members' => Member::count(),
            'events' => Event::count(),
            'attendance' => Attendance::count(),
            'upcoming' => Event::where('status','Upcoming')->count(),
        ];
        $statuses = ['Present','Absent','Late','Excused'];
        $counts = collect($statuses)->map(fn($status) => Attendance::where('status',$status)->count())->all();
        $recent = Event::withCount('attendances')->latest('event_date')->take(5)->get();
        return view('dashboard', compact('stats','statuses','counts','recent'));
    }
}
