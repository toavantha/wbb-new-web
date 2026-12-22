<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformationOfficer;
use App\Services\CmsActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class InformationOfficerController extends Controller
{
    public function edit(): View
    {
        return view('admin.rti.information-officer', [
            'informationOfficer' => InformationOfficer::query()->first(),
        ]);
    }

    public function update(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $informationOfficer = InformationOfficer::query()->first();
        $requirePhoto = ! $informationOfficer instanceof InformationOfficer
            || ! is_string($informationOfficer->photo_path)
            || $informationOfficer->photo_path === '';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'name_si' => ['nullable', 'string', 'max:191'],
            'name_ta' => ['nullable', 'string', 'max:191'],
            'telephone' => ['required', 'string', 'regex:/\A0[0-9]{9}\z/'],
            'mobile' => ['required', 'string', 'regex:/\A0[0-9]{9}\z/'],
            'email' => ['required', 'email', 'max:191'],
            'photo' => [$requirePhoto ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'telephone.regex' => __('site.contact.phone_format_error'),
            'mobile.regex' => __('site.contact.phone_format_error'),
        ]);

        unset($validated['photo']);

        $isNew = ! $informationOfficer instanceof InformationOfficer;

        if ($isNew) {
            $validated['photo_path'] = $this->storePhoto($request->file('photo'));
            $informationOfficer = InformationOfficer::create($validated);
            $activityLogger->record($request, 'created', 'information_officer', $informationOfficer->id, $informationOfficer->name);
        } else {
            $informationOfficer->update($validated);
            $activityLogger->record($request, 'updated', 'information_officer', $informationOfficer->id, $informationOfficer->name);
            $this->replacePhoto($request, $informationOfficer, $activityLogger);
        }

        if ($isNew) {
            $activityLogger->record(
                $request,
                'uploaded',
                'information_officer_photo',
                $informationOfficer->id,
                $informationOfficer->name,
                'Uploaded information officer photo: '.$request->file('photo')?->getClientOriginalName(),
            );
        }

        return redirect()
            ->route('admin.rti.information-officer.edit')
            ->with('success', 'Information Officer saved successfully.');
    }

    private function replacePhoto(
        Request $request,
        InformationOfficer $informationOfficer,
        CmsActivityLogger $activityLogger,
    ): void {
        $uploadedPhoto = $request->file('photo');

        if (! $uploadedPhoto instanceof UploadedFile) {
            return;
        }

        $previousPath = $informationOfficer->photo_path;
        $photoPath = $this->storePhoto($uploadedPhoto);
        $informationOfficer->update(['photo_path' => $photoPath]);
        $activityLogger->record(
            $request,
            'uploaded',
            'information_officer_photo',
            $informationOfficer->id,
            $informationOfficer->name,
            'Uploaded information officer photo: '.$uploadedPhoto->getClientOriginalName(),
        );

        if (is_string($previousPath) && $previousPath !== '' && $previousPath !== $photoPath && Storage::disk('public')->exists($previousPath)) {
            if (! Storage::disk('public')->delete($previousPath)) {
                throw new RuntimeException('Unable to remove the information officer photo.');
            }

            $activityLogger->record(
                $request,
                'removed',
                'information_officer_photo',
                $informationOfficer->id,
                $informationOfficer->name,
                'Replaced previous information officer photo: '.basename($previousPath),
            );
        }
    }

    private function storePhoto(mixed $uploadedPhoto): string
    {
        if (! $uploadedPhoto instanceof UploadedFile) {
            throw new RuntimeException('Unable to store the information officer photo.');
        }

        $photoPath = $uploadedPhoto->store('information-officers', 'public');

        if (! is_string($photoPath)) {
            throw new RuntimeException('Unable to store the information officer photo.');
        }

        return $photoPath;
    }
}
