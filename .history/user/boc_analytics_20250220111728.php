// Replace your existing Chart.js code with this
let myChart = null;

$(document).ready(function() {
    $('#so_number').change(function() {
        const soNumber = $(this).val();
        if (soNumber) {
            // Get project and customer details
            $.ajax({
                type: "POST",
                url: "boc_extract_page.php",
                data: { so_number: soNumber, get_details: true },
                dataType: "json",
                success: function(response) {
                    $('#prject_name').val(response.so_number.prject_name);
                    $('#cust_name').val(response.so_number.cust_name);
                }
            });

            // Get chart data
            $.ajax({
                type: "POST",
                url: "boc_chart_data.php",
                data: { so_number: soNumber },
                dataType: "json",
                success: function(data) {
                    if (myChart) {
                        myChart.destroy();
                    }

                    const ctx = document.getElementById('myChart');
                    myChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: data.labels,
                            datasets: [
                                {
                                    label: 'Item Quantity',
                                    data: data.quantities,
                                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    borderWidth: 1,
                                    order: 2
                                },
                                {
                                    label: 'Running Total',
                                    data: data.runningTotal,
                                    type: 'line',
                                    borderColor: 'rgba(255, 99, 132, 1)',
                                    borderWidth: 2,
                                    fill: false,
                                    tension: 0.4,
                                    order: 1
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Quantity'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Item Number'
                                    }
                                }
                            },
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'BOC Items Analysis'
                                },
                                legend: {
                                    display: true,
                                    position: 'top'
                                }
                            }
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching chart data:", error);
                }
            });
        } else {
            if (myChart) {
                myChart.destroy();
                myChart = null;
            }
        }
    });
});