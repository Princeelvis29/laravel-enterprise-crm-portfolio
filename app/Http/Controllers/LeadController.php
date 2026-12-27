<?php
namespace App\Http\Controllers;
use App\Models\{Lead, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class LeadController {
    public function index(Request $request) {
        $filters=$request->validate(['q'=>'nullable|string|max:100','status'=>['nullable',Rule::in(Lead::STATUSES)]]);
        $base=Lead::visibleTo($request->user());
        $counts=(clone $base)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');
        $leads=$base->with('assignee')->when($filters['status']??null,fn($q,$s)=>$q->where('status',$s))
            ->when($filters['q']??null,fn($q,$term)=>$q->where(fn($a)=>$a->where('name','like','%'.$term.'%')->orWhere('company','like','%'.$term.'%')))
            ->latest('id')->paginate(10)->withQueryString();
        $agents=$request->user()->isManager()?User::where('role','agent')->orderBy('name')->get():collect();
        return view('leads.index',compact('leads','counts','agents','filters'));
    }
    public function store(Request $request) {
        abort_unless($request->user()->isManager(),403);
        $data=$request->validate([
            'name'=>'required|string|max:120','email'=>'required|email|max:254','company'=>'required|string|max:150',
            'source'=>['required',Rule::in(Lead::SOURCES)],
            'assigned_to'=>['required','integer',Rule::exists('users','id')->where('role','agent')],
        ]);
        $lead=DB::transaction(function()use($data,$request){
            $lead=Lead::create($data+['status'=>'new']);
            $lead->activities()->create(['user_id'=>$request->user()->id,'type'=>'created','message'=>'Lead created and assigned.']);
            return $lead;
        });
        return redirect()->route('leads.show',$lead)->with('status','Lead created.');
    }
    private function authorizeLead(Request $request,Lead $lead): void {
        abort_unless($request->user()->isManager() || $lead->assigned_to===$request->user()->id,403);
    }
    public function show(Request $request,Lead $lead) {
        $this->authorizeLead($request,$lead);
        $lead->load(['assignee','activities.author']);
        return view('leads.show',compact('lead'));
    }
    public function update(Request $request,Lead $lead) {
        $this->authorizeLead($request,$lead);
        $data=$request->validate(['status'=>['required',Rule::in(Lead::STATUSES)],'note'=>'nullable|string|max:1000']);
        DB::transaction(function()use($request,$lead,$data){
            $current=Lead::query()->lockForUpdate()->findOrFail($lead->id);
            $this->authorizeLead($request,$current);
            if ($current->status!==$data['status']) {
                $old=$current->status; $current->update(['status'=>$data['status']]);
                $current->activities()->create(['user_id'=>$request->user()->id,'type'=>'status','message'=>"$old → {$data['status']}"]);
            }
            if (filled($data['note']??null)) $current->activities()->create(['user_id'=>$request->user()->id,'type'=>'note','message'=>$data['note']]);
        });
        return back()->with('status','Lead updated.');
    }
}
