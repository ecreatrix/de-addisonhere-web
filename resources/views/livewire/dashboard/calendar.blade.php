<div id="admin-calendar" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'calendar') show @endif" wire:ignore.self>
    <div class="layout-item">
        <div class="mb-4 heading">
            <h4 class="">Calendar</h4>
            <div class="ms-4 compose-button create-lesson-button collapsed" data-bs-toggle="modal" data-bs-target="#create-lesson" aria-expanded="true" aria-controls="create-lesson" wire:click="formClear()"><i class="fa-solid fa-pencil"></i></div>
        </div>

        <x-form-alert tag="h6" alert="dashboard-alert-calendar" />
        <x-form-message tag="h6" message="dashboard-message-calendar" />

        @include( $calendarView )

        <x-toast id="calendarToast" items="{{ json_encode( $toasts ) }}" />
        
        <x-admin.calendar-compose :tutors="$tutors" :tutees="$tutees" />
    </div>
</div>

