<div id="admin-calendar" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'calendar') show @endif" wire:ignore.self>
    <div class="layout-item">
        <h4>Calendar</h4>
        <x-form-alert tag="h6" alert="dashboard-alert-calendar" />
        <x-form-message tag="h6" message="dashboard-message-calendar" />

        @include( $calendarView )

        <x-toast id="calendarToast"  test="{{ json_encode(['s']) }}" items="{{ json_encode( $toasts ) }}"/>
    </div>
</div>
