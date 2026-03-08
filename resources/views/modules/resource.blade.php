<x-app-layout>
    <div class="page-stack">
        @if (session('status'))
            <div class="status-banner">
                {{ session('status') }}
            </div>
        @endif

        <div class="workspace">
            @include('modules.sidebar')

            <div class="workspace-main page-stack">
                <section class="surface-card hero-card">
                    <p class="page-kicker text-muted">{{ $moduleLabel }} / {{ $page['label'] }}</p>
                    <h2 class="text-slate-950">{{ $page['title'] }}</h2>
                    <p class="mt-4 text-base text-slate-600">{{ $page['summary'] }}</p>
                </section>

                <section class="resource-layout">
                    <div class="surface-card detail-card">
                        <p class="page-kicker text-muted">Create Record</p>
                        <h3 class="detail-title mt-3 text-slate-950">{{ $page['formTitle'] }}</h3>
                        <p class="mt-3 text-sm text-slate-600">{{ $page['formDescription'] }}</p>

                        <form method="POST" action="{{ $page['formAction'] }}" class="form-grid mt-6">
                            @csrf

                            @foreach ($page['formFields'] as $field)
                                @php
                                    $fieldName = $field['name'];
                                    $fieldType = $field['type'] ?? 'text';
                                    $fieldValue = old($fieldName, $field['value'] ?? '');
                                    $fieldId = $moduleSlug . '-' . $fieldName;
                                    $spanTwo = ($field['span'] ?? 1) === 2;
                                @endphp

                                <div @class(['field-group', 'field-span-2' => $spanTwo])>
                                    <label for="{{ $fieldId }}" class="field-label">
                                        {{ $field['label'] }}
                                    </label>

                                    @if ($fieldType === 'textarea')
                                        <textarea
                                            id="{{ $fieldId }}"
                                            name="{{ $fieldName }}"
                                            class="field-textarea"
                                            rows="{{ $field['rows'] ?? 4 }}"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                        >{{ $fieldValue }}</textarea>
                                    @elseif ($fieldType === 'select')
                                        <select
                                            id="{{ $fieldId }}"
                                            name="{{ $fieldName }}"
                                            class="field-select"
                                            @if (($field['required'] ?? false) && !($field['nullable'] ?? false)) required @endif
                                        >
                                            @php
                                                $placeholder = $field['placeholder'] ?? 'Select an option';
                                            @endphp
                                            <option value="" @selected((string) $fieldValue === '')>
                                                {{ $placeholder }}
                                            </option>
                                            @foreach ($field['options'] as $optionValue => $optionLabel)
                                                <option value="{{ $optionValue }}" @selected((string) $fieldValue === (string) $optionValue)>
                                                    {{ $optionLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @else
                                        <input
                                            id="{{ $fieldId }}"
                                            name="{{ $fieldName }}"
                                            type="{{ $fieldType }}"
                                            value="{{ $fieldValue }}"
                                            class="field-input"
                                            placeholder="{{ $field['placeholder'] ?? '' }}"
                                            @if ($field['required'] ?? false) required @endif
                                            @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                                            @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                                            @if (isset($field['max'])) max="{{ $field['max'] }}" @endif
                                        >
                                    @endif

                                    @error($fieldName)
                                        <p class="field-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="field-span-2">
                                @if (! ($page['canSubmit'] ?? true))
                                    <p class="form-note">{{ $page['disabledMessage'] ?? 'Complete the required setup first.' }}</p>
                                @endif

                                <button type="submit" class="primary-action w-full sm:w-auto" @disabled(! ($page['canSubmit'] ?? true))>
                                    {{ $page['submitLabel'] }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="surface-card detail-card">
                        <p class="page-kicker text-muted">Saved Records</p>
                        <h3 class="detail-title mt-3 text-slate-950">{{ $page['listTitle'] }}</h3>
                        <p class="mt-3 text-sm text-slate-600">{{ $page['listDescription'] }}</p>

                        <div class="mini-stat-grid mt-6">
                            @foreach ($page['stats'] as $stat)
                                <div class="mini-stat">
                                    <p class="page-kicker text-muted">{{ $stat['label'] }}</p>
                                    <p class="mini-stat-value text-slate-950">{{ $stat['value'] }}</p>
                                    <p class="mini-stat-note">{{ $stat['note'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        @if (count($page['rows']) > 0)
                            <div class="table-wrap mt-6">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            @foreach ($page['columns'] as $column)
                                                <th>{{ $column }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($page['rows'] as $row)
                                            <tr>
                                                @foreach ($row as $cell)
                                                    <td>{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state mt-6">
                                {{ $page['emptyMessage'] }}
                            </div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
