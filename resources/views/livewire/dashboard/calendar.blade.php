<div id="admin-calendar" class="collapse   @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'calendar')) show @endif">
    <div class="layout-item">
        <h4>Calendar</h4>
        <x-form-alert tag="h6" alert="alert-calendar" />
        <x-form-message tag="h6" message="message-calendar" />

        @include( $calendarView )

        <x-toast id="calendarToast"  test="{{ json_encode(['s']) }}" items="{{ json_encode( $toasts ) }}"/>
    </div>
</div>
