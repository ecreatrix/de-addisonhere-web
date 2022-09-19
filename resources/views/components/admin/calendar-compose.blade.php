@props([
'tutees' => [],
'tutors' => [],
])

<div class="modal fade compose" id="create-lesson" tabindex="-1" aria-labelledby="createLessonLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createLessonLabel">Create a lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form wire:submit.prevent="createLesson" class="@if(session()->has('dashboard-message-calendar-create')) d-none @endif needs-validation" wire:loading.class="loading">
                    @csrf
                    <x-form-loading />

                    <x-larastrap::hidden error_object="{{ $errors->__toString() }}" container_classes="col-12 required my-2" id="calendarLessonID" label="ID" wire:model.defer="calendarLessonID"></x-larastrap::hidden>

                    <div class="has-validation form-floating required mb-2">
                        @if( $this->user->is_tutee() || $this->user->is_admin() )
                            <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarTutor" name="calendarTutor" label="Tutor" wire:model.defer="calendarTutor" :options="$tutors"></x-larastrap::select>
                        @elseif( $this->user->is_tutor() || $this->user->is_admin() )
                            <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarTutee" name="calendarTutee" label="Tutee" wire:model.defer="calendarTutee" :options="$tutees"></x-larastrap::select>
                        @endif
                    </div>

                    @if($this->user->is_admin())<x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarStatus" name="calendarStatus" label="Status" wire:model.defer="calendarStatus" :options="[
                        'request-pending' => 'Request Pending',
                        'booked' => 'Booked',
                        'no-payment' => 'No Payment',
                        'payment-pending' => 'Payment Pending',
                        'payment-received' => 'Payment Received',
                    ]"></x-larastrap::select>@endif

                    <x-larastrap::number error_object="{{ $errors->__toString() }}" container_classes="col-12 required my-2" id="calendarCost" label="Cost" wire:model.defer="calendarCost"></x-larastrap::number>

                    <x-larastrap::textarea error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-2" id="calendarBody" label="Message" wire:model.defer="calendarBody" rows="4"></x-larastrap::textarea>

                    <x-larastrap::datetime error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-2" id="calendarDatetime" label="When" wire:model.defer="calendarDatetime" rows="4"></x-larastrap::datetime>

                    <div class="buttons mt-4">
                        <button type="button" class="col-4 btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="col-4 btn btn-primary">{{ $this->composeButtonText }} Lesson</button>
                    </div>
                </form>

                <x-form-alert tag="h6" alert="dashboard-alert-calendar-create" />
                <x-form-message tag="h6" message="dashboard-message-calendar-create" />
            </div>

        </div>
    </div>
</div>
