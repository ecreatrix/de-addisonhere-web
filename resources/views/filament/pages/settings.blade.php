<x-filament-panels::page>
        <form wire:submit.prevent="settings" wire:loading.class="loading" enctype="multipart/form-data">
            @csrf
            <x-form.loading />
            <div class="mt-4 mb-3 flex">
                <h6 class="w-1/4">Calendar</h6>

                <div class="w-full md:w-1/4">
                	<div class="">
	                	<select data-te-select-init>
	                        <option value="MONDAY">Monday</option>
	                        <option value="TUESDAY">Tuesday</option>
	                        <option value="WEDNESDAY">Wednesday</option>
	                        <option value="THURSDAY">Thursday</option>
	                        <option value="FRIDAY">Friday</option>
	                        <option value="SATURDAY">Saturday</option>
	                       	<option value="SUNDAY">Sunday</option>

						</select>

						<label data-te-select-label-ref>Start of Week</label>
	                </div>

            		<button type="submit" class="btn-outline-pink">Update settings</button>
            </div>

        </form>
        <x-form.alert tag="h6" alert="dashboard-alert-settings" />
        <x-form.message tag="h6" message="dashboard-message-settings" />
</x-filament-panels::page>
