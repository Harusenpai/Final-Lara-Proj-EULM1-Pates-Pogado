<?php
namespace Tests\Feature;

use App\Models\{Attendance, Event, Member, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrgTrackTest extends TestCase {
    use RefreshDatabase;
    private function loginAs(string $role='admin'): User {
        $user = User::factory()->create();
        $user->role = $role;
        $user->save();
        $this->actingAs($user);
        return $user;
    }
    private function memberData(): array {
        return ['student_id'=>'2026-123','name'=>'Demo Student','email'=>'demo@example.test','course'=>'BSIT','year_level'=>2,'status'=>'Active'];
    }
    private function eventData(): array {
        return ['title'=>'Project Demo','event_date'=>'2026-12-30','venue'=>'Lab 1','status'=>'Upcoming','description'=>'Live demo'];
    }
    public function test_guest_is_redirected_and_dashboard_requires_authentication(): void {
        foreach (['/dashboard','/members','/events','/attendance'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
    public function test_member_crud_search_and_validation(): void {
        $this->loginAs();
        $this->post('/members',[])->assertSessionHasErrors(['student_id','name','email']);
        $this->post('/members',$this->memberData())->assertSessionHas('success');
        $member = Member::firstOrFail();
        $this->get('/members?q=Demo')->assertOk()->assertSee('Demo Student');
        $this->get('/members/'.$member->id)->assertOk();
        $this->get('/members/'.$member->id.'/edit')->assertOk();
        $this->post('/members',$this->memberData())->assertSessionHasErrors(['student_id','email']);
        $this->put('/members/'.$member->id,array_merge($this->memberData(),['name'=>'Updated Student']))->assertSessionHas('success');
        $this->assertDatabaseHas('members',['name'=>'Updated Student']);
        $this->delete('/members/'.$member->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('members',['id'=>$member->id]);
    }
    public function test_event_crud(): void {
        $this->loginAs();
        $this->post('/events',[])->assertSessionHasErrors(['title','event_date','venue']);
        $this->post('/events',$this->eventData())->assertSessionHas('success');
        $event = Event::firstOrFail();
        $this->get('/events')->assertOk()->assertSee('Project Demo');
        $this->get('/events/'.$event->id)->assertOk();
        $this->get('/events/'.$event->id.'/edit')->assertOk();
        $this->put('/events/'.$event->id,array_merge($this->eventData(),['status'=>'Completed']))->assertSessionHas('success');
        $this->assertDatabaseHas('events',['status'=>'Completed']);
        $this->delete('/events/'.$event->id)->assertSessionHas('success');
    }
    public function test_attendance_crud_relationship_and_duplicate_validation(): void {
        $this->loginAs();
        $member = Member::create($this->memberData());
        $event = Event::create($this->eventData());
        $data=['member_id'=>$member->id,'event_id'=>$event->id,'status'=>'Present'];
        $this->get('/attendance/create')->assertOk()->assertSee('Demo Student')->assertSee('Project Demo');
        $this->post('/attendance',$data)->assertSessionHas('success');
        $record=Attendance::firstOrFail();
        $this->assertTrue($record->member->is($member));
        $this->assertTrue($record->event->is($event));
        $this->post('/attendance',$data)->assertSessionHasErrors('member_id');
        $this->get('/attendance')->assertOk()->assertSee('Demo Student')->assertSee('Project Demo');
        $this->get('/attendance/'.$record->id)->assertOk();
        $this->get('/attendance/'.$record->id.'/edit')->assertOk();
        $this->put('/attendance/'.$record->id,array_merge($data,['status'=>'Late']))->assertSessionHas('success');
        $this->delete('/members/'.$member->id)->assertSessionHas('error');
        $this->delete('/events/'.$event->id)->assertSessionHas('error');
        $this->delete('/attendance/'.$record->id)->assertSessionHas('success');
        $this->assertDatabaseMissing('attendances',['id'=>$record->id]);
    }
    public function test_staff_can_create_update_but_cannot_delete_any_record(): void {
        $this->loginAs('staff');
        $this->post('/members',$this->memberData())->assertSessionHas('success');
        $member=Member::firstOrFail();
        $this->post('/events',$this->eventData())->assertSessionHas('success');
        $event=Event::firstOrFail();
        $data=['member_id'=>$member->id,'event_id'=>$event->id,'status'=>'Present'];
        $this->post('/attendance',$data)->assertSessionHas('success');
        $record=Attendance::firstOrFail();
        $this->put('/attendance/'.$record->id,array_merge($data,['status'=>'Excused']))->assertSessionHas('success');
        $this->delete('/members/'.$member->id)->assertForbidden();
        $this->delete('/events/'.$event->id)->assertForbidden();
        $this->delete('/attendance/'.$record->id)->assertForbidden();
        $this->delete('/profile',['password'=>'password'])->assertForbidden();
        $this->assertDatabaseHas('attendances',['id'=>$record->id]);
    }
    public function test_seeder_and_dashboard(): void {
        $this->seed();
        $this->assertDatabaseCount('members',12);
        $this->assertDatabaseCount('events',10);
        $this->assertDatabaseCount('attendances',24);
        $this->actingAs(User::where('role','admin')->firstOrFail())->get('/dashboard')
            ->assertOk()->assertSee('attendance-chart');
    }
}
