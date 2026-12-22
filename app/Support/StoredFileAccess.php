<?php

namespace App\Support;

use App\Models\BoardMember;
use App\Models\Career;
use App\Models\ContractAward;
use App\Models\Employee;
use App\Models\Event;
use App\Models\GovernmentAffiliation;
use App\Models\HeroSlide;
use App\Models\NewsImage;
use App\Models\NewsItem;
use App\Models\Newsletter;
use App\Models\Procurement;
use App\Models\Publication;
use App\Models\RtiDocument;
use App\Models\RtiRegulationDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class StoredFileAccess
{
    /**
     * Decide whether this CMS user may stream the stored path.
     *
     * Inactive documents stay with administrators. A path that is not attached
     * to a CMS record is refused.
     */
    public static function allows(?User $user, string $path): bool
    {
        if ($user === null || ! ManagedStorage::isSafePath($path)) {
            return false;
        }

        $documentIsActive = self::documentIsActive($path);

        if ($documentIsActive === false) {
            return $user->can('manage-cms-users');
        }

        if ($documentIsActive === true || self::isCmsMedia($path)) {
            return true;
        }

        return $user->can('manage-cms-users') && self::isAdminMedia($path);
    }

    /**
     * @return bool|null True when the path belongs to an active document, false when it belongs to an inactive document.
     */
    private static function documentIsActive(string $path): ?bool
    {
        $publication = self::firstWithPath(Publication::query(), ['file_path'], $path);

        if ($publication instanceof Publication) {
            return $publication->is_active;
        }

        $procurement = self::firstWithPath(Procurement::query(), ['file_path', 'file_path_si', 'file_path_ta'], $path);

        if ($procurement instanceof Procurement) {
            return $procurement->is_active;
        }

        $career = self::firstWithPath(Career::query(), self::careerPathFields(), $path);

        if ($career instanceof Career) {
            return $career->is_active;
        }

        $award = self::firstWithPath(ContractAward::query(), ['file_path'], $path);

        if ($award instanceof ContractAward) {
            return $award->is_active;
        }

        return null;
    }

    private static function isCmsMedia(string $path): bool
    {
        return self::firstWithPath(Employee::query(), ['image_path'], $path) !== null
            || self::firstWithPath(NewsItem::query(), ['main_image_path', 'main_image_path_si', 'main_image_path_ta'], $path) !== null
            || self::firstWithPath(NewsImage::query(), ['image_path'], $path) !== null
            || self::firstWithPath(Newsletter::query(), ['file_path', 'file_path_si', 'file_path_ta'], $path) !== null
            || self::firstWithPath(RtiDocument::query(), ['file_path', 'file_path_si', 'file_path_ta'], $path) !== null
            || self::firstWithPath(RtiRegulationDocument::query(), ['file_path'], $path) !== null
            || self::firstWithPath(Event::query(), ['image_path', 'image_path_si', 'image_path_ta'], $path) !== null
            || self::firstWithPath(HeroSlide::query(), ['image_path'], $path) !== null;
    }

    private static function isAdminMedia(string $path): bool
    {
        return self::firstWithPath(BoardMember::query(), ['image_path'], $path) !== null
            || self::firstWithPath(GovernmentAffiliation::query(), ['image_path'], $path) !== null;
    }

    /**
     * @param  Builder<Model>  $query
     * @param  list<string>  $columns
     */
    private static function firstWithPath(Builder $query, array $columns, string $path): ?Model
    {
        return $query->where(function (Builder $matches) use ($columns, $path): void {
            foreach ($columns as $column) {
                $matches->orWhere($column, $path);
            }
        })->first();
    }

    /**
     * @return list<string>
     */
    private static function careerPathFields(): array
    {
        $fields = [];

        foreach (Career::DOCUMENT_TYPES as $documentType) {
            foreach (Career::DOCUMENT_LOCALES as $locale) {
                $fields[] = $locale === 'en'
                    ? $documentType.'_file_path'
                    : $documentType.'_'.$locale.'_file_path';
            }
        }

        return $fields;
    }
}
