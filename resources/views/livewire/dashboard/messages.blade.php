<div id="admin-messages" class="collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'messages') show @endif">
    <div class="layout-item">
        <h4>Messages</h4>

        <div class="row">
            <div class="col-4 all-messages">
                @foreach($messages as $info)
                    <div id="button-{{ $info['parent']['message']->id }}" class="{{ $info['parent']['classes'] }}"  data-bs-toggle="collapse" data-bs-target="#detailed-{{ $info['parent']['message']->id }}" aria-expanded="true" aria-controls="detailed-{{ $info['parent']['message']->id }}">
                        <div class="row intro">
                            <div class="sender col">{{ $info['parent']['sender']->full_name() }}</div> 
                            <div class="date col">{{ $info['parent']['message']->created_at->format( 'M d, Y' ) }}</div>
                        </div>
                        <div class="subject">{{ \Illuminate\Support\Str::limit( $info['parent']['message']->subject, 40 ) }}</div> 
                        <div class="body">{{ \Illuminate\Support\Str::limit( $info['parent']['message']->body, 30 ) }}</div> 
                    </div>
                @endforeach
            </div>
            <div class="col detailed">
                @foreach($messages as $info)
                    <div id="detailed-{{ $info['parent']['message']->id }}" class="single collapse {{ $info['parent']['classes'] }}" data-bs-parent="#admin-messages">
                        <x-admin.message :info="$info['parent']"/>

                        @if(array_key_exists('children', $info))
                            <div class="children">@foreach($info['children'] as $child)
                                <x-admin.message :info="$child"/>
                            @endforeach</div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>