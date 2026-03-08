<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class RentalsModuleController extends Controller
{
    public const MODULE_LABEL = 'Rentals';

    public const MODULE_INTRO = 'Property control, lease workflow, occupancy visibility, and rental reporting.';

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
            'moduleKey' => 'RENTALS',
            'moduleSlug' => 'rentals',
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
            'overview' => route('rentals.dashboard'),
            'properties' => route('rentals.properties.index'),
            'units' => route('rentals.units.index'),
            'occupants' => route('rentals.section', ['section' => 'occupants']),
            'leases' => route('rentals.leases.index'),
            'payments' => route('rentals.section', ['section' => 'payments']),
            'occupancy' => route('rentals.section', ['section' => 'occupancy']),
            'reports' => route('rentals.section', ['section' => 'reports']),
            'maintenance' => route('rentals.section', ['section' => 'maintenance']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function dashboardData(): array
    {
        return [
            'title' => 'Rental operations at a glance',
            'summary' => 'This dashboard is the rentals control point. Use it to move into property setup, unit billing structure, lease control, rent tracking, occupancy, and property maintenance.',
            'focus' => [
                'Register properties and units first so leases attach to real rentable spaces.',
                'Use live lease records to keep occupancy and due-day logic consistent.',
                'Payments and reports will now build on these saved property records.',
            ],
            'metrics' => [
                [
                    'label' => 'Properties',
                    'value' => 'Live',
                    'note' => 'Property records can now be created and listed.',
                ],
                [
                    'label' => 'Units',
                    'value' => 'Live',
                    'note' => 'Units are now stored under a property and account number.',
                ],
                [
                    'label' => 'Leases',
                    'value' => 'Live',
                    'note' => 'Lease records persist and update unit occupancy.',
                ],
                [
                    'label' => 'Collections',
                    'value' => 'Next',
                    'note' => 'Rent payment posting is the next rental build step.',
                ],
            ],
            'quickLinks' => [
                [
                    'section' => 'properties',
                    'title' => 'Properties',
                    'body' => 'Register sites, locations, categories, and active status.',
                ],
                [
                    'section' => 'units',
                    'title' => 'Units',
                    'body' => 'Create rentable spaces, account numbers, and rental values.',
                ],
                [
                    'section' => 'leases',
                    'title' => 'Leases',
                    'body' => 'Control tenancy terms, due dates, and occupancy.',
                ],
                [
                    'section' => 'payments',
                    'title' => 'Payments',
                    'body' => 'Rent posting remains queued for the next phase.',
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
                'title' => 'Rentals workspace',
                'summary' => 'The rentals module covers property setup, unit management, lease control, occupant history, payment posting, and monthly rental reporting.',
                'highlights' => [
                    'Company-scoped property records',
                    'Lease-driven occupancy logic',
                    'Reminder-ready rent cycle design',
                ],
                'panels' => [
                    [
                        'title' => 'Primary build track',
                        'body' => 'Start with properties, units, occupants, and leases. Those records drive account matching, occupancy state, and monthly billing behavior.',
                    ],
                    [
                        'title' => 'Operational rule',
                        'body' => 'Payments are posted against unit accounts, matched to the active billing period, and evaluated as UNDERPAID, CLEARED, or OVERPAID.',
                    ],
                ],
            ],
            'properties' => [
                'label' => 'Properties',
                'title' => 'Property registry',
                'summary' => 'Manage residential and commercial properties, assign managers, and establish the base record used by all units and leases.',
                'highlights' => [
                    'Unique property code per company',
                    'Manager assignment support',
                    'Commercial and residential categories',
                ],
                'panels' => [
                    [
                        'title' => 'Planned data fields',
                        'body' => 'Property code, name, category, location, description, and active/inactive status with future public listing support.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'The property register is now a live page with database-backed creation and listing.',
                    ],
                ],
            ],
            'units' => [
                'label' => 'Units',
                'title' => 'Unit management',
                'summary' => 'Units define the actual billable spaces under a property, including rent amount, deposit, account number, and occupancy status.',
                'highlights' => [
                    'Unique unit code per property',
                    'Generated unit account numbers',
                    'Vacant, occupied, reserved, maintenance states',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Every unit is the anchor for rent collection, active lease matching, and occupancy reporting.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'The units register is now a live page with database-backed creation and listing.',
                    ],
                ],
            ],
            'occupants' => [
                'label' => 'Occupants',
                'title' => 'Occupant records',
                'summary' => 'Store active, former, and restricted occupant profiles with contact and emergency details for lease and payment references.',
                'highlights' => [
                    'Active and historical occupant state',
                    'Contact and ID records',
                    'Payment and lease linkage',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Occupants are currently captured directly on leases so rental workflows can already move forward.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section remains a placeholder until the dedicated occupants register is introduced.',
                    ],
                ],
            ],
            'leases' => [
                'label' => 'Leases',
                'title' => 'Lease control',
                'summary' => 'Leases connect an occupant to a unit and define rent amount, deposit, due day, period frequency, and the active occupancy state.',
                'highlights' => [
                    'One active lease per unit',
                    'Due day control',
                    'Deposit and term management',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Lease status directly controls whether a unit is OCCUPIED or VACANT and determines the open billing period for payment application.',
                    ],
                    [
                        'title' => 'Current state',
                        'body' => 'Leases now persist as live records and active leases update the linked unit occupancy.',
                    ],
                ],
            ],
            'payments' => [
                'label' => 'Payments',
                'title' => 'Rent collection',
                'summary' => 'Rent payments are matched by unit account number, applied to the appropriate billing period, and preserved as immutable financial records.',
                'highlights' => [
                    'Callback-based payment posting',
                    'Billing period matching',
                    'Due reminder hooks',
                ],
                'panels' => [
                    [
                        'title' => 'Workflow',
                        'body' => 'Occupant pays, callback arrives, the system matches the unit, posts the payment, recalculates the balance, and queues reminders or confirmations.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will become the rent payments ledger and billing-period reconciliation area.',
                    ],
                ],
            ],
            'occupancy' => [
                'label' => 'Occupancy',
                'title' => 'Occupancy history',
                'summary' => 'Track who occupied a unit, when they moved in or out, and preserve historical transitions for audits and management decisions.',
                'highlights' => [
                    'Move-in and move-out history',
                    'Lease-linked transitions',
                    'Vacancy visibility',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Occupancy state is already driven by the live lease records being stored under the rentals module.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will become the occupancy timeline and historical reporting layer.',
                    ],
                ],
            ],
            'reports' => [
                'label' => 'Reports',
                'title' => 'Rental reports',
                'summary' => 'Monthly reporting will group rental outcomes by property, unit, billing period, and outstanding balances without mutating the underlying payment history.',
                'highlights' => [
                    'Property-level collection view',
                    'Unit-level status visibility',
                    'Balance and arrears review',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Reports close the operational loop by turning lease and payment activity into occupancy and revenue visibility.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will become the monthly rental report and export area.',
                    ],
                ],
            ],
            'maintenance' => [
                'label' => 'Maintenance',
                'title' => 'Property maintenance',
                'summary' => 'Rental-side maintenance will connect into the shared maintenance task system with property and optional unit linkage plus actual cost tracking.',
                'highlights' => [
                    'Property and unit task linkage',
                    'Estimated vs actual spend',
                    'Shared maintenance workflow',
                ],
                'panels' => [
                    [
                        'title' => 'Use in operations',
                        'body' => 'Maintenance records later feed property condition tracking and cost analysis alongside occupancy and collection performance.',
                    ],
                    [
                        'title' => 'Next implementation',
                        'body' => 'This section will connect to the shared maintenance task workflow with rentals validation rules.',
                    ],
                ],
            ],
        ];
    }
}
