const ctx = document.getElementById('chart-canvas');
const monthInput = document.getElementById('month-input');




async function GetChartInfo(_callback) {
    try {

        const response = await fetch(`/backend/fetch/FetchChart.php?type=month&targetedMonth=${monthInput.value}`);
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
    console.log(data);

    const monthChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(row => row[0]),
            datasets: [
                {
                    label: 'Nouveau Utilisateur par jour',
                    data: data.map(row => row[1]),
                    borderWidth: 1
                }
            ]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }})
})

// GetChartInfo((data) => {

//     const yearChart = new Chart(ctx, {
//         type: 'bar',
//         data: {
//             labels: data.map(row => row[0]),
//             datasets: [{
//                 label: 'Nouveau utilisateur par mois',
//                 data: data.map(row => row[1]),
//                 borderWidth: 1
//             }]
//         },
//         options: {

//             onClick: (e) => {
//                 const canvasPosition = Chart.helpers.getRelativePosition(e, yearChart);

//                 // Substitute the appropriate scale IDs
//                 const dataX = yearChart.scales.x.getValueForPixel(canvasPosition.x);
//                 const dataY = yearChart.scales.y.getValueForPixel(canvasPosition.y);

//                 if (dataX < data.length) {
//                     window.location.href = `/new-user-details/${data[dataX][0].toLowerCase()}`;
//                 }

//             },
//             scales: {
//                 y: {
//                     beginAtZero: true
//                 }
//             }
//         }
//     });

//     console.log(yearChart);

// })



