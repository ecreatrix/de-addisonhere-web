<div id="admin-calendar" class="bg-white p-4 rounded-md hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('calendar')) data-te-tab-active @endif role="tabpanel" aria-labelledby="admin-calendar-tab" data-te-tab-active>
    <div class="layout-item">
        <div class="mb-4 heading">
            <h4 class="pb-4">Calendar</h4>
            <div class="ms-4 compose-button create-lesson-button collapsed" data-bs-toggle="modal" data-bs-target="#create-lesson" aria-expanded="true" aria-controls="create-lesson"><i class="fa-solid fa-pencil"></i></div>
        </div>

        <x-form.alert tag="h6" alert="dashboard-alert-calendar" />
        <x-form.message tag="h6" message="dashboard-message-calendar" />

        @include( $calendarView )

        <x-toast id="calendarToast" items="{{ json_encode( $toasts ) }}" />

        <x-admin.calendar-compose :tutors="$tutors" :tutees="$tutees" />
    </div>
</div>
