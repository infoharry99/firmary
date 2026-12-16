@extends('layouts.admin')

@section('title', 'Edit Insight — Firmery Admin')
@section('page_title', 'Edit Insight Article')

@section('content')
    <div class="bg-surface-elevated border border-outline rounded-lg p-6 lg:p-8">
        <form method="POST" action="{{ route('admin.insights.update', $insight) }}">
            @csrf
            @method('PUT')
            @include('admin.insights._form', ['submitLabel' => 'Save Changes'])
        </form>
    </div>
@endsection
