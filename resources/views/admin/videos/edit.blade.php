@extends('layouts.admin')

@section('title', 'Edit Video')
@section('page_title', 'Edit Video')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Edit Video</h2>
            <a href="{{ route('admin.videos.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Back to List</a>
        </div>

        @include('admin.videos._form', [
            'video' => $video,
            'action' => route('admin.videos.update', $video),
            'method' => 'PUT',
        ])
    </div>
</div>
@endsection
