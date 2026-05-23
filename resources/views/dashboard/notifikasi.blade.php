<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <h5 class="fw-bold mb-4">
            Notifikasi
        </h5>

        <ul class="list-group list-group-flush">

            @foreach($notifikasi as $notif)

                <li class="list-group-item">
                    ⚠ {{ $notif }}
                </li>

            @endforeach

        </ul>

    </div>
</div>