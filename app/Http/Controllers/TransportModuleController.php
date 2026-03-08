<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TransportModuleController extends Controller
{
    public const MODULE_LABEL = 'Transport';

    public const MODULE_INTRO = 'Fleet control, crew allocation, daily collections, and transport reporting.';

    public function dashboard(): View
    {
        return view('modules.dashboard', array_merge(
            self::sharedViewData(),
            [
                'currentSection' => 'overview',
                'dashboard' => $this->dashboardData(),
            ],
        ));
    }

    public function show(string $section): View
    {
        $sections = self::sections();
        $current = $sections[$section] ?? null;

        abort_if($current === null, 404);

        return view('modules.section', array_merge(
            self::sharedViewData(),
            [
                'currentSection' => $section,
                'page' => $current,
            ],
        ));
    }

    /**
     * @return array<string, mixed>
     */
    public static function sharedViewData(): array
    {
        return [
            'moduleKey' => 'TRANSPORT',
            'moduleSlug' => 'transport',
            'moduleLabel' => self::MODULE_LABEL,
            'moduleIntro' => self::MODULE_INTRO,
            'sections' => self::sections(),
            'sectionLinks' => self::sectionLinks(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function sectionLinks(): array
    {
        return [
            'overview' => route('transport.dashboard'),
            'vehicles' => route('transport.vehicles.index'),
            'routes' => route('transport.routes.index'),
            'drivers' => route('transport.section', ['section' => 'drivers']),
            'assistants' => route('transport.section', ['section' => 'assistants']),
            'assignments' => route('transport.assignments.index'),
            'payments' => route('transport.section', ['section' => 'payments']),
            'reports' => route('transport.section', ['section' => 'reports']),
            'maintenance' => route('transport.section', ['section' => 'maintenance']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(): array
    {
        return [
            'title' => 'Transport operations at a glance',
            'summary' => 'This dashboard is the transport control point. Use it to move into vehicle setup, route planning, crew allocation, collections, reports, and maintenance.',
            'focus' => [
                'Register vehicles and routes first so assignments are grounded in real records.',
                'Use assignments to capture the operating window and target for each vehicle.',
                'Collections and reports will use these live records as their source of truth.',
            ],
            'metrics' => [
                [
                    'label' => 'Vehicles',
                    'value' => 'Live',
                    'note' => 'Vehicle records can now be created and listed.',
                ],
                [
                    'label' => 'Routes',
                    'value' => 'Live',
                    'note' => 'Route setup is active and company-scoped.',
                ],
                [
                    'label' => 'Assignments',
                    'value' => 'Live',
                    'note' => 'Assignments now persist for the selected vehicle.',
                ],
                [
                    'label' => 'Collections',
                    'value' => 'Next',
                    'note' => 'Payment posting is the next transport build step.',
                ],
            ],
            'quickLinks' => [
                [
                    'section' => 'vehicles',
                    'title' => 'Vehicles',
                    'body' => 'Register the fleet, unique plates, and collection account numbers.',
                ],
                [
                    'section' => 'routes',
                    'title' => 'Routes',
                    'body' => 'Create the route catalog used by active assignments.',
                ],
                [
                    'section' => 'assignments',
                    'title' => 'Assignments',
                    'body' => 'Tie vehicles to crew, time windows, targets, and routes.',
                ],
                [
                    'section' => 'payments',
                    'title' => 'Payments',
                    'body' => 'Payment tracking remains queued for the next phase.',
                ],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function sections(): array
    {
        return [
            'overview' => [
                'label' => 'Overview',
                'title' => 'Transport workspace',
                'summary' => 'The transport module covers master data, daily assignments, collection tracking, payment reconciliation, and monthly reporting for PSV and HCV operations.',
                'highlights' => [
                    'Company-scoped transport records',
                    'Daily target and balance workflow',
                    'Reminder-ready payment design',
                ],
                'panels' => [
                    [
                        'title' => 'Primary build track',
                        'body' => 'Start with vehicles, routes, drivers, assistants, and assignments. Those are the operating foundation for payment posting and reporting.',
                    ],
                    [
                        'title' => 'Operational rule',
                        'body' => 'Payments are posted against vehicle accounts, then evaluated as UNDERPAID, CLEARED, or OVERPAID against the active assignment target.',
                    ],
                ],
            ],
            'vehicles' => [
                'label' => 'Vehicles',
                'title' => 'Vehicle registry',
                'summary' => 'Manage PSV and HCV units, unique plates, generated collection accounts, category, and maintenance-ready metadata.',
                'highlights' => [
                    'Unique plate per company',
                    'Generated vehicle account numbers',
                    'Status: active, inactive, maintenance',
                ],
                'panels' => [
                    [
                        'title' => 'Planned data fields',
                        'body' => 'Plate number, account number, category, brand, model, seat count, make year, engine and chassis details, and operational notes.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'The vehicle registry is now a live page with database-backed creation and listing.',
                    ],
                ],
            ],
            'routes' => [
                'label' => 'Routes',
                'title' => 'Route management',
                'summary' => 'Define route codes, origin/destination, via points, expected trip count, and route availability for PSV operations.',
                'highlights' => [
                    'Unique route code per company',
                    'Trip expectation tracking',
                    'PSV assignment linkage',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Routes feed daily assignment planning and later become report dimensions for vehicle performance and collection review.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'The route register is now a live page with database-backed creation and listing.',
                    ],
                ],
            ],
            'drivers' => [
                'label' => 'Drivers',
                'title' => 'Driver roster',
                'summary' => 'Store the active driver pool with license, contact, emergency, and experience records so assignments can be validated and audited.',
                'highlights' => [
                    'Shared PSV and HCV pool',
                    'License and expiry tracking',
                    'Contact and emergency details',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Drivers will later be promoted from free-text assignment fields into a dedicated master register.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section remains a placeholder until the dedicated driver table is introduced.',
                    ],
                ],
            ],
            'assistants' => [
                'label' => 'Assistants',
                'title' => 'Assistant roster',
                'summary' => 'Manage conductors, turn-boys, and other assistant roles used alongside transport assignments.',
                'highlights' => [
                    'Role type tracking',
                    'Contact and identity details',
                    'Assignment support records',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Assistants are currently captured directly on assignments so transport workflows can already move forward.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section remains a placeholder until the dedicated assistants register is introduced.',
                    ],
                ],
            ],
            'assignments' => [
                'label' => 'Assignments',
                'title' => 'Vehicle assignments',
                'summary' => 'Assignments connect a vehicle to a driver, optional assistant, route, time window, and target amount. They are the control point for daily transport operations.',
                'highlights' => [
                    'No duplicate active assignment per vehicle',
                    'Daily PSV target support',
                    'Time-bounded activity windows',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Payment status is evaluated against the active assignment target. This is the core rule behind reminder eligibility.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'Assignments now persist as live records and block duplicate active assignments for the same vehicle.',
                    ],
                ],
            ],
            'payments' => [
                'label' => 'Payments',
                'title' => 'Transport collections',
                'summary' => 'Payments come in against the vehicle account, are stored immutably, and then evaluated against the active daily assignment target.',
                'highlights' => [
                    'Idempotent callback posting',
                    'Underpaid, cleared, overpaid states',
                    'Reminder and confirmation hooks',
                ],
                'panels' => [
                    [
                        'title' => 'Workflow',
                        'body' => 'Driver pays, callback arrives, payment is stored, balance is computed, and reminder jobs become eligible for uncleared amounts.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will become the transport payments ledger, callback queue, and daily summary entry point.',
                    ],
                ],
            ],
            'reports' => [
                'label' => 'Reports',
                'title' => 'Transport reports',
                'summary' => 'Monthly reporting will group collections and performance by vehicle, date, and driver while preserving immutable finance records.',
                'highlights' => [
                    'Vehicle performance by date',
                    'Driver-linked summaries',
                    'Month-end operational review',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Reporting closes the loop between assignments, payments, and follow-up decisions for fleet performance.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will become the transport monthly report and export surface.',
                    ],
                ],
            ],
            'maintenance' => [
                'label' => 'Maintenance',
                'title' => 'Transport maintenance',
                'summary' => 'Transport maintenance will feed the shared maintenance task system using vehicle-linked work orders and actual cost tracking.',
                'highlights' => [
                    'Vehicle-bound maintenance tasks',
                    'Estimated vs actual cost',
                    'Shared reporting path',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Maintenance status and cost are later used in operational and financial analysis for fleet reliability.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will connect to the shared maintenance module with transport-specific validation.',
                    ],
                ],
            ],
        ];
    }
}
