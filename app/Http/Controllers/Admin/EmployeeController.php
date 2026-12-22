<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EmployeeCategory;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Services\CmsActivityLogger;
use App\Support\ManagedStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class EmployeeController extends Controller
{
    public function index(Request $request, CmsActivityLogger $activityLogger): View
    {
        $selectedCategory = EmployeeCategory::tryFrom((string) $request->query('category', ''));
        $employees = Employee::query()
            ->when($selectedCategory, fn ($query) => $query->where('category', $selectedCategory))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
        $photoUploaders = $activityLogger->latestActorsFor('employee_photo', $employees->pluck('id')->all());
        $categories = EmployeeCategory::cases();

        return view('admin.employees.index', compact('employees', 'photoUploaders', 'categories', 'selectedCategory'));
    }

    public function create(Request $request): View
    {
        $selectedCategory = EmployeeCategory::tryFrom((string) $request->query('category', ''));

        return view('admin.employees.create', compact('selectedCategory'));
    }

    public function store(Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate($this->employeeRules(), [
            'mobile.regex' => __('site.contact.phone_format_error'),
        ]);

        unset($validated['image']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = ManagedStorage::store(
                $request->file('image'),
                'employees',
                $request->boolean('is_active'),
            );
        }

        $validated['is_active'] = $request->boolean('is_active');
        $employee = Employee::create($validated);
        $this->syncEmployeePhoto($employee);

        if ($request->hasFile('image')) {
            $activityLogger->record(
                $request,
                'uploaded',
                'employee_photo',
                $employee->id,
                $employee->name,
                'Uploaded employee photo: '.$request->file('image')->getClientOriginalName(),
            );
        }

        return redirect()->route('admin.employees.index')->with('success', 'Employee profile created successfully.');
    }

    public function edit(Employee $employee): View
    {
        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validate($this->employeeRules(), [
            'mobile.regex' => __('site.contact.phone_format_error'),
        ]);

        unset($validated['image']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $uploadedImage = $request->file('image');

        if ($uploadedImage !== null) {
            $previousImagePath = $employee->image_path;
            $validated['image_path'] = ManagedStorage::store(
                $request->file('image'),
                'employees',
                $request->boolean('is_active'),
            );
        }

        $validated['is_active'] = $request->boolean('is_active');
        $employee->update($validated);
        $this->syncEmployeePhoto($employee);

        if ($uploadedImage !== null) {
            $activityLogger->record(
                $request,
                'uploaded',
                'employee_photo',
                $employee->id,
                $employee->name,
                'Replaced employee photo with: '.$uploadedImage->getClientOriginalName(),
            );

            if (isset($previousImagePath)) {
                if (! ManagedStorage::delete($previousImagePath)) {
                    throw new RuntimeException('Unable to remove the previous employee image.');
                }

                $activityLogger->record(
                    $request,
                    'removed',
                    'employee_photo',
                    $employee->id,
                    $employee->name,
                    'Replaced previous employee photo: '.basename($previousImagePath),
                );
            }
        }

        return redirect()->route('admin.employees.index')->with('success', 'Employee profile updated successfully.');
    }

    private function syncEmployeePhoto(Employee $employee): void
    {
        if ($employee->is_active) {
            ManagedStorage::publish($employee->image_path);

            return;
        }

        ManagedStorage::takeOffline($employee->image_path);
    }

    public function destroy(Employee $employee, Request $request, CmsActivityLogger $activityLogger): RedirectResponse
    {
        $imagePath = $employee->image_path;
        $employeeId = $employee->id;
        $employeeName = $employee->name;
        $employee->delete();

        if ($imagePath !== null && ! ManagedStorage::delete($imagePath)) {
            throw new RuntimeException('Unable to remove the employee image.');
        }

        if ($imagePath !== null) {
            $activityLogger->record(
                $request,
                'removed',
                'employee_photo',
                $employeeId,
                $employeeName,
                'Removed employee photo: '.basename($imagePath),
            );
        }

        return redirect()->route('admin.employees.index')->with('success', 'Employee profile deleted successfully.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function employeeRules(): array
    {
        return [
            'category' => ['required', Rule::enum(EmployeeCategory::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'name' => ['required', 'string', 'max:191'],
            'name_si' => ['nullable', 'string', 'max:191'],
            'name_ta' => ['nullable', 'string', 'max:191'],
            'designation' => ['required', 'string', 'max:191'],
            'designation_si' => ['nullable', 'string', 'max:191'],
            'designation_ta' => ['nullable', 'string', 'max:191'],
            'mobile' => ['nullable', 'string', 'regex:/\A0[0-9]{9}\z/'],
            'email' => ['nullable', 'email', 'max:191'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
