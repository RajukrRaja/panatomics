<?php
namespace App\Http\Controllers;

use App\Models\{User, Lead, Project, ProjectTask, Invoice, Service};
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class DashboardController extends Controller
{
    private function projects(User $user)
    {
        return Project::query()->where(function ($query) use ($user) {
            $query->where('owner_id', $user->id)->orWhereHas('members', fn ($members) => $members->where('user_id', $user->id)->whereNull('left_at'));
        });
    }

    private function invoices(User $user)
    {
        $query = Invoice::query()->whereIn('status', ['sent', 'paid']);
        return $user->hasVerifiedEmail() ? $query->where('customer_email', $user->email) : $query->whereRaw('1 = 0');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->status === 'active', 403);
        if ($user->role === 'admin') {
            $metrics = [
                'Total leads' => Lead::count(),
                'Clients' => User::whereIn('role', ['client','user'])->count(),
                'Active projects' => Project::where('status','active')->count(),
                'Pending invoices' => Invoice::pending()->count(),
                'Services' => Service::where('is_active', true)->count(),
                'Follow-ups due' => Lead::whereNotNull('next_follow_up_at')->where('next_follow_up_at','<=',now())->count(),
            ];
            $projects = Project::latest()->limit(8)->get();
            $leads = Lead::latest()->limit(8)->get();
            $invoices = Invoice::latest()->limit(8)->get();
            $balances = Invoice::pending()->selectRaw('currency, SUM(balance_due) as outstanding')->groupBy('currency')->get();
            return view('dashboard.admin', compact('user','metrics','projects','leads','invoices','balances'));
        }
        abort_unless(in_array($user->role,['staff','client','user'],true),403);
        $projects = $this->projects($user)->latest()->paginate(10, ['*'], 'projects');
        $metrics = ['My projects' => $projects->total(), 'Active projects' => $this->projects($user)->where('status','active')->count(), 'Completed projects' => $this->projects($user)->where('status','completed')->count()];
        if ($user->role === 'staff') {
            $tasks = ProjectTask::where('assigned_to',$user->id)->whereHas('project')->latest()->paginate(10,['*'],'tasks');
            $metrics['Assigned tasks'] = $tasks->total();
            return view('dashboard.staff', compact('user','projects','metrics','tasks'));
        }
        $invoices = $this->invoices($user)->latest()->paginate(10,['*'],'invoices');
        $metrics['My invoices'] = $invoices->total();
        return view('dashboard.client',compact('user','metrics','projects','invoices'));
    }

    public function project(Request $request, Project $project)
    {
        $user = $request->user();
        if ($user->role === 'admin') return redirect()->route('admin.projects.show',$project);
        abort_unless($this->projects($user)->whereKey($project->id)->exists(),404);
        $project->load('milestones');
        return view('dashboard.project', compact('project'));
    }

    public function invoice(Request $request, Invoice $invoice)
    {
        $user = $request->user();
        abort_unless(in_array($user->role,['client','user'],true) && $this->invoices($user)->whereKey($invoice->id)->exists(),404);
        $invoice->load('items');
        return response()->view('public-invoices.show',compact('invoice'))->header('Cache-Control','private, no-store');
    }

    public function account(Request $request) { return view('dashboard.account',['user'=>$request->user()]); }
    public function updateAccount(Request $request)
    {
        $request->user()->update($request->validate(['name'=>'required|string|max:100','phone'=>'nullable|string|max:20','company_name'=>'nullable|string|max:150']));
        return back()->with('success','Profile updated.');
    }
    public function password(Request $request)
    {
        $data = $request->validate(['current_password'=>'required|current_password','password'=>'required|string|min:12|max:128|confirmed']);
        $request->user()->update(['password'=>$data['password']]);
        $request->session()->regenerate();
        return back()->with('success','Password updated.');
    }
    public function sendVerification(Request $request)
    {
        if (!$request->user()->hasVerifiedEmail()) $request->user()->sendEmailVerificationNotification();
        return back()->with('success','Verification link requested. Check your email.');
    }
    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect()->route('account')->with('success','Email verified.');
    }
    public function assignClient(Request $request, Project $project)
    {
        $data=$request->validate(['user_id'=>'required|integer']);
        $client=User::whereIn('role',['client','user'])->where('status','active')->findOrFail($data['user_id']);
        $project->members()->updateOrCreate(['user_id'=>$client->id],['role'=>'viewer','added_by'=>$request->user()->id,'joined_at'=>now(),'left_at'=>null]);
        return back()->with('success','Client project access granted.');
    }
    public function removeClient(Project $project, User $user)
    {
        abort_unless(in_array($user->role,['client','user'],true),404);
        $project->members()->where('user_id',$user->id)->update(['left_at'=>now()]);
        return back()->with('success','Client membership removed.');
    }
}
