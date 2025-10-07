const ctx = document.getElementById('chart-canvas');


async function GetChartInfo(_callback) {
    try {

        const response = await fetch("/backend/fetch/FetchChart.php");
        if (!response.ok) {
            throw new Error("Something went wrong!");
        }

        const data = await response.json();

        _callback(data);
    } catch (error) {
        console.log(error);
    }
}



GetChartInfo((data) => {

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(row => row[0]),
            datasets: [{
                label: 'Nouveau utilisateur par mois',
                data: data.map(row => row[1]),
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

})



