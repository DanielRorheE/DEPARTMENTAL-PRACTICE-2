<?php

namespace App\Http\Controllers;

use App\Http\Requests\Equipment\StoreEquipmentRequest;
use App\Http\Requests\Equipment\UpdateEquipmentRequest;
use App\Models\Equipment;
use App\Services\EquipmentReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function __construct(private readonly EquipmentReportService $reportService)
    {
        //
    }

    /** List only the records owned by the signed-in administrator. */
    public function index(Request $request): View
    {
        $query = Equipment::where('user_id', auth()->id());

        // The optional search is deliberately applied after the ownership
        // condition so it can never reveal another user's record.
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('equipment_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $equipment = $query->latest()->paginate(10)->withQueryString();
        $summary = $this->reportService->summary(auth()->id());

        return view('equipment.index', compact('equipment', 'summary'));
    }

    public function create(): View
    {
        return view('equipment.create', [
            'categories' => Equipment::CATEGORIES,
            'statuses' => Equipment::AVAILABILITY_STATUSES,
        ]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Ownership is assigned here, never accepted from the request body.
        $data['user_id'] = auth()->id();

        Equipment::create($data);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment record added successfully.');
    }

    public function show(Equipment $equipment): View
    {
        $this->authorizeOwner($equipment);

        return view('equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment): View
    {
        $this->authorizeOwner($equipment);

        return view('equipment.edit', [
            'equipment' => $equipment,
            'categories' => Equipment::CATEGORIES,
            'statuses' => Equipment::AVAILABILITY_STATUSES,
        ]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $this->authorizeOwner($equipment);

        // The validated payload contains no user_id, so the owner stays intact.
        $equipment->update($request->validated());

        return redirect()->route('equipment.show', $equipment)
            ->with('success', 'Equipment record updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->authorizeOwner($equipment);

        $equipment->delete();

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment record deleted successfully.');
    }

    /** Prevent a user from guessing another owner's record ID. */
    private function authorizeOwner(Equipment $equipment): void
    {
        abort_unless($equipment->user_id === auth()->id(), 403, 'You do not own this equipment record.');
    }
}
