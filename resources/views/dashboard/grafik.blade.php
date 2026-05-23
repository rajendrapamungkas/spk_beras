<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">

        <h5 class="fw-bold mb-4">
            Grafik Penerimaan Beras
        </h5>

        <canvas id="chartPenerimaan" height="100"></canvas>

    </div>
</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('chartPenerimaan');

new Chart(ctx, {

    type: 'line',

    data: {
        labels: @json($chartLabels),

        datasets: [{
            label: 'Penerimaan Beras',
            data: @json($chartData),
            borderWidth: 3,
            tension: 0.4
        }]
    },

    options: {
        responsive: true
    }

});

</script>