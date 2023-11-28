<div wire:init="loadChartData">
    <canvas id="myChartCantidad" width="400" height="150"></canvas>
</div>


<script>
    window.addEventListener('DOMContentLoaded', () => {
        window.livewire.on('chartDataCantidad', (labels, dataCompra, dataVendida) => {

            console.log(labels[0]);

            var ctx = document.getElementById('myChartCantidad').getContext('2d');
            var myChartCantidad = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels[0], // Las etiquetas las estableceremos dinámicamente
                    datasets: [{
                        label: 'Cantidad Vendida',
                        data: labels[1], // Los datos los estableceremos dinámicamente
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderColor: 'rgba(255, 99, 132, 1)',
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
