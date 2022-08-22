<div id="admin-accounts" class="submenu dashboard collapse show">
    <div class="layout-item">
        <h4>Accounts</h4>

        <div class="accordion" id="accordionPanelsStayOpenExample">
            @foreach ( $accounts as $i => $account_block )
                <div class="accordion-item">
                    <h2 class="accordion-header" id="panelsStayOpen-heading{{ $i }}">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapse{{ $i }}" aria-expanded="true" aria-controls="panelsStayOpen-collapse{{ $i }}">
                            {{ $account_block['name'] }}
                        </button>
                    </h2>
                    <div id="panelsStayOpen-collapse{{ $i }}" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-heading{{ $i }}">
                        <div class="accordion-body">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead><tbody>
                                @foreach ( $account_block['items'] as $item )
                                    <tr>
                                        <th scope="col">{{ $item['i']+ 1 }}</th>
                                        <td scope="col">{{ date( 'd/m/Y', strtotime( $item['info']['pivot']->date ) ) }}</td>
                                        <td scope="col">${{ $item['info']['pivot']->cost }}</td>
                                        <td scope="col">{{ $item['info']['pivot']->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody></table>
                        </div>
                    </div>
                </div>

            @endforeach
        </div>
    </div>
</div>