@extends('layouts.admin')

@section('title', 'Information Officer')
@section('page_title', 'Information Officer')

@section('content')
@php
    $officer = $informationOfficer ?? null;
    $hasPhoto = $officer instanceof \App\Models\InformationOfficer && is_string($officer->photo_path) && $officer->photo_path !== '';
@endphp
<div class="mx-auto max-w-3xl">
    <div class="space-y-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-bold text-slate-900">Information Officer</h2>
            <p class="mt-1 text-xs text-slate-500">Publish the officer’s photograph, name, telephone number, mobile number, and email. The English name is required. Leave Sinhala or Tamil blank to show the English name in that language.</p>
        </div>

        <form action="{{ route('admin.rti.information-officer.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="photo" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Photo {{ $hasPhoto ? '' : '*' }}</label>
                @if($hasPhoto)
                    <img src="{{ $officer->photoUrl() }}" alt="{{ $officer->name }}" class="mb-3 h-32 w-32 rounded-xl object-cover">
                @endif
                <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp" @required(! $hasPhoto) class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-wbb-800 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-white">
                <p class="mt-1 text-[11px] text-slate-500">JPG, PNG, or WebP up to 4 MB.</p>
                @error('photo')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            @foreach(['' => 'English', '_si' => 'Sinhala', '_ta' => 'Tamil'] as $suffix => $language)
                <div>
                    <label for="name{{ $suffix }}" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Name ({{ $language }}){{ $suffix === '' ? ' *' : '' }}</label>
                    <input type="text" name="name{{ $suffix }}" id="name{{ $suffix }}" value="{{ old('name'.$suffix, $officer?->getAttribute('name'.$suffix)) }}" @required($suffix === '') maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                    @error('name'.$suffix)
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div>
                <label for="telephone" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Telephone Number *</label>
                <input type="tel" name="telephone" id="telephone" value="{{ old('telephone', $officer?->telephone) }}" required inputmode="numeric" pattern="0[0-9]{9}" minlength="10" maxlength="10" title="{{ __('site.contact.phone_format_hint') }}" autocomplete="tel" data-digit-limit="10" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                <p class="mt-1 text-[11px] text-slate-500">{{ __('site.contact.phone_format_hint') }}</p>
                @error('telephone')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="mobile" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Mobile Number *</label>
                <input type="tel" name="mobile" id="mobile" value="{{ old('mobile', $officer?->mobile) }}" required inputmode="numeric" pattern="0[0-9]{9}" minlength="10" maxlength="10" title="{{ __('site.contact.phone_format_hint') }}" autocomplete="tel" data-digit-limit="10" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                <p class="mt-1 text-[11px] text-slate-500">{{ __('site.contact.phone_format_hint') }}</p>
                @error('mobile')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email', $officer?->email) }}" required maxlength="191" class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm focus:border-wbb-600 focus:ring-2 focus:ring-wbb-600">
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="rounded-xl bg-wbb-800 px-6 py-2.5 text-xs font-bold text-white shadow-md hover:bg-wbb-700">Save Information Officer</button>
            </div>
        </form>
    </div>
</div>
@endsection
