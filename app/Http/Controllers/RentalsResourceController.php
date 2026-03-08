<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalsResourceController extends Controller
{
    public function properties(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.view');

        $properties = Property::query()
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('properties', [
            'label' => 'Properties',
            'title' => 'Property registry',
            'summary' => 'Create and manage the property records used by units, leases, maintenance, and rental reporting.',
            'formTitle' => 'Add property',
            'formDescription' => 'Every property is stored under the current company with a unique property code.',
            'formAction' => route('rentals.properties.store'),
            'submitLabel' => 'Save Property',
            'formFields' => [
                [
                    'name' => 'code',
                    'label' => 'Property Code',
                    'type' => 'text',
                    'placeholder' => 'ALM-001',
                    'required' => true,
                ],
                [
                    'name' => 'name',
                    'label' => 'Property Name',
                    'type' => 'text',
                    'placeholder' => 'Skyline Court',
                    'required' => true,
                ],
                [
                    'name' => 'category',
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'value' => 'RESIDENTIAL',
                    'options' => [
                        'RESIDENTIAL' => 'Residential',
                        'COMMERCIAL' => 'Commercial',
                    ],
                ],
                [
                    'name' => 'status',
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => true,
                    'value' => 'ACTIVE',
                    'options' => [
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ],
                ],
                [
                    'name' => 'location',
                    'label' => 'Location',
                    'type' => 'text',
                    'placeholder' => 'Nairobi',
                    'required' => true,
                    'span' => 2,
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Notes about property usage, zoning, or manager allocation.',
                ],
            ],
            'canSubmit' => true,
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $properties->count(),
                    'note' => 'Registered properties',
                ],
                [
                    'label' => 'Active',
                    'value' => (string) $properties->where('status', 'ACTIVE')->count(),
                    'note' => 'Available in operations',
                ],
                [
                    'label' => 'Inactive',
                    'value' => (string) $properties->where('status', 'INACTIVE')->count(),
                    'note' => 'Hidden from new activity',
                ],
            ],
            'listTitle' => 'Saved properties',
            'listDescription' => 'The latest property records for the current company.',
            'columns' => ['Code', 'Name', 'Category', 'Location', 'Status'],
            'rows' => $properties
                ->map(fn (Property $property) => [
                    $property->code,
                    $property->name,
                    $property->category,
                    $property->location,
                    $property->status,
                ])
                ->all(),
            'emptyMessage' => 'No properties have been added yet.',
        ]);
    }

    public function storeProperty(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.manage');

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('properties', 'code')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['RESIDENTIAL', 'COMMERCIAL'])],
            'location' => ['required', 'string', 'max:160'],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Property::query()->create(array_merge($validated, ['company_id' => $companyId]));

        return redirect()
            ->route('rentals.properties.index')
            ->with('status', 'Property saved.');
    }

    public function units(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.view');

        $properties = Property::query()
            ->where('company_id', $companyId)
            ->where('status', 'ACTIVE')
            ->orderBy('name')
            ->get();

        $units = Unit::query()
            ->with('property')
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('units', [
            'label' => 'Units',
            'title' => 'Unit register',
            'summary' => 'Create and manage rentable spaces under each property, including their account numbers and occupancy state.',
            'formTitle' => 'Add unit',
            'formDescription' => 'Units are stored under a property and must have a unique account number inside the current company.',
            'formAction' => route('rentals.units.store'),
            'submitLabel' => 'Save Unit',
            'formFields' => [
                [
                    'name' => 'property_id',
                    'label' => 'Property',
                    'type' => 'select',
                    'required' => true,
                    'options' => $properties->mapWithKeys(fn (Property $property) => [$property->id => $property->code.' / '.$property->name])->all(),
                ],
                [
                    'name' => 'code',
                    'label' => 'Unit Code',
                    'type' => 'text',
                    'placeholder' => 'A1',
                    'required' => true,
                ],
                [
                    'name' => 'account_number',
                    'label' => 'Account Number',
                    'type' => 'text',
                    'placeholder' => 'RNT-001',
                    'required' => true,
                ],
                [
                    'name' => 'status',
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => true,
                    'value' => 'VACANT',
                    'options' => [
                        'VACANT' => 'Vacant',
                        'OCCUPIED' => 'Occupied',
                        'RESERVED' => 'Reserved',
                        'MAINTENANCE' => 'Maintenance',
                    ],
                ],
                [
                    'name' => 'monthly_rent',
                    'label' => 'Monthly Rent',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'required' => true,
                ],
                [
                    'name' => 'deposit_amount',
                    'label' => 'Deposit Amount',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'required' => true,
                    'value' => '0.00',
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Unit type, floor, or special billing notes.',
                ],
            ],
            'canSubmit' => $properties->isNotEmpty(),
            'disabledMessage' => 'Create at least one active property before adding units.',
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $units->count(),
                    'note' => 'Saved units',
                ],
                [
                    'label' => 'Occupied',
                    'value' => (string) $units->where('status', 'OCCUPIED')->count(),
                    'note' => 'Currently assigned',
                ],
                [
                    'label' => 'Vacant',
                    'value' => (string) $units->where('status', 'VACANT')->count(),
                    'note' => 'Available to lease',
                ],
            ],
            'listTitle' => 'Saved units',
            'listDescription' => 'The latest unit records for the current company.',
            'columns' => ['Property', 'Unit', 'Account', 'Rent', 'Status'],
            'rows' => $units
                ->map(fn (Unit $unit) => [
                    $unit->property?->name ?? 'Property removed',
                    $unit->code,
                    $unit->account_number,
                    $this->money((float) $unit->monthly_rent),
                    $unit->status,
                ])
                ->all(),
            'emptyMessage' => 'No units have been added yet.',
        ]);
    }

    public function storeUnit(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.manage');

        $validated = $request->validate([
            'property_id' => [
                'required',
                Rule::exists('properties', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('units', 'code')->where(fn ($query) => $query->where('property_id', $request->input('property_id'))),
            ],
            'account_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('units', 'account_number')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['VACANT', 'OCCUPIED', 'RESERVED', 'MAINTENANCE'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Unit::query()->create(array_merge($validated, ['company_id' => $companyId]));

        return redirect()
            ->route('rentals.units.index')
            ->with('status', 'Unit saved.');
    }

    public function leases(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.view');

        $properties = Property::query()
            ->where('company_id', $companyId)
            ->where('status', 'ACTIVE')
            ->orderBy('name')
            ->get();

        $units = Unit::query()
            ->with('property')
            ->where('company_id', $companyId)
            ->orderBy('code')
            ->get();

        $leases = Lease::query()
            ->with(['property', 'unit'])
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('leases', [
            'label' => 'Leases',
            'title' => 'Lease register',
            'summary' => 'Create and manage tenancy records that control due-day, rent value, and active occupancy for each unit.',
            'formTitle' => 'Add lease',
            'formDescription' => 'A unit cannot have more than one active lease. Active leases update the unit status to occupied.',
            'formAction' => route('rentals.leases.store'),
            'submitLabel' => 'Save Lease',
            'formFields' => [
                [
                    'name' => 'property_id',
                    'label' => 'Property',
                    'type' => 'select',
                    'required' => true,
                    'options' => $properties->mapWithKeys(fn (Property $property) => [$property->id => $property->code.' / '.$property->name])->all(),
                ],
                [
                    'name' => 'unit_id',
                    'label' => 'Unit',
                    'type' => 'select',
                    'required' => true,
                    'options' => $units->mapWithKeys(fn (Unit $unit) => [$unit->id => ($unit->property?->code ?? 'N/A').' / '.$unit->code])->all(),
                ],
                [
                    'name' => 'occupant_name',
                    'label' => 'Occupant Name',
                    'type' => 'text',
                    'placeholder' => 'Tenant name',
                    'required' => true,
                ],
                [
                    'name' => 'occupant_phone',
                    'label' => 'Occupant Phone',
                    'type' => 'text',
                    'placeholder' => '+2547...',
                ],
                [
                    'name' => 'start_date',
                    'label' => 'Start Date',
                    'type' => 'date',
                    'required' => true,
                ],
                [
                    'name' => 'end_date',
                    'label' => 'End Date',
                    'type' => 'date',
                ],
                [
                    'name' => 'due_day',
                    'label' => 'Due Day',
                    'type' => 'number',
                    'min' => '1',
                    'max' => '31',
                    'placeholder' => '5',
                    'required' => true,
                ],
                [
                    'name' => 'status',
                    'label' => 'Status',
                    'type' => 'select',
                    'required' => true,
                    'value' => 'ACTIVE',
                    'options' => [
                        'ACTIVE' => 'Active',
                        'CLOSED' => 'Closed',
                        'NOTICE' => 'Notice',
                    ],
                ],
                [
                    'name' => 'rent_amount',
                    'label' => 'Rent Amount',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'required' => true,
                ],
                [
                    'name' => 'deposit_amount',
                    'label' => 'Deposit Amount',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
                    'required' => true,
                    'value' => '0.00',
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Lease notes, notice period, or payment remarks.',
                ],
            ],
            'canSubmit' => $properties->isNotEmpty() && $units->isNotEmpty(),
            'disabledMessage' => 'Create at least one property and one unit before adding leases.',
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $leases->count(),
                    'note' => 'Saved leases',
                ],
                [
                    'label' => 'Active',
                    'value' => (string) $leases->where('status', 'ACTIVE')->count(),
                    'note' => 'Currently billable',
                ],
                [
                    'label' => 'Notice',
                    'value' => (string) $leases->where('status', 'NOTICE')->count(),
                    'note' => 'Pending move-out',
                ],
            ],
            'listTitle' => 'Saved leases',
            'listDescription' => 'The latest tenancy records for the current company.',
            'columns' => ['Occupant', 'Property', 'Unit', 'Rent', 'Due Day', 'Status'],
            'rows' => $leases
                ->map(fn (Lease $lease) => [
                    $lease->occupant_name,
                    $lease->property?->name ?? 'Property removed',
                    $lease->unit?->code ?? 'Unit removed',
                    $this->money((float) $lease->rent_amount),
                    (string) $lease->due_day,
                    $lease->status,
                ])
                ->all(),
            'emptyMessage' => 'No leases have been added yet.',
        ]);
    }

    public function storeLease(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'rentals.manage');

        $validated = $request->validate([
            'property_id' => [
                'required',
                Rule::exists('properties', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'unit_id' => [
                'required',
                Rule::exists('units', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'occupant_name' => ['required', 'string', 'max:150'],
            'occupant_phone' => ['nullable', 'string', 'max:40'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'due_day' => ['required', 'integer', 'min:1', 'max:31'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'deposit_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['ACTIVE', 'CLOSED', 'NOTICE'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $unit = Unit::query()
            ->where('company_id', $companyId)
            ->whereKey($validated['unit_id'])
            ->firstOrFail();

        if ((int) $unit->property_id !== (int) $validated['property_id']) {
            throw ValidationException::withMessages([
                'unit_id' => 'The selected unit does not belong to the selected property.',
            ]);
        }

        if ($validated['status'] === 'ACTIVE') {
            $hasActiveLease = Lease::query()
                ->where('company_id', $companyId)
                ->where('unit_id', $validated['unit_id'])
                ->where('status', 'ACTIVE')
                ->exists();

            if ($hasActiveLease) {
                throw ValidationException::withMessages([
                    'unit_id' => 'The selected unit already has an active lease.',
                ]);
            }
        }

        Lease::query()->create(array_merge($validated, ['company_id' => $companyId]));

        if ($validated['status'] === 'ACTIVE') {
            $unit->update(['status' => 'OCCUPIED']);
        }

        return redirect()
            ->route('rentals.leases.index')
            ->with('status', 'Lease saved.');
    }

    /**
     * @param  array<string, mixed>  $page
     */
    private function renderResource(string $section, array $page): View
    {
        return view('modules.resource', array_merge(
            RentalsModuleController::sharedViewData(),
            [
                'currentSection' => $section,
                'page' => $page,
            ],
        ));
    }

    private function companyId(Request $request): int
    {
        return (int) $request->user()->company_id;
    }

    private function ensurePermission(Request $request, string $permission): void
    {
        abort_unless($request->user()?->can($permission), 403);
    }

    private function money(float $amount): string
    {
        return number_format($amount, 2);
    }
}
