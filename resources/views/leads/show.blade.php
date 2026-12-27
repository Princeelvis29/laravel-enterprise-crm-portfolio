@extends('layout')
@section('title',$lead->name.' | CRM Lab')
@section('content')
<a href="{{ route('leads.index') }}">← All enquiries</a><p class="eyebrow">Enquiry #{{ $lead->id }}</p><h1>{{ $lead->name }}</h1>
<p class="muted">{{ $lead->company }} · {{ $lead->email }} · {{ ucfirst($lead->source) }}</p>
<div class="layout"><section class="panel"><h2>Activity history</h2>
@forelse($lead->activities->sortByDesc('id') as $activity)<article class="note"><strong>{{ ucfirst($activity->type) }}</strong> <span class="muted">{{ $activity->author->name }} · {{ $activity->created_at->format('Y-m-d H:i') }} UTC</span><p>{{ $activity->message }}</p></article>@empty<p>No activity yet.</p>@endforelse
</section><section class="panel"><h2>Update enquiry</h2><p>Assigned to {{ $lead->assignee->name }}</p><form class="stack" method="post" action="{{ route('leads.update',$lead) }}">@csrf @method('PATCH')
<div><label for="status">Status</label><select id="status" name="status">@foreach(\App\Models\Lead::STATUSES as $s)<option value="{{ $s }}" @selected(old('status',$lead->status)===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
<div><label for="note">Activity note</label><textarea id="note" name="note" maxlength="1000">{{ old('note') }}</textarea></div><button>Save update</button></form></section></div>
@endsection
