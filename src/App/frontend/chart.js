const ctx = document.getElementById('chart-canvas');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [{
            label: '# of Votes',
            data: [12, 19, 3, 5, 2, 3],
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


fetch("/backend/fetch/FetchChart.php").then(response => {
    if(!response.ok){
         throw new Error("Something went wrong!");
    }
    
    return response.json();
}).then((data) => {
    console.log(data);
}).catch(error => {
    console.log(error);
})