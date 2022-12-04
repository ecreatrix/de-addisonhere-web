@props([
'tutees' => [],
'tutors' => [],
])

<div class="modal fade compose" id="create-lesson" tabindex="-1" aria-labelledby="createLessonLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header mb-0 pb-0">
                <h5 class="modal-title" id="createLessonLabel">@if( $this->calendarEventNew ) Create @else Update @endif a lesson</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body mt-0 pt-0">
                <div class="my-3">Status: <span class="event-status status-{{ $this->calendarEventStatus }}">{{ Str::replace( '-', ' ', Str::title( $this->calendarEventStatus ) ) }}</span></div>

                <form wire:submit.prevent="createLesson" class="@if(session()->has('dashboard-message-calendar-create')) d-none @endif needs-validation" wire:loading.class="loading">
                    @csrf
                    <x-form-loading />

                    <x-larastrap::hidden error_object="{{ $errors->__toString() }}" container_classes="col-12 required my-2" id="calendarEventID" label="ID" wire:model.defer="calendarEventID"></x-larastrap::hidden>
                    <div class="has-validation form-floating required mb-2">
                        @if( $this->user->is_tutee() || $this->user->is_admin() )
                            <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarTutorSelect" name="calendarTutorSelect" label="Tutor" value="{{ $this->calendarTutorSelect }}" wire:model.defer="calendarTutorSelect" :options="$tutors"></x-larastrap::select>
                        @elseif( $this->user->is_tutor() || $this->user->is_admin() )
                            <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarTuteeSelect" name="calendarTuteeSelect" label="Tutee" value="{{ $this->calendarTuteeSelect }}" wire:model.defer="calendarTuteeSelect" :options="$tutees"></x-larastrap::select>
                        @endif
                    </div>

                    @if($this->user->is_admin())<x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-12 required" id="calendarEventComposeStatus" name="calendarEventComposeStatus" label="Status" wire:model.defer="calendarEventComposeStatus" :options="[
                        'request-pending' => 'Request Pending',
                        'booked' => 'Booked',
                        'no-payment' => 'No Payment',
                        'payment-pending' => 'Payment Pending',
                        'payment-received' => 'Payment Received',
                    ]"></x-larastrap::select>@endif

                    <x-larastrap::number error_object="{{ $errors->__toString() }}" container_classes="col-12 required my-2" id="calendarEventComposeCost" label="Cost" wire:model.defer="calendarEventComposeCost"></x-larastrap::number>

                    <x-larastrap::textarea error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-2" id="calendarEventComposeBody" label="Message" wire:model.defer="calendarEventComposeBody" rows="4"></x-larastrap::textarea>

                    <x-larastrap::datetime error_object="{{ $errors->__toString() }}" container_classes="col-12 required mt-2" id="calendarEventComposeDatetime" label="When" wire:model.defer="calendarEventComposeDatetime" rows="4"></x-larastrap::datetime>

                    <div class="buttons mt-4">
                        <button type="button" class="col-4 btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="col-3 btn btn-tertiary fade @if( !$this->calendarEventNew && $this->calendarEventStatus === 'booked' ) show @endif" data-bs-dismiss="modal">
                            @if( $this->calendarEventApproved ) 
                                <span wire:click="statusRejectLesson()">Decline</span> 
                            @else 
                                <span wire:click="statusAcceptLesson()">Accept</span>
                            @endif
                        </button>
                        <button type="submit" class="col-4 btn btn-primary">@if( $this->calendarEventNew ) Create @else Update @endif Lesson</button>
                    </div>
                </form>

                <x-form-alert tag="h6" alert="dashboard-alert-calendar-create" />
                <x-form-message tag="h6" message="dashboard-message-calendar-create" />
            </div>

        </div>
    </div>
</div>
