<?php
namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach (['admin'=>'OrgTrack Admin','staff'=>'OrgTrack Staff'] as $role=>$name) {
            $user = User::firstOrNew(['email'=>"$role@orgtrack.test"]);
            $user->name = $name;
            $user->password = Hash::make('OrgTrack123!');
            $user->role = $role;
            $user->email_verified_at = now();
            $user->save();
        }
        $names = ['Alyssa Reyes','Marco Santos','Bea Mendoza','Liam Cruz','Nina Flores','Ethan Garcia','Sofia Ramos','Noah Lim','Mika Torres','Ian Villanueva','Jessa Aquino','Carlo Diaz'];
        $members = collect($names)->map(function($name,$i) {
            return Member::updateOrCreate(['student_id'=>'2026-'.str_pad((string)($i+1),4,'0',STR_PAD_LEFT)],[
                'name'=>$name, 'email'=>'student'.($i+1).'@example.test',
                'course'=>collect(['BS Information Technology','BS Computer Science','BS Information Systems'])[$i%3],
                'year_level'=>($i%4)+1, 'status'=>$i===11?'Inactive':'Active',
            ]);
        });
        $titles = ['General Assembly','Leadership Workshop','Campus Clean-up','Membership Orientation','Tech Quiz Bee','Community Outreach','Sports Day','Career Seminar','Student Officers Meeting','Year-End Celebration'];
        $events = collect($titles)->map(function($title,$i) {
            return Event::updateOrCreate(['title'=>$title],[
                'event_date'=>now()->startOfDay()->addDays(($i-6)*6)->toDateString(),
                'venue'=>['Student Center','Main Auditorium','Campus Grounds'][$i%3],
                'description'=>'A school organization activity for student participation and collaboration.',
                'status'=>$i<=6?'Completed':'Upcoming',
            ]);
        });
        for($i=0;$i<24;$i++) {
            Attendance::updateOrCreate([
                'member_id'=>$members[$i%12]->id,'event_id'=>$events[intdiv($i,12)]->id,
            ], ['status'=>['Present','Present','Present','Late','Absent','Excused'][$i%6], 'remarks'=>null]);
        }
    }
}
