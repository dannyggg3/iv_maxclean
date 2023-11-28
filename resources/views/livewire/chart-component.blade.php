<div wire:init="loadChartData">
    <canvas id="myChart" width="400" height="150"></canvas>
</div>


<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('chartData', (labels, dataCompra, dataVendida) => {

            console.log(labels[0]);

            var ctx = document.getElementById('myChart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels[0], // Las etiquetas las estableceremos dinámicamente
                    datasets: [{
                        label: 'Monto de Compra',
                        data: labels[1], // Los datos los estableceremos dinámicamente
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }, {
                        label: 'Cantidad vendida',
                        data: labels[2], // Los datos los estableceremos dinámicamente
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });


        });
    });
</script>
