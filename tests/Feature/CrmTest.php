<?php
namespace Tests\Feature;
use App\Models\{Lead,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class CrmTest extends TestCase {
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(); }
    private function manager(): User { return User::where('role','manager')->firstOrFail(); }
    private function agent(): User { return User::where('email','agent@example.test')->firstOrFail(); }
    private function own(): Lead { return Lead::where('assigned_to',$this->agent()->id)->firstOrFail(); }
    private function other(): Lead { return Lead::where('assigned_to','!=',$this->agent()->id)->firstOrFail(); }
    public function test_guest_is_redirected(): void { $this->get('/leads')->assertRedirect('/login'); }
    public function test_valid_login_and_logout(): void {
        $this->post('/login',['email'=>'manager@example.test','password'=>'LocalDemoOnly!2026'])->assertRedirect(route('leads.index'));
        $this->assertAuthenticatedAs($this->manager()); $this->post('/logout')->assertRedirect('/login'); $this->assertGuest();
    }
    public function test_invalid_login(): void {
        $this->post('/login',['email'=>'manager@example.test','password'=>'invalid'])->assertSessionHasErrors('email'); $this->assertGuest();
    }
    public function test_manager_can_create_lead_with_audit(): void {
        $this->actingAs($this->manager())->post('/leads',['name'=>'New Contact','email'=>'new@example.test','company'=>'Demo Co','source'=>'referral','assigned_to'=>$this->agent()->id])->assertRedirect();
        $lead=Lead::where('email','new@example.test')->firstOrFail();
        $this->assertSame('new',$lead->status); $this->assertDatabaseHas('lead_activities',['lead_id'=>$lead->id,'type'=>'created']);
    }
    public function test_agent_scope_and_direct_access(): void {
        $this->actingAs($this->agent())->get('/leads')->assertOk()->assertSee($this->own()->name)->assertDontSee($this->other()->name);
        $this->get('/leads/'.$this->other()->id)->assertForbidden();
        $this->patch('/leads/'.$this->other()->id,['status'=>'won'])->assertForbidden();
    }
    public function test_agent_cannot_create_or_reassign(): void {
        $this->actingAs($this->agent())->post('/leads',[])->assertForbidden();
        $lead=$this->own(); $this->patch('/leads/'.$lead->id,['status'=>'qualified','assigned_to'=>$this->other()->assigned_to])->assertRedirect();
        $this->assertSame($this->agent()->id,$lead->fresh()->assigned_to);
    }
    public function test_status_and_note_are_audited(): void {
        $lead=$this->own(); $this->actingAs($this->agent())->patch('/leads/'.$lead->id,['status'=>'won','note'=>'Fictional follow-up complete'])->assertRedirect();
        $this->assertDatabaseHas('leads',['id'=>$lead->id,'status'=>'won']);
        $this->assertDatabaseHas('lead_activities',['lead_id'=>$lead->id,'type'=>'status']);
        $this->assertDatabaseHas('lead_activities',['lead_id'=>$lead->id,'type'=>'note','message'=>'Fictional follow-up complete']);
    }
    public function test_invalid_status_is_rejected(): void {
        $lead=$this->own(); $this->actingAs($this->agent())->patch('/leads/'.$lead->id,['status'=>'invalid'])->assertSessionHasErrors('status'); $this->assertSame($lead->status,$lead->fresh()->status);
    }
    public function test_filtering(): void {
        $this->actingAs($this->manager())->get('/leads?status=qualified')->assertOk()->assertSee('Avery James')->assertDontSee('Morgan Lee');
    }
}
