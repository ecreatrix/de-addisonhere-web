<div id="admin-lessons" class="bg-white p-4 rounded-md hidden opacity-100 transition-opacity duration-150 ease-linear data-[te-tab-active]:block" @if(App\Livewire\Dashboard\Sidebar::checkActiveSection('lessons')) data-te-tab-active @endif role="tabpanel" aria-labelledby="admin-lessons-tab">
    <div class="layout-item" wire:loading.class="updating">
        <div class="flex justify-content-between">
            <div class="btn-group d-inline col">
                <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Filter</button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item collapsed" href="#block-by-date" data-bs-toggle="collapse">Show by Date</a></li>
                    <li><a class="dropdown-item collapsed show" href="#block-by-status" data-bs-toggle="collapse" >Show by Status</a></li>
                </ul>
            </div>
        </div>

        <x-form.alert tag="h6" alert="dashboard-alert-lessons" />
        <x-form.message tag="h6" message="dashboard-message-lessons" />

        <div id="block-by-date" class="bg-white p-4 rounded-md @if( $lessonUpdateStatus === [] ) show @endif" data-bs-parent="#admin-lessons">
            <h4 class="pb-4">Lessons By Date</h4>
            @foreach ( $lessons_by_date as $key => $date_block )
                <div class="by-date set set-{{ $key }} collapse @if( $this->set_by_date == $key )show @endif">
                    <div class="set-info">
                        <h6 class="month d-inline">{{ $date_block['timeslot'] }}</h6>
                        <span class="previous" wire:click="previousSetByDate({{ $key - 1 }})"></span>
                        <span class="next" wire:click="nextSetByDate({{ $key + 1 }})"></span>
                    </div>

                    <div class="accordion" id="accordionLessons-{{ $key }}">
                       <div class="lesson-processing"><div class="spinner-gflex" role="status"><span class="visually-hidden">Loading...</span></div></div>
                        @foreach ( $date_block['users'] as $user_id => $user )
                            <div class="accordion-item user-{{ $user_id }}">
                                <h2 class="accordion-header" id="lessons-heading{{ $user_id }}-{{ $key }}" wire:click="selectedByDate({{ $user_id }})">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessons-collapse{{ $user_id }}-{{ $key }}" aria-expanded="true" aria-controls="lessons-collapse{{ $user_id }}-{{ $key }}">
                                        {{ $user['name'] }}
                                    </button>
                                </h2>

                                <div id="lessons-collapse{{ $user_id }}-{{ $key }}" class="accordion-collapse collapse @if( in_array( $user_id, $lessonUpdateDateUser ) ) show @endif" aria-labelledby="lessons-heading{{ $user_id }}-{{ $key }}">
                                    <div class="accordion-body">
                                        @foreach ( $user['status'] as $statuses )
                                            <h6 class="name">{{ $statuses['title'] }}</h6>
                                            @foreach ( $statuses['items'] as $id )
                                                <x-admin.lesson-single :item="$lessons[ $id ]" id="{{ $id }}" slug="date-{{ $key }} status-{{ $statuses['slug'] }}" />
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div id="block-by-status" class="bg-white p-4 rounded-md @if( $lessonUpdateDateUser === [] && $lessonUpdateStatus !== [] ) show @endif" data-bs-parent="#admin-lessons">
            <h4 class="">Lessons By Status</h4>

            @foreach ( $lessons_by_status as $key => $status_block )
                <div class="by-status set set-{{ $status_block['camel'] }}">
                    <div class="set-info">
                        <h5 class="status d-inline"></h5>
                        <span class="d-none previous" wire:click="previousSetByStatus({{ $key  }})"></span>
                        <span class="d-none next" wire:click="nextSetByStatus({{ $key  }})"></span>
                    </div>

                    <div class="accordion" id="accordionLessons-{{ $status_block['camel'] }}">
                        <div class="lesson-processing"><div class="spinner-gflex" role="status"><span class="visually-hidden">Loading...</span></div></div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="lessons-heading-{{ $status_block['camel']  }}" wire:click="selectedByStatus({{ $key }})">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#lessons-collapse-{{ $status_block['camel']  }}" aria-expanded="true" aria-controls="lessons-collapse-{{ $status_block['camel']  }}">
                                    {{ $status_block['title'] }}
                                </button>
                            </h2>

                            <div id="lessons-collapse-{{ $status_block['camel'] }}" class="accordion-collapse collapse @if( in_array( $key, $lessonUpdateStatus ) ) show @endif" aria-labelledby="lessons-heading-{{ $status_block['camel']  }}">
                                <div class="accordion-body">
                                    @foreach ( $status_block['users'] as $user_id => $user )
                                        <div class="user-block user-{{ $user_id }}">
                                            <h6 class="name">{{ $user['name'] }}</h6>

                                            @foreach ( $user['items'] as $id )
                                                <x-admin.lesson-single :item="$lessons[ $id ]" id="{{ $id }}" slug="status-{{ $status_block['slug'] }}" />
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
