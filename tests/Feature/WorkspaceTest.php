<?php
namespace Tests\Feature;

use App\Models\{User,Project,Invoice};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkspaceTest extends TestCase
{
    use RefreshDatabase;
    private function account(string $role, bool $verified = false): User
    {
        return User::factory()->create(['role'=>$role,'status'=>'active','email_verified_at'=>$verified ? now() : null]);
    }
    public function test_policies_are_available(): void
    {
        foreach (['privacy-policy','terms-and-conditions','cookie-policy','refund-policy','delivery-policy','payment-policy'] as $page) {
            $this->get('/'.$page)->assertOk()->assertSee('noindex,follow');
        }
    }
    public function test_admin_and_staff_dashboards_render(): void
    {
        $this->actingAs($this->account('admin'))->get('/dashboard')->assertOk()->assertSee('Business overview');
        $this->actingAs($this->account('staff'))->get('/dashboard')->assertOk()->assertSee('Assigned tasks');
        $this->get('/admin/users')->assertForbidden();
    }
    public function test_client_access_is_scoped_to_membership_and_verified_email(): void
    {
        $a=$this->account('client');
        $b=$this->account('client',true);
        $admin=$this->account('admin');
        $project=Project::create(['project_code'=>'TEST-001','name'=>'Private test project','slug'=>'private-test-project','owner_id'=>$admin->id]);
        $invoice=Invoice::create(['invoice_number'=>'TEST-INV','customer_name'=>'Client','customer_email'=>$a->email,'issue_date'=>now(),'due_date'=>now()->addDays(7),'status'=>'sent','currency'=>'INR']);
        $this->actingAs($a)->get('/dashboard')->assertOk()->assertDontSee('Private test project')->assertSee('Verify your email');
        $this->get(route('portal.projects.show',$project))->assertNotFound();
        $this->get(route('portal.invoices.show',$invoice))->assertNotFound();
        $this->actingAs($admin)->post(route('admin.projects.clients.store',$project),['user_id'=>$a->id])->assertRedirect();
        $this->actingAs($a)->get(route('portal.projects.show',$project))->assertOk()->assertSee('Private test project');
        $this->actingAs($b)->get(route('portal.projects.show',$project))->assertNotFound();
        $this->get(route('portal.invoices.show',$invoice))->assertNotFound();
        $a->markEmailAsVerified();
        $this->actingAs($a->fresh())->get(route('portal.invoices.show',$invoice))->assertOk()->assertSee('TEST-INV');
        $this->actingAs($admin)->delete(route('admin.projects.clients.destroy',[$project,$a]))->assertRedirect();
        $this->actingAs($a)->get(route('portal.projects.show',$project))->assertNotFound();
    }
}
