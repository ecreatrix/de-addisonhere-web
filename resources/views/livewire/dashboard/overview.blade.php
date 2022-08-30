<div id="admin-overview" class="submenu dashboard collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'overview')) show @endif">
    <div class="layout-item">
        <h4>Home</h4>

        <h6>Welcome, {{ Illuminate\Support\Facades\Auth::user()->full_name(); }}!</h6>

        [Put in stats/general information]

        <x-form-alert tag="h6" alert="dashboard-alert-overview" />
        <x-form-message tag="h6" message="dashboard-message-overview" />
    </div>
</div>