
<!-- MAP GUDANG -->
<div class="card border-0 shadow-sm rounded-4 mt-4">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    Map Gudang
                </h4>

                <small class="text-muted">
                    Monitoring kapasitas tumpukan beras
                </small>
            </div>

            <div>

                <span class="badge bg-success me-2">
                    Aman
                </span>

                <span class="badge bg-warning text-dark me-2">
                    Hampir Penuh
                </span>

                <span class="badge bg-danger">
                    Penuh
                </span>

            </div>

        </div>

        @foreach($warehouseMap as $unit)

            <div class="mb-5">

                <!-- NAMA UNIT -->
                <div class="mb-4">

                    <h5 class="fw-bold text-primary">
                        {{ $unit->unit_name }}
                    </h5>

                    <hr>

                </div>

                @php

                    /*
                    |--------------------------------------------------------------------------
                    | GROUP STACK BERDASARKAN HURUF
                    |--------------------------------------------------------------------------
                    |
                    | Contoh:
                    | A01 A02 A03
                    | B01 B02 B03
                    |
                    */

                    $groupedStacks = [];

                    foreach($unit->stackLocations as $stack){

                        $prefix = substr($stack->stack_code, 0, 1);

                        $groupedStacks[$prefix][] = $stack;
                    }

                @endphp

                <!-- LOOP PER BARIS -->
                @foreach($groupedStacks as $row => $stacks)

                    <div class="row mb-3">

                        @foreach($stacks as $stack)

                            @php

                                /*
                                |--------------------------------------------------------------------------
                                | HITUNG TOTAL KOLI
                                |--------------------------------------------------------------------------
                                */

                                $totalKoli = 0;

                                foreach($stack->subStacks as $sub){

                                    $totalKoli += $sub->riceBatches->sum('quantity_koli');
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | KAPASITAS TUMPUKAN
                                |--------------------------------------------------------------------------
                                |
                                | Maksimal 4400 koli
                                |
                                */

                                $maxCapacity = 4400;

                                $persentase = 0;

                                if($maxCapacity > 0){

                                    $persentase =
                                        ($totalKoli / $maxCapacity) * 100;
                                }

                                /*
                                |--------------------------------------------------------------------------
                                | WARNA CARD
                                |--------------------------------------------------------------------------
                                */

                                $cardColor = 'success';

                                $status = 'Aman';

                                if($totalKoli >= 3500){

                                    $cardColor = 'danger';

                                    $status = 'Penuh';

                                } elseif($totalKoli >= 2200){

                                    $cardColor = 'warning';

                                    $status = 'Hampir Penuh';
                                }

                            @endphp

                            <!-- CARD STACK -->
                            <div class="col-md-3 mb-3">

                                <div class="card border-0 shadow rounded-4 bg-{{ $cardColor }}
                                    {{ $cardColor == 'warning' ? 'text-dark' : 'text-white' }}">

                                    <div class="card-body text-center">

                                        <!-- KODE STACK -->
                                        <h5 class="fw-bold mb-3">
                                            {{ $stack->stack_code }}
                                        </h5>

                                        <!-- TOTAL STOK -->
                                        <h2 class="fw-bold">
                                            {{ number_format($totalKoli,0,',','.') }}
                                        </h2>

                                        <small>
                                            Koli Beras
                                        </small>

                                        <!-- PERSENTASE -->
                                        <div class="mt-3">

                                            <small>
                                                {{ number_format($persentase,1) }}%
                                                kapasitas
                                            </small>

                                        </div>

                                        <!-- PROGRESS BAR -->
                                        <div class="progress mt-3"
                                             style="height: 10px;">

                                            <div class="progress-bar
                                                {{ $cardColor == 'danger' ? 'bg-light' : 'bg-dark' }}"
                                                style="width: {{ $persentase }}%">
                                            </div>

                                        </div>

                                        <!-- STATUS -->
                                        <div class="mt-3">

                                            <span class="badge
                                                {{ $cardColor == 'danger'
                                                    ? 'bg-light text-danger'
                                                    : ($cardColor == 'warning'
                                                        ? 'bg-dark'
                                                        : 'bg-light text-success') }}">

                                                {{ $status }}

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endforeach

            </div>

        @endforeach

    </div>

</div>

