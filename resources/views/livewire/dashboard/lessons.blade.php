<div id="admin-lessons" class="submenu collapse @if(App\Http\Livewire\Dashboard\Overview::section_to_show() === 'lessons') show @endif" wire:ignore.self>
    <div class="layout-item">
        <div class="row justify-content-between">
            <div class="btn-group d-inline col">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Filter</button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#block-by-date" data-bs-toggle="collapse">Show by Date</a></li>
                    <li><a class="dropdown-item collapsed" href="#block-by-status" data-bs-toggle="collapse" >Show by Status</a></li>
                </ul>
            </div>
        </div>

        <x-form-alert tag="h6" alert="dashboard-alert-lessons" />
        <x-form-message tag="h6" message="dashboard-message-lessons" />

        <div id="block-by-date" class="collapse show" data-bs-parent="#admin-lessons">
            <h4 class="">Lessons By Date</h4>

            @foreach ( $lessons_by_date as $key => $date_block )
                <div class="by-date set set-{{ $key }} collapse @if( $this->set_by_date == $key )show @endif">
                    <div class="set-info">
                        <h6 class="month d-inline">{{ $date_block['timeslot'] }}</h6>
                        <span class="previous" wire:click="previousSetByDate({{ $key - 1 }})"></span>
                        <span class="next" wire:click="nextSetByDate({{ $key + 1 }})"></span>
                    </div>

                    <div class="accordion" id="accordionLessons-{{ $key }}">
                        @foreach ( $date_block['users'] as $user_id => $user )
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="lessons-heading{{ $user_id }}-{{ $key }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessons-collapse{{ $user_id }}-{{ $key }}" aria-expanded="true" aria-controls="lessons-collapse{{ $user_id }}-{{ $key }}">
                                        {{ $user['name'] }}
                                    </button>
                                </h2>
                                <div id="lessons-collapse{{ $user_id }}-{{ $key }}" class="accordion-collapse collapse" aria-labelledby="lessons-heading{{ $user_id }}-{{ $key }}">
                                    <div class="accordion-body">

                                        @foreach ( $user['items'] as $item )
                                            <div class="single row status-{{ $item['info']['status'] }}">
                                                <div class="d-none num col-1">{{ $item['i'] }}</div>
                                                <div class="date col-12 col-md-3">{{ date( 'd/m/Y', strtotime( $item['info']['timeslot'] ) ) }}</div>
                                                <div class="cost col-6 col-md-2">${{ $item['info']['cost'] }}</div>
                                                <div class="status col-6 col-md-3">{{ Illuminate\Support\Str::replace( '-', ' ', Illuminate\Support\Str::title( $item['info']['status'] ) ) }}</div>
                                                <div class="d-none icon col-1"><i class="fa-solid fa-ellipsis-vertical"></i></div>
                                            </div class="single">
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div id="block-by-status" class="collapse" data-bs-parent="#admin-lessons">
            <h4 class="">Lessons By Status</h4>

            @foreach ( $lessons_by_status as $key => $status_block )
                <div class="by-status set set-{{ $status_block['camel'] }}">
                    <div class="set-info">
                        <h5 class="status d-inline"></h5>
                        <span class="d-none previous" wire:click="previousSetByStatus({{ $key  }})"></span>
                        <span class="d-none next" wire:click="nextSetByStatus({{ $key  }})"></span>
                    </div>

                    <div class="accordion" id="accordionLessons-{{ $status_block['camel'] }}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="lessons-heading-{{ $status_block['camel']  }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessons-collapse-{{ $status_block['camel']  }}" aria-expanded="true" aria-controls="lessons-collapse-{{ $status_block['camel']  }}">
                                    {{ $status_block['name'] }}
                                </button>
                            </h2>
                        
                            <div id="lessons-collapse-{{ $status_block['camel'] }}" class="accordion-collapse collapse" aria-labelledby="lessons-heading-{{ $status_block['camel']  }}">
                                <div class="accordion-body">
                                    @foreach ( $status_block['users'] as $user_id => $user )
                                        <div class="user-block user-{{ $user_id }}">
                                            <h6 class="name">{{ $user['name'] }}</h6>

                                            @foreach ( $user['items'] as $item )
                                                <div class="single row status-{{ $status_block['slug'] }}">
                                                    <div class="date col-6 col-md-3">{{ date( 'd/m/Y', strtotime( $item['timeslot'] ) ) }}</div>
                                                    <div class="cost col-6 col-md-2">${{ $item['cost'] }}</div>
                                                    <div class="d-none icon col-1"><i class="fa-solid fa-ellipsis-vertical"></i></div>
                                                </div class="single">
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>