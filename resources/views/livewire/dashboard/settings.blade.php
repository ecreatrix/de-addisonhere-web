<div id="admin-settings" class="bg-white p-4 rounded-md @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('settings')) show @else hidden @endif">
    <div class="layout-item">
        <h4 class="pb-4">Settings</h4>

        <form wire:submit.prevent="settings" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form.loading />
            <div class="mt-4 mb-3 flex">
                <h6 class="col-3">Calendar</h6>

                <div class="col-12 col-md-9">
                    <x-form.select provinces="true" wrapperClass="md:w-45/100 md:mx-3" :errors="$errors" :options="[
                        'Monday' => 'Monday',
                        'Tuesday' => 'Tuesday',
                        'Wednesday' => 'Wednesday',
                        'Thursday' => 'Thursday',
                        'Friday' => 'Friday',
                        'Saturday' => 'Saturday',
                        'Sunday' => 'Sunday',
                        ]"
                    />
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-lg btn-outline-secondary">Update settings</button>
            </div>
        </form>
        <x-form.alert tag="h6" alert="dashboard-alert-settings" />
        <x-form.message tag="h6" message="dashboard-settings-message" />
    </div>
</div>
