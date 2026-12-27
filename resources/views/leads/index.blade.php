@extends('layout')
@section('title','Lead overview | CRM Lab')
@section('content')
<p class="eyebrow">CRM / Pipeline</p><h1>Lead overview</h1><p class="muted">{{ auth()->user()->isManager() ? 'All assigned enquiries' : 'Enquiries assigned to you' }}</p>
<div class="cards">@foreach(\App\Models\Lead::STATUSES as $s)<div class="card"><div class="muted">{{ ucfirst($s) }}</div><div class="metric">{{ $counts[$s]??0 }}</div></div>@endforeach</div>
<div class="{{ auth()->user()->isManager() ? 'layout' : '' }}">
<section class="panel"><h2>Enquiries</h2><form class="filter" method="get"><div><label for="q">Search name or company</label><input id="q" name="q" value="{{ $filters['q']??'' }}"></div><div><label for="status">Status</label><select id="status" name="status"><option value="">All statuses</option>@foreach(\App\Models\Lead::STATUSES as $s)<option value="{{ $s }}" @selected(($filters['status']??'')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div><button>Filter</button></form>
<div class="table-wrap"><table><thead><tr><th>Contact</th><th>Company</th><th>Status</th><th>Assignee</th></tr></thead><tbody>
@forelse($leads as $lead)<tr><td><a href="{{ route('leads.show',$lead) }}">{{ $lead->name }}</a></td><td>{{ $lead->company }}</td><td><span class="status {{ $lead->status }}">{{ ucfirst($lead->status) }}</span></td><td>{{ $lead->assignee->name }}</td></tr>@empty<tr><td colspan="4">No matching enquiries.</td></tr>@endforelse
</tbody></table></div><div class="pagination">@if($leads->previousPageUrl())<a href="{{ $leads->previousPageUrl() }}">Previous</a>@endif <span>Page {{ $leads->currentPage() }} of {{ $leads->lastPage() }}</span> @if($leads->nextPageUrl())<a href="{{ $leads->nextPageUrl() }}">Next</a>@endif</div></section>
@if(auth()->user()->isManager())
<section class="panel"><h2>New enquiry</h2><form method="post" action="{{ route('leads.store') }}" class="stack">@csrf
<div><label for="name">Contact name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="120"></div>
<div><label for="email">Email</label><input id="email" name="email" value="{{ old('email') }}" type="email" required></div>
<div><label for="company">Company</label><input id="company" name="company" value="{{ old('company') }}" required></div>
<div><label for="source">Source</label><select id="source" name="source">@foreach(\App\Models\Lead::SOURCES as $s)<option value="{{ $s }}" @selected(old('source')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div><label for="assigned_to">Assign to</label><select id="assigned_to" name="assigned_to">@foreach($agents as $agent)<option value="{{ $agent->id }}" @selected(old('assigned_to')==$agent->id)>{{ $agent->name }}</option>@endforeach</select></div><button>Create enquiry</button></form></section>
@endif
</div>
@endsection
