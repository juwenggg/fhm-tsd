<?php

require 'boc_extract_logic.php';


include("../connection/connection.php");

try {
    // Create a PDO connection
    $pdo = new PDO("mysql:host=$servername;dbname=$db", $username, $pw);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOC Analytics</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/bootstrap-responsive.min.css" />
    <link rel="stylesheet" href="css/uniform.css" />
    <link rel="stylesheet" href="css/select2.css" />
    <link rel="stylesheet" href="css/matrix-style.css" />
    <link rel="stylesheet" href="css/matrix-media.css" />
    <link rel="stylesheet" href="css/datepicker.css" />
    <link href="font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <!--for swal -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <!--Header-part-->
    <div id="header">
        <h1><a href="index.php">Dashboard</a></h1>
    </div>
    <!--close-Header-part-->
    
    <?php include("include/header.php"); ?>
    <?php include("include/sidebar.php"); ?>

    <!--main-container-part-->
    <div id="content">
        <div id="content-header">
            <?php include("include/home.php")?>
        </div>





        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span5">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Form</h5>
                        </div>
                        
                        <!-- SELECT SO NUMBER -->
                        <div class="widget-content">
                            <div class="control-group">
                                <label class="control-label">Select SO Number</label>
                                <div class="controls">
                                    <select name="so_number" id="so_number" class="form-control" style="width: 100%; margin: 0 auto;" onchange="this.value == 'Select Sales Order' ? location.reload() : ''">
                                        <option value="Select Sales Order">Select Sales Order</option>
                                            <?php
                                                $sql_getSo = "SELECT Distinct so_number FROM item_boc_header";
                                                $result = mysqli_query($con, $sql_getSo);
                                                if (mysqli_num_rows($result) > 0) {
                                                    while ($row = mysqli_fetch_assoc($result)) {
                                                    ?>
                                                    <option value="<?php echo htmlspecialchars($row['so_number']); ?>">
                                                        <?php echo htmlspecialchars($row['so_number']); ?>
                                                    </option>
                                                        <?php
                                                            }
                                                    } else {
                                                    echo '<option value="">No sales orders available</option>';
                                                }
                                            ?>
                                    </select>
                                </div>
                                <br>
                                <div class="control-group">
                                    <label class="control-label">Project Name</label>
                                    <div class="controls">
                                        <input type="text" id="prject_name" class="form-control" style="width: 97%;" name="prject_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Customer Name</label>
                                    <div class="controls">
                                        <input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                    </div>
                                </div>
                                <div class="control-group">
                                    <label class="control-label">Engineer In Charge</label>
                                    <div class="controls">
                                        <input type="text" id="cust_name" class="form-control" style="width: 97%;" name="cust_name" readonly />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="span7">
                    <div class="widget-box" style="width: 100%; margin-right: 0rem;">
                        <div>
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!-- Buttons Container -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tickets</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Control No.</th>
                                <th>Service</th>
                                <th>Location</th>
                                <th>Department</th>
                                <th>Date Needed</th>
                                <th>Time Needed</th>
                                <th>Status</th>
                                @if (Auth::user()->r_id == 1 || Auth::user()->r_id == 2)
                                    <th>Assigned Staff</th>
                                @endif
                                @if (Auth::user()->r_id == 1)
                                    <th>Actions</th>
                                @endif
                            </tr>
                        </thead>
                        {{-- <tfoot>
                            <tr>
                                <th>Control No.</th>
                                <th>Service</th>
                                <th>Location</th>
                                <th>Department</th>
                                <th>Date Needed</th>
                                <th>Time Needed</th>
                                <th>Actions</th>
                            </tr>
                        </tfoot> --}}
                        <tbody>
        
                            @foreach ($tickets as $ticket)
                                <tr>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->t_control_no }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->service->s_name }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->location->located_at }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->department ? $ticket->department->d_name : 'N/A' }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->date_needed }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            {{ $ticket->time_needed }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                            @if ($ticket->status == 0)
                                                For Approval
                                            @elseif ($ticket->status == 1)
                                                In Progress
                                            @elseif ($ticket->status == 2)
                                                For Evaluation
                                            @elseif ($ticket->status == 4 && $ticket->final_status == 1)
                                                Completed
                                            @endif
                                        </a>
                                    </td>
                                    @if (Auth::user()->r_id == 1 || Auth::user()->r_id == 2)
                                        <td>
                                            <a href="{{ route('ticket_info', $ticket->t_id) }}" class="text-decoration-none text-dark">
                                                @if($ticket->assigned_to)
                                                    {{ $ticket->assignedStaff->u_fname . ' ' . $ticket->assignedStaff->u_lname }}
                                                @else
                                                    Not Assigned
                                                @endif
                                            </a>
                                        </td>
                                    @endif
                                    @if (Auth::user()->r_id == 1)
                                        <td style="text-align: center;">
                                            <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#assignModal{{ $ticket->t_control_no }}">Assign</button>
                                            <a href="#" class="btn btn-sm btn-danger">Reject</a>
                                        </td>
                                    @endif
                                </tr>


                                <!-- Assign Modal -->
                                <div class="modal fade" id="assignModal{{ $ticket->t_control_no }}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Assign Ticket #{{ $ticket->t_control_no }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('ticket_assign', $ticket->t_id) }}" method="POST">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label>Assign to:</label>
                                                        <select class="form-control" name="assigned_to" required>
                                                            <option value="">Select Staff</option>
                                                            <!-- Option for Super Admin (self-assignment) -->
                                                            @if(Auth::user()->r_id == 1)
                                                                <option value="{{ Auth::user()->u_id }}">
                                                                    Myself ({{ Auth::user()->u_fname . ' ' . Auth::user()->u_lname }})
                                                                </option>
                                                            @endif
                                                            <!-- Options for Admin users -->
                                                            @foreach ($adminUsers as $admin)
                                                                @if($admin->r_id == 2)
                                                                    <option value="{{ $admin->u_id }}">
                                                                        {{ $admin->u_fname . ' ' . $admin->u_lname }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Assign Ticket</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>



































    <script>
        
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
                            // Sort the data numerically
                            const sortedIndices = data.labels
                                .map((label, index) => ({ label, index }))
                                .sort((a, b) => {
                                    const aNum = parseInt(a.label.replace(/[^0-9]/g, '')) || 0;
                                    const bNum = parseInt(b.label.replace(/[^0-9]/g, '')) || 0;
                                    return aNum - bNum;
                                })
                                .map(item => item.index);

                            const sortedLabels = sortedIndices.map(i => data.labels[i]);
                            const sortedQuantities = sortedIndices.map(i => data.quantities[i]);

                            if (myChart) {
                                myChart.destroy();
                            }

                            const ctx = document.getElementById('myChart');
                            myChart = new Chart(ctx, {
                                data: {
                                    labels: sortedLabels,
                                    datasets: [
                                        {
                                            type: 'bar',
                                            label: 'Item Quantity',
                                            data: sortedQuantities,
                                            backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                            borderColor: 'rgba(54, 162, 235, 1)',
                                            borderWidth: 1,
                                            order: 2
                                        },
                                        {
                                            type: 'line',
                                            label: 'Total Item Quantity',
                                            data: sortedQuantities,
                                            borderColor: 'rgba(255, 99, 132, 1)',
                                            borderWidth: 2,
                                            fill: false,
                                            tension: 0.4,
                                            pointRadius: 6,
                                            pointBackgroundColor: 'rgba(255, 99, 132, 1)',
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

                            myChart.canvas.parentNode.style.height = '25%';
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
    </script>
    
</body>
</html>
