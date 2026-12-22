<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeCategory;
use App\Models\AboutPage;
use App\Models\BoardMember;
use App\Models\Employee;
use Illuminate\View\View;

class AboutController extends Controller
{
    /**
     * Show the vision, mission, and objectives of the Board.
     */
    public function vision(): View
    {
        return view('frontend.about.vision', [
            'aboutPage' => AboutPage::query()->where('slug', AboutPage::VISION)->firstOrFail(),
        ]);
    }

    /**
     * Show the statutory history of the Board.
     */
    public function history(): View
    {
        return view('frontend.about.history', [
            'aboutPage' => AboutPage::query()->where('slug', AboutPage::HISTORY)->firstOrFail(),
        ]);
    }

    /**
     * Show board members and employees grouped by staff category.
     */
    public function team(): View
    {
        $boardMembers = BoardMember::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $employeesByCategory = Employee::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Employee $employee): string => $employee->category->value);

        return view('frontend.about.team', [
            'boardMembers' => $boardMembers,
            'employeeCategories' => EmployeeCategory::cases(),
            'employeesByCategory' => $employeesByCategory,
        ]);
    }
}
