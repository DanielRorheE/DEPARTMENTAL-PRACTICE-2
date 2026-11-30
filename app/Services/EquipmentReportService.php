<?php

namespace App\Services;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Centralises report filtering so the on-screen table and both exports are
 * produced from exactly the same saved records.
 */
class EquipmentReportService
{
    public const CATEGORIES = Equipment::CATEGORIES;

    public const STATUSES = Equipment::AVAILABILITY_STATUSES;

    public const TYPES = ['all', 'available', 'unavailable', 'category', 'price-list'];

    /**
     * Read query-string filters and discard unsupported values rather than
     * trusting arbitrary user input in the database query.
     *
     * @return array{report: string, category: string, availability: string}
     */
    public function filtersFrom(Request $request): array
    {
        $report = (string) $request->query('report', 'all');
        $category = (string) $request->query('category', '');
        $availability = (string) $request->query('availability', '');

        return [
            'report' => in_array($report, self::TYPES, true) ? $report : 'all',
            'category' => in_array($category, self::CATEGORIES, true) ? $category : '',
            'availability' => in_array($availability, self::STATUSES, true) ? $availability : '',
        ];
    }

    /**
     * Apply the selected report type and both optional filters together.
     * Each condition is additive (AND), which lets category + availability
     * narrow a report at the same time.
     *
     * @param  array{report: string, category: string, availability: string}  $filters
     */
    public function query(array $filters, int $userId): Builder
    {
        // Records are scoped to the signed-in administrator (the record owner).
        $query = Equipment::query()->where('user_id', $userId)->with('user');

        switch ($filters['report']) {
            case 'available':
                $query->where('availability_status', 'available');
                break;
            case 'unavailable':
                $query->where('availability_status', 'unavailable');
                break;
            case 'category':
                if ($filters['category'] !== '') {
                    $query->where('category', $filters['category']);
                }
                break;
            case 'price-list':
            case 'all':
            default:
                break;
        }

        if ($filters['category'] !== '' && $filters['report'] !== 'category') {
            $query->where('category', $filters['category']);
        }

        if ($filters['availability'] !== '') {
            $query->where('availability_status', $filters['availability']);
        }

        return $query->orderBy('category')->orderBy('equipment_name');
    }

    /**
     * @param  array{report: string, category: string, availability: string}  $filters
     */
    public function title(array $filters): string
    {
        return match ($filters['report']) {
            'available' => 'Available Equipment',
            'unavailable' => 'Unavailable Equipment',
            'category' => 'Equipment by Category',
            'price-list' => 'Equipment Price List',
            default => 'All Equipment',
        };
    }

    /**
     * @param  array{report: string, category: string, availability: string}  $filters
     * @return array<int, string>
     */
    public function headers(array $filters): array
    {
        // The price list requires these four columns; the description is kept
        // in the other reports so the saved specifications remain visible.
        return $filters['report'] === 'price-list'
            ? ['Equipment Name', 'Category', 'Unit Price', 'Availability Status']
            : ['Equipment Name', 'Category', 'Unit Price', 'Availability Status', 'Description'];
    }

    /**
     * Convert models into the exact row shape used by both exports.
     *
     * @param  Collection<int, Equipment>  $equipment
     * @param  array{report: string, category: string, availability: string}  $filters
     * @return array<int, array<string, mixed>>
     */
    public function rows(Collection $equipment, array $filters): array
    {
        return $equipment->map(function (Equipment $item) {
            return [
                'Equipment Name' => $item->equipment_name,
                'Category' => $item->category_label,
                'Unit Price' => (float) $item->unit_price,
                'Availability Status' => $item->availability_label,
                'Description' => $item->description,
            ];
        })->values()->all();
    }

    /**
     * Human-readable filter summary embedded in exported files.
     *
     * @param  array{report: string, category: string, availability: string}  $filters
     * @return array<string, string>
     */
    public function filterSummary(array $filters): array
    {
        $summary = ['Report' => $this->title($filters)];

        if ($filters['category'] !== '') {
            $summary['Category'] = ucfirst($filters['category']);
        }

        if ($filters['availability'] !== '') {
            $summary['Availability'] = ucfirst($filters['availability']);
        }

        return $summary;
    }

    /**
     * Counts used by the report overview cards.
     *
     * @return array{total: int, available: int, unavailable: int, categories: array<string, int>}
     */
    public function summary(int $userId): array
    {
        $base = Equipment::where('user_id', $userId);

        $categories = [];

        foreach (self::CATEGORIES as $category) {
            $categories[$category] = (clone $base)->where('category', $category)->count();
        }

        return [
            'total' => (clone $base)->count(),
            'available' => (clone $base)->where('availability_status', 'available')->count(),
            'unavailable' => (clone $base)->where('availability_status', 'unavailable')->count(),
            'categories' => $categories,
        ];
    }

    /**
     * Group the filtered rows for the "Equipment by Category" report view.
     *
     * @param  Collection<int, Equipment>  $equipment
     * @return Collection<string, Collection<int, Equipment>>
     */
    public function groupByCategory(Collection $equipment): Collection
    {
        return $equipment->groupBy('category');
    }
}
