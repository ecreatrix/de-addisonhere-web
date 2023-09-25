<div id="admin-settings" class="bg-white p-4 rounded-md hidden @if(App\Livewire\Dashboard\Overview::section_to_show() === 'settings') show @endif">
    <div class="layout-item">
        <h4 class="pb-4">Settings</h4>

        <form wire:submit.prevent="settings" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form.loading />
            <div class="mt-4 mb-3 flex">
                <h6 class="col-3">Calendar</h6>

                <div class="col-12 col-md-9">
                        <select error_object="{{ $errors->__toString() }}" container_classes="col-12 col-md-6" id="weekStart" label="Start of Week" wire:model.defer="weekStart" :options="[
                        'MONDAY' => 'Monday',
                        'TUESDAY' => 'Tuesday',
                        'WEDNESDAY' => 'Wednesday',
                        'THURSDAY' => 'Thursday',
                        'FRIDAY' => 'Friday',
                        'SATURDAY' => 'Saturday',
                        'SUNDAY' => 'Sunday',
                        ]">
                    </select>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Update settings</button>
            </div>
        </form>
        <x-form.alert tag="h6" alert="dashboard-alert-settings" />
        <x-form.message tag="h6" message="dashboard-message-settings" />
    </div>
</div>
