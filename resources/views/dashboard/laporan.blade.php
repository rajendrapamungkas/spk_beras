<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">

        <h5 class="fw-bold mb-4">
            Paling dekat masa Expired
        </h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Rank</th>
                        <th>LOT</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Sisa Masa Simpan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($ranking as $index => $item)

                    <tr>

                        <td>{{ $index + 1 }}</td>

                        <td>{{ $item->lot_number }}</td>

                        <td>
                            {{ $item->riceType->nama_beras ?? '-' }}
                        </td>

                        <td>
                            
                                
                                 {{ $item->subStack->stackLocation->unit->unit_name ?? '-' }}
    /
    {{ $item->subStack->stackLocation->stack_code ?? '-' }}.
    {{ $item->subStack->sub_code ?? '-' }}
                            
                        </td>

                        <td>
                            {{ $item->sisa_masa_simpan }} Hari
                        </td>

                        <td>

                            @if($item->sisa_masa_simpan <= 90)

                                <span class="badge bg-danger">
                                    Prioritas
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    Segera Keluar
                                </span>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>
</div>