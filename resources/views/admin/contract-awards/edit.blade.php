@extends('layouts.admin')

@section('title', 'Edit Contract Award')
@section('page_title', 'Edit Contract Award Document')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 sm:p-8 space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit Contract Award</h2>
                <p class="text-xs text-slate-500 mt-0.5">Leave the file field empty to keep the current document.</p>
            </div>
            <a href="{{ route('admin.contract-awards.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">&larr; Back to List</a>
        </div>

        <form action="{{ route('admin.contract-awards.update', $award) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.contract-awards._fields', ['award' => $award])
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.contract-awards.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-wbb-800 hover:bg-wbb-700 text-white text-xs font-bold">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
