@extends('admin.layouts.app')

@section('title','Notification Settings')

@section('content')

<div class="p-6">

<ul class="nav nav-tabs">

<li class="nav-item">
<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="nav-link active" data-bs-toggle="tab" data-bs-target="#templates">
Templates
</button>
</li>

<li class="nav-item">
<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="nav-link" data-bs-toggle="tab" data-bs-target="#triggers">
Triggers
</button>
</li>

<li class="nav-item">
<button class="px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" class="nav-link" data-bs-toggle="tab" data-bs-target="#analytics">
Analytics
</button>
</li>

</ul>


<div class="tab-content mt-4">

<div class="tab-pane fade show active" id="templates">
@include('admin.dashboard.notifications.partials.templates')
</div>

<div class="tab-pane fade" id="triggers">
@include('admin.dashboard.notifications.partials.triggers')
</div>

<div class="tab-pane fade" id="analytics">
@include('admin.dashboard.notifications.partials.analytics')
</div>

</div>

</div>

@endsection