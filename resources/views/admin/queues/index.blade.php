@extends('layouts.admin')

@section('title', 'Antrean')
@section('page-title', 'Antrean Hari Ini')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <livewire:admin.queue-manager />
    </div>
</div>
@endsection
