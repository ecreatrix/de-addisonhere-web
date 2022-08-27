<div id="admin-settings" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'settings')) show @endif">
    <div class="layout-item">
        <h4>Settings</h4>

        <form wire:submit.prevent="settings" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form-loading />
            <div class="mt-4 mb-3 row"> 
                <h6 class="col-3">Calendar</h6>

                <div class="col-9">
                        <x-larastrap::select error_object="{{ $errors->__toString() }}" container_classes="col-6" id="weekStart" label="Start of Week" wire:model.defer="weekStart" :options="[
                        'MONDAY' => 'Monday',
                        'TUESDAY' => 'Tuesday',
                        'WEDNESDAY' => 'Wednesday',
                        'THURSDAY' => 'Thursday',
                        'FRIDAY' => 'Friday',
                        'SATURDAY' => 'Saturday',
                        'SUNDAY' => 'Sunday',
                        ]">
                    </x-larastrap::select>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Update settings</button>
                <x-form-alert tag="h3" />
            </div>
        </form>
        <x-form-alert tag="h6" alert="alert-settings" />
        <x-form-message tag="h6" message="message-settings" />
    </div>
</div>
