<div id="admin-overview" class="bg-white p-4 rounded-md @if(App\Livewire\Dashboard\Overview::section_to_show() !== 'overview')collapse @endif">
    <div class="layout-item">
        <h4 class="pb-4">Home</h4>

        <h6 class="pb-3">Welcome, {{ Illuminate\Support\Facades\Auth::user()->full_name(); }}!</h6>

        [Put in stats/general information]

        <x-form.alert tag="h6" alert="dashboard-alert-overview" />
        <x-form.message tag="h6" message="dashboard-message-overview" />
    </div>
</div>
