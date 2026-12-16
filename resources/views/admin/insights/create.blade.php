@extends('layouts.admin')

@section('title', 'New Insight — Firmery Admin')
@section('page_title', 'New Insight Article')

@section('content')
    <div class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8">
        <form method="POST" action="{{ route('admin.insights.store') }}">
            @csrf
            @include('admin.insights._form', ['submitLabel' => 'Create Insight'])
        </form>
    </div>
@endsection
