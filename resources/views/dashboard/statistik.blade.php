<div class="row">

    <!-- TOTAL STOK -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 bg-success text-white">
            <div class="card-body">
                <h6>Total Stok</h6>

                <h2 class="fw-bold">
                    {{ number_format($totalStok, 0, ',', '.') }}
                </h2>

                <small>Koli Beras</small>
            </div>
        </div>
    </div>

    <!-- PRIORITAS -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 bg-danger text-white">
            <div class="card-body">
                <h6>Prioritas Keluar</h6>

                <h2 class="fw-bold">
                    {{ $prioritas }}
                </h2>

                <small>Batch</small>
            </div>
        </div>
    </div>

    <!-- KADALUARSA -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark">
            <div class="card-body">
                <h6>Mendekati Kadaluarsa</h6>

                <h2 class="fw-bold">
                    {{ $kadaluarsa }}
                </h2>

                <small>Batch</small>
            </div>
        </div>
    </div>

    <!-- RUSAK -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4 bg-dark text-white">
            <div class="card-body">
                <h6>Hampir Rusak</h6>

                <h2 class="fw-bold">
                    {{ $rusak }}
                </h2>

                <small>Batch</small>
            </div>
        </div>
    </div>

</div>