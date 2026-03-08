<?php

namespace App\Http\Controllers;

use App\Models\TransportRoute;
use App\Models\Vehicle;
use App\Models\VehicleAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransportResourceController extends Controller
{
    public function vehicles(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.view');

        $vehicles = Vehicle::query()
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('vehicles', [
            'label' => 'Vehicles',
            'title' => 'Vehicle registry',
            'summary' => 'Create and manage the fleet records used by transport assignments, collections, and reporting.',
            'formTitle' => 'Add vehicle',
            'formDescription' => 'Every vehicle is stored under the current company with a unique plate and account number.',
            'formAction' => route('transport.vehicles.store'),
            'submitLabel' => 'Save Vehicle',
            'formFields' => [
                [
                    'name' => 'plate_number',
                    'label' => 'Plate Number',
                    'type' => 'text',
                    'placeholder' => 'KDA 123A',
                    'required' => true,
                ],
                [
                    'name' => 'account_number',
                    'label' => 'Account Number',
                    'type' => 'text',
                    'placeholder' => 'TRS-001',
                    'required' => true,
                ],
                [
                    'name' => 'category',
                    'label' => 'Category',
                    'type' => 'select',
                    'required' => true,
                    'options' => [
                        'PSV' => 'PSV',
                        'HCV' => 'HCV',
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
                        'MAINTENANCE' => 'Maintenance',
                    ],
                ],
                [
                    'name' => 'brand',
                    'label' => 'Brand',
                    'type' => 'text',
                    'placeholder' => 'Isuzu',
                ],
                [
                    'name' => 'model',
                    'label' => 'Model',
                    'type' => 'text',
                    'placeholder' => 'NQR',
                ],
                [
                    'name' => 'seat_count',
                    'label' => 'Seat Count',
                    'type' => 'number',
                    'min' => 1,
                    'max' => 120,
                    'placeholder' => '14',
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Operational notes, color, or service remarks.',
                ],
            ],
            'canSubmit' => true,
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $vehicles->count(),
                    'note' => 'Registered vehicles',
                ],
                [
                    'label' => 'Active',
                    'value' => (string) $vehicles->where('status', 'ACTIVE')->count(),
                    'note' => 'Available for assignments',
                ],
                [
                    'label' => 'Maintenance',
                    'value' => (string) $vehicles->where('status', 'MAINTENANCE')->count(),
                    'note' => 'Currently unavailable',
                ],
            ],
            'listTitle' => 'Saved vehicles',
            'listDescription' => 'The most recent fleet records for the current company.',
            'columns' => ['Plate', 'Account', 'Category', 'Status', 'Details'],
            'rows' => $vehicles
                ->map(fn (Vehicle $vehicle) => [
                    $vehicle->plate_number,
                    $vehicle->account_number,
                    $vehicle->category,
                    $vehicle->status,
                    trim(collect([$vehicle->brand, $vehicle->model])->filter()->implode(' ')) ?: 'No details',
                ])
                ->all(),
            'emptyMessage' => 'No vehicles have been added yet.',
        ]);
    }

    public function storeVehicle(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.manage');

        $validated = $request->validate([
            'plate_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'plate_number')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'account_number' => [
                'required',
                'string',
                'max:40',
                Rule::unique('vehicles', 'account_number')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'category' => ['required', Rule::in(['PSV', 'HCV'])],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE', 'MAINTENANCE'])],
            'brand' => ['nullable', 'string', 'max:60'],
            'model' => ['nullable', 'string', 'max:60'],
            'seat_count' => ['nullable', 'integer', 'min:1', 'max:120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        Vehicle::query()->create(array_merge($validated, ['company_id' => $companyId]));

        return redirect()
            ->route('transport.vehicles.index')
            ->with('status', 'Vehicle saved.');
    }

    public function routesIndex(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.view');

        $routes = TransportRoute::query()
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('routes', [
            'label' => 'Routes',
            'title' => 'Route register',
            'summary' => 'Maintain the transport routes used by assignments and later grouped in operational reporting.',
            'formTitle' => 'Add route',
            'formDescription' => 'Route codes are unique inside the current company and can be reused across many assignments.',
            'formAction' => route('transport.routes.store'),
            'submitLabel' => 'Save Route',
            'formFields' => [
                [
                    'name' => 'code',
                    'label' => 'Route Code',
                    'type' => 'text',
                    'placeholder' => 'R001',
                    'required' => true,
                ],
                [
                    'name' => 'name',
                    'label' => 'Route Name',
                    'type' => 'text',
                    'placeholder' => 'Town Shuttle',
                    'required' => true,
                ],
                [
                    'name' => 'origin',
                    'label' => 'Origin',
                    'type' => 'text',
                    'placeholder' => 'CBD',
                    'required' => true,
                ],
                [
                    'name' => 'destination',
                    'label' => 'Destination',
                    'type' => 'text',
                    'placeholder' => 'Westlands',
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
                        'INACTIVE' => 'Inactive',
                    ],
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Trip notes, via points, or usage guidance.',
                ],
            ],
            'canSubmit' => true,
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $routes->count(),
                    'note' => 'Registered routes',
                ],
                [
                    'label' => 'Active',
                    'value' => (string) $routes->where('status', 'ACTIVE')->count(),
                    'note' => 'Available for assignments',
                ],
                [
                    'label' => 'Inactive',
                    'value' => (string) $routes->where('status', 'INACTIVE')->count(),
                    'note' => 'Hidden from active planning',
                ],
            ],
            'listTitle' => 'Saved routes',
            'listDescription' => 'The most recent route definitions for the current company.',
            'columns' => ['Code', 'Name', 'Origin', 'Destination', 'Status'],
            'rows' => $routes
                ->map(fn (TransportRoute $route) => [
                    $route->code,
                    $route->name,
                    $route->origin,
                    $route->destination,
                    $route->status,
                ])
                ->all(),
            'emptyMessage' => 'No routes have been added yet.',
        ]);
    }

    public function storeRoute(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.manage');

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('transport_routes', 'code')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:120'],
            'origin' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(['ACTIVE', 'INACTIVE'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        TransportRoute::query()->create(array_merge($validated, ['company_id' => $companyId]));

        return redirect()
            ->route('transport.routes.index')
            ->with('status', 'Route saved.');
    }

    public function assignments(Request $request): View
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.view');

        $vehicles = Vehicle::query()
            ->where('company_id', $companyId)
            ->orderBy('plate_number')
            ->get();

        $routes = TransportRoute::query()
            ->where('company_id', $companyId)
            ->where('status', 'ACTIVE')
            ->orderBy('code')
            ->get();

        $assignments = VehicleAssignment::query()
            ->with(['vehicle', 'route'])
            ->where('company_id', $companyId)
            ->latest()
            ->get();

        return $this->renderResource('assignments', [
            'label' => 'Assignments',
            'title' => 'Vehicle assignments',
            'summary' => 'Capture the live operating assignment for a vehicle, including crew, route, target amount, and active window.',
            'formTitle' => 'Create assignment',
            'formDescription' => 'A vehicle cannot have more than one active assignment at the same time.',
            'formAction' => route('transport.assignments.store'),
            'submitLabel' => 'Save Assignment',
            'formFields' => [
                [
                    'name' => 'vehicle_id',
                    'label' => 'Vehicle',
                    'type' => 'select',
                    'required' => true,
                    'options' => $vehicles->mapWithKeys(fn (Vehicle $vehicle) => [$vehicle->id => $vehicle->plate_number.' / '.$vehicle->account_number])->all(),
                ],
                [
                    'name' => 'route_id',
                    'label' => 'Route',
                    'type' => 'select',
                    'options' => $routes->mapWithKeys(fn (TransportRoute $route) => [$route->id => $route->code.' / '.$route->name])->all(),
                    'placeholder' => 'No route selected',
                    'nullable' => true,
                ],
                [
                    'name' => 'driver_name',
                    'label' => 'Driver Name',
                    'type' => 'text',
                    'placeholder' => 'Main driver',
                    'required' => true,
                ],
                [
                    'name' => 'assistant_name',
                    'label' => 'Assistant Name',
                    'type' => 'text',
                    'placeholder' => 'Optional assistant',
                ],
                [
                    'name' => 'target_amount',
                    'label' => 'Daily Target',
                    'type' => 'number',
                    'step' => '0.01',
                    'min' => '0',
                    'placeholder' => '0.00',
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
                        'CANCELLED' => 'Cancelled',
                    ],
                ],
                [
                    'name' => 'starts_at',
                    'label' => 'Starts At',
                    'type' => 'datetime-local',
                    'required' => true,
                ],
                [
                    'name' => 'ends_at',
                    'label' => 'Ends At',
                    'type' => 'datetime-local',
                ],
                [
                    'name' => 'notes',
                    'label' => 'Notes',
                    'type' => 'textarea',
                    'rows' => 4,
                    'span' => 2,
                    'placeholder' => 'Shift notes or operational remarks.',
                ],
            ],
            'canSubmit' => $vehicles->isNotEmpty(),
            'disabledMessage' => 'Create at least one vehicle before adding assignments.',
            'stats' => [
                [
                    'label' => 'Total',
                    'value' => (string) $assignments->count(),
                    'note' => 'Saved assignments',
                ],
                [
                    'label' => 'Active',
                    'value' => (string) $assignments->where('status', 'ACTIVE')->count(),
                    'note' => 'Currently running',
                ],
                [
                    'label' => 'Closed',
                    'value' => (string) $assignments->where('status', 'CLOSED')->count(),
                    'note' => 'Completed windows',
                ],
            ],
            'listTitle' => 'Saved assignments',
            'listDescription' => 'The latest crew and target allocations for the current company.',
            'columns' => ['Vehicle', 'Crew', 'Route', 'Target', 'Window', 'Status'],
            'rows' => $assignments
                ->map(function (VehicleAssignment $assignment): array {
                    $crew = $assignment->driver_name;

                    if ($assignment->assistant_name) {
                        $crew .= ' / '.$assignment->assistant_name;
                    }

                    $window = $assignment->starts_at?->format('d M Y H:i') ?? 'Not set';

                    if ($assignment->ends_at) {
                        $window .= ' to '.$assignment->ends_at->format('d M Y H:i');
                    }

                    return [
                        $assignment->vehicle?->plate_number ?? 'Vehicle removed',
                        $crew,
                        $assignment->route ? $assignment->route->code.' / '.$assignment->route->name : 'No route',
                        $this->money((float) $assignment->target_amount),
                        $window,
                        $assignment->status,
                    ];
                })
                ->all(),
            'emptyMessage' => 'No assignments have been added yet.',
        ]);
    }

    public function storeAssignment(Request $request): RedirectResponse
    {
        $companyId = $this->companyId($request);
        $this->ensurePermission($request, 'transport.manage');

        $validated = $request->validate([
            'vehicle_id' => [
                'required',
                Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'route_id' => [
                'nullable',
                Rule::exists('transport_routes', 'id')->where(fn ($query) => $query->where('company_id', $companyId)),
            ],
            'driver_name' => ['required', 'string', 'max:120'],
            'assistant_name' => ['nullable', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'min:0'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', Rule::in(['ACTIVE', 'CLOSED', 'CANCELLED'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['status'] === 'ACTIVE') {
            $hasActiveAssignment = VehicleAssignment::query()
                ->where('company_id', $companyId)
                ->where('vehicle_id', $validated['vehicle_id'])
                ->where('status', 'ACTIVE')
                ->exists();

            if ($hasActiveAssignment) {
                throw ValidationException::withMessages([
                    'vehicle_id' => 'The selected vehicle already has an active assignment.',
                ]);
            }
        }

        VehicleAssignment::query()->create(array_merge($validated, ['company_id' => $companyId]));

        return redirect()
            ->route('transport.assignments.index')
            ->with('status', 'Assignment saved.');
    }

    /**
     * @param  array<string, mixed>  $page
     */
    private function renderResource(string $section, array $page): View
    {
        return view('modules.resource', array_merge(
            TransportModuleController::sharedViewData(),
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
