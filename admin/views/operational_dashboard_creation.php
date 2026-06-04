<?php
ob_start();
include '../includes/check.php';

// Fetch all operation_dashboard records
$query = "SELECT `id`, `zone`, `month`, `percentage`, `chat_box`, `year`, `remark`, `link`,`total`,`ytd`,`status` FROM `operation_dashboard`  WHERE 1 ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// Group records by month+year
$grouped = [];
while ($row = mysqli_fetch_assoc($result)) {
    // $key = $row['month'] . '-' . $row['year'];
     $key = $row['month'] . '-' . $row['year'] . '-ytd' . $row['ytd'];
    $grouped[$key][] = $row;
}




$zoneQuery = "SELECT DISTINCT zone FROM `stores` WHERE status = 1 AND zone IS NOT NULL AND zone != '' ORDER BY zone ASC";
$result = $conn->query($zoneQuery);
$zones = [];
while ($row1 = $result->fetch_assoc()) {
    $zones[] = htmlspecialchars($row1['zone']);
}
$zonesJson = json_encode($zones);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Operation Dashboard Form</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
</head>

<style>
    /* Make the view table scrollable */
    .scrollable-view {
        max-height: 550px;
        overflow-y: auto;
    }

    /* Keep table header sticky during scroll */
    /* .scrollable-view thead th {
        position: sticky;
        top: 0;
        background: #f8f9fa;
        z-index: 1;
    } */


    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type="number"] {
        -moz-appearance: textfield;
        /* For Firefox */
    }

      .chat-box-cell {
   /* white-space: pre-wrap;           keep line breaks */
  word-break: break-word;         /* allow breaking long words */
  /* vertical-align: top;            align to top */
  min-width: 200px;
  max-width: 280px;
  font-size: 14px;
}


</style>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Operation Dashboard</h1>
        </div>

        <?php

        $query = "SELECT * FROM operation_dashboard WHERE `status`='1' ORDER BY id DESC";
        $result = mysqli_query($conn, $query);
        ?>

        <ul class="nav nav-tabs nav-justified" id="operationTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="add-tab" data-toggle="tab" href="#add" role="tab">Add Data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="view-tab" data-toggle="tab" href="#view" role="tab">View Data</a>
            </li>
        </ul>
        <div class="tab-content mt-3">
            <!-- Add Form Tab -->
            <div class="tab-pane fade show active" id="add" role="tabpanel">

                <div class="card">
                    <div class="card-header">
                        <h5 align="center">Operation Dashboard Form</h5>
                    </div>
                    <div class="card-body">
                        <form action="../controllers/operational_dashboard_add.php" id="operationForm"
                            autocomplete="off" method="POST">

                            <!-- Month and Year -->


                                <div class="form-group row">
                                <div class="col-md-2"></div>
                            <div class="col-md- align-items-center">
                                 <span>Is it YTD:</span>
                                <input type="radio" id="ytd_yes" name="ytd" value="1" onchange="checkYTD()">
<label for="ytd_yes">Yes</label>

<input type="radio" id="ytd_no" name="ytd" value="0" onchange="clearYtdError()" checked>
<label for="ytd_no">No</label>

<span id="ytd-error-msg" style="color: red;"></span> 

                                 </div>
                        
                            </div>


                            <div class="form-group row">
                                <div class="col-md-2 d-flex align-items-center"><label>Month</label></div>
                                <div class="col-md-4">
                                    <select name="month" class="form-control" id="month" required>
                                        <option value="">Select</option>
                                        <?php
                                        $months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
                                        foreach ($months as $month) {
                                            echo "<option value='$month'>$month</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-2 d-flex align-items-center">
                                    <label>Year</label>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="year" class="form-control" placeholder="2025" required></div>
                            </div>

                            <!-- Validation message -->
                            <div class="form-group row">
                                <div class="col-md-2"></div>
                                <div class="col-md-10">
                                    <span class="text-danger validation-error small"></span>
                                </div>
                            </div>

                            <!-- Zone & Percentage -->
                            <?php foreach ($zones as $zone): ?>
                                <div class="form-group row">
                                    <div class="col-md-2 d-flex align-items-center"><label>Zone</label></div>
                                    <div class="col-md-4">
                                        <input type="text" name="zone[]" class="form-control font-weight-bold"
                                            value="<?= $zone ?>" readonly>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-center"><label>Percentage</label></div>
                                    <div class="col-md-4">
                                        <input type="number" name="percentage[]" class="form-control" min="0" max="100"
                                            step="any" required>
                                    </div>
                                </div>
                            <?php endforeach; ?>


                               <!-- Remark and Link -->
                            <div class="form-group row">
                                <div class="col-md-2 d-flex align-items-center"><label>Total</label></div>
                                <div class="col-md-4"><input type="text" class="form-control font-weight-bold" Value="Total"  readonly>
                                </div>
                                <div class="col-md-2 d-flex align-items-center"><label>Value</label></div>
                                <div class="col-md-4"><input type="number" name="total" class="form-control" step="any"></div>
                            </div>


                            <!-- Remark and Link -->
                            <div class="form-group row">
                                <div class="col-md-2 d-flex align-items-center"><label>Link</label></div>
                                <div class="col-md-4"><input type="text" name="link" class="form-control" required>
                                </div>
                                <div class="col-md-2 d-flex align-items-center"><label>Remark</label></div>
                                <div class="col-md-4"><input type="text" name="remark" class="form-control"></div>
                            </div>

 <div id="chat-box-container">
                                <div class="form-group row chat-box-row">
                                    <div class="col-md-2 d-flex align-items-center">
                                        <label>Chat Box</label>
                                    </div>
                                    <div class="col-md-9">
                                        <textarea class="form-control" name="chat_box[]" rows="2"
                                            placeholder="Enter message..."></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit button -->
                            <div class="form-group row">
                                <div class="col-md-2"></div>
                                <div class="col-md-9">
                                    <button type="submit" class="btn text-light btn-block"
                                        style="background-color:#91171F" id="canteen_form_submit_button">Submit</button>
                                </div>
                                 <div class="col-md-1">
                                    <button type="button" class="btn btn-secondary btn-block"
                                        id="add-chat-box">Add</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>


            <script>

                $(document).ready(function () {

                    $("#canteen_form_submit_button").prop("disabled", true);
                     checkDuplicate();
                     $("select[name='month'], input[name='year']").on("change keyup", checkDuplicate);

                });

                    function checkDuplicate() {
                        const month = $("#month").val();
                        const year = $("input[name='year']").val();
                        // const ytd = $("input[name='ytd']:checked").val();
                        const ytd = $("input[name='ytd']:checked").val() ?? '';
                        const currentYear = new Date().getFullYear();

                        // First check: year length must be more than 3 digits
                        if (year.length <= 3) {
                            $(".validation-error").text("Please enter valid Year.");
                            $("#canteen_form_submit_button").prop("disabled", true);
                            return; // stop function if year is not valid
                        }


                        // Second validation: year must not be less than current year
                        if (year.length !== 4 || parseInt(year) < currentYear) {
                            $(".validation-error").text("Past years are not allowed.");
                            $("#canteen_form_submit_button").prop("disabled", true);
                            return;
                        }


                        // Proceed only if month and year are both filled
                        if (month !== '' && year !== '') {
                            $.ajax({
                                url: "check_month_year_exists.php",
                                type: "POST",
                                data: { month: month, year: year,ytd:ytd },
                                success: function (res) {
                                    console.log("Raw response: ", res);
                                    console.log("Raw response: [" + res + "]");

                                    if (res ==1) {
                                        $(".validation-error").text("Entry for this Month and Year already exists.");
                                        $("#canteen_form_submit_button").prop("disabled", true);
                                    } else if (res == 0) {
                                        $(".validation-error").text("");
                                        $("#canteen_form_submit_button").prop("disabled", false);
                                    }
                                },
                                error: function () {
                                    $(".validation-error").text("Error checking entry.");
                                    $("#canteen_form_submit_button").prop("disabled", true);
                                }
                            });
                        }
                    }
             


function checkYTD() {
    const errorMsg = document.getElementById("ytd-error-msg");
    const submitBtn = document.getElementById("canteen_form_submit_button");

    if (document.getElementById('ytd_yes').checked) {
        fetch('../controllers/ajax/check_ytd_exists.php', {
            method: 'POST'
        })
        .then(response => response.json())
        .then(data => {
             if (data.exists) {
                // Only show alert and disable submit, don't auto-change radio
                errorMsg.textContent = "A YTD record already exists.";
                submitBtn.disabled = true;
            } else {
                errorMsg.textContent = "";
                submitBtn.disabled = false;
            }
        })
        .catch(err => {
            errorMsg.textContent = "Error checking YTD status.";
            submitBtn.disabled = true;
        });
    } else {
        // If "No" is selected, clear error
        errorMsg.textContent = "";
        submitBtn.disabled = false;
    }
}

function clearYtdError() {
    document.getElementById("ytd-error-msg").textContent = "";
    document.getElementById("canteen_form_submit_button").disabled = false;
}


 document.getElementById('add-chat-box').addEventListener('click', function () {
                    const container = document.getElementById('chat-box-container');
                    const existingRows = container.querySelectorAll('.chat-box-row');

                    if (existingRows.length >= 5) {
                        alert('Maximum of 5 chat boxes allowed.');
                        return;
                    }
                    const newRow = document.createElement('div');
                    newRow.className = 'form-group row chat-box-row';
                    newRow.innerHTML = `
                                <div class="col-md-2 d-flex align-items-center">
                                    <label>Chat Box</label>
                                </div>
                                <div class="col-md-9">
                                    <textarea class="form-control" name="chat_box[]" rows="2" placeholder="Enter message..."></textarea>
                                </div>
                                <div class="col-md-1 d-flex align-items-center">
                                    <button type="button" class="btn  btn-sm remove-chat-box"><img src="../img/cancel.png" width="25px" class='remove-chat-box'></button>
                                </div>`;
                    container.appendChild(newRow);
                });

                // Handle removal
                document.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-chat-box')) {
                        e.target.closest('.chat-box-row').remove();
                    }
                });

            </script>



            <!-- View Table Tab -->
            <div class="tab-pane fade" id="view" role="tabpanel">
                <div class="scrollable-view mt-3">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>Zone</th>
                                <th>Link</th>
                                <th>Remark</th>
                                <th>YTD</th>
                                <th>Chat Box</th>
                                <th>Edit</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $serial = 1;
                            foreach ($grouped as $key => $entries) {
                                $month = $entries[0]['month'];
                                $year = $entries[0]['year'];
                                 $total = $entries[0]['total'];
                                // $row_id=$entries[0]['id'];

                                 $ids = array_column($entries, 'id');
                                 $json_ids = htmlspecialchars(json_encode($ids), ENT_QUOTES);


                                ?>
                                <tr>
                                    <td><?= $serial++ ?></td>
                                    <td><?= htmlspecialchars($month) ?></td>
                                    <td><?= htmlspecialchars($year) ?></td>
                                    <td>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Zone</th>
                                                    <th>Percentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($entries as $entry) {
                                                    echo '<tr>';
                                                    echo '<td>' . htmlspecialchars($entry['zone']) . '</td>';
                                                    echo '<td>' . htmlspecialchars($entry['percentage']) . '%</td>';
                                                    echo '</tr>';
                                                }
                                                ?>
                                                 <tfoot>
                                                <tr class="font-weight-bold">
                                                    <td>Total</td>
                                                    <td><?= $total ?>%</td>
                                                </tr>
                                            </tfoot>
                                            </tbody>
                                           
                                        </table>

                                    </td>
                                    <td>
                                        <?php if (!empty($entries[0]['link'])): ?>
                                            <a href="<?= htmlspecialchars($entries[0]['link']) ?>" target="_blank">
                                                <?= htmlspecialchars($entries[0]['link']) ?>
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= html_entity_decode($entries[0]['remark']); ?></td>
<td><?= (isset($entries[0]['ytd']) && $entries[0]['ytd'] == 1) ? 'Yes' : 'No'; ?></td>


               <td class="chat-box-cell">
    <?php
    // if (isset($data['chat_box'])) {
    //     $chatBoxArray = is_array($data['chat_box']) ? $data['chat_box'] : json_decode($data['chat_box'], true);

    //     if (is_array($chatBoxArray) && count($chatBoxArray) > 0) {
    //         $i = 1;
    //         foreach ($chatBoxArray as $item) {
    //             echo '<div>';
    //             echo '<strong>' . $i++ . '.</strong> ' . nl2br(htmlspecialchars($item));
    //             echo '</div>';
    //         }
    //     } else {
    //         echo '<div>N/A</div>';
    //     }
    // } else {
    //     echo '<div>N/A</div>';
    // }
    ?>


  <?php
   $chatBoxArray = [];

if (!empty($entries[0]['chat_box'])) {
    $chatBoxArray = is_array($entries[0]['chat_box']) 
        ? $entries[0]['chat_box'] 
        : json_decode($entries[0]['chat_box'], true);
}

if (is_array($chatBoxArray) && count($chatBoxArray) > 0) {
    $i = 1;
    foreach ($chatBoxArray as $item) {
        echo '<div>';
        echo '<strong>' . $i++ . '.</strong> ' . nl2br(html_entity_decode($item));
        echo '</div>';
    }
}
    ?>
</td>



                                    <td>
                                        <?php
                                        $zonesForThisMonthYear = [];
                                        foreach ($entries as $entry) {
                                            $zonesForThisMonthYear[] = [
                                                'id' => $entry['id'],
                                                'zone' => $entry['zone'],
                                                'percentage' => $entry['percentage']
                                            ];
                                        }
                                        // Use ENT_QUOTES to encode quotes inside JSON for HTML attribute safely
                                        $jsonZones = htmlspecialchars(json_encode($zonesForThisMonthYear), ENT_QUOTES);
                                          $chatBoxArray = is_array($entries[0]['chat_box']) ? $entries[0]['chat_box'] : json_decode($entries[0]['chat_box'], true);
                             $jsonChatBox = html_entity_decode(json_encode($chatBoxArray), ENT_QUOTES);
                                        ?>
                                        <img src="../img/edit.png" width="25px" alt="Edit" class="editBtn"
                                            data-month="<?= htmlspecialchars($month) ?>"
                                            data-year="<?= htmlspecialchars($year) ?>" data-zones='<?= $jsonZones ?>'
                                            data-total_name="Total"
                                            data-total="<?= htmlspecialchars($entries[0]['total']) ?>"
                                            data-remark="<?= html_entity_decode($entries[0]['remark']) ?>"
                                            data-link="<?= htmlspecialchars($entries[0]['link']) ?>"
                                             data-chat_box='<?= $jsonChatBox ?>'
                                             data-ytd="<?= $entries[0]['ytd'] ?>">


                                    </td>
                                     <td>
                                        <img src="../img/cancel.png" width="25px" alt="Delete" class="deleteBtn"
                                            data-id="<?= $json_ids; ?>">
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>





        <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <form id="editForm" autocomplete="off">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Zone Percentages</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                        </div>
                        <div class="modal-body">

                            <input type="hidden" name="month" id="edit-month">
                            <input type="hidden" name="year" id="edit-year">

                                 <div id="ytd-alert" class="alert alert-info d-none" role="alert">
    <strong> You are editing YTD.</strong>
</div>


                            <div class="form-row mb-3">
                                <div class="col">
                                    <label>Month</label>
                                    <input type="text" class="form-control" id="display-month" readonly>
                                </div>
                                <div class="col">
                                    <label>Year</label>
                                    <input type="text" class="form-control" id="display-year" readonly>
                                </div>
                            </div>

                            <table class="table table-bordered" id="zonesTable">
                                <thead>
                                    <tr>
                                        <th>Zone</th>
                                        <th>Percentage (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Rows inserted by JS -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th> <input type="text" class="form-control" value="Total" readonly></th>
                                         <th><input type="text" class="form-control" name="total" id="display-total" required></th>
                                    </tr>
                                </tfoot>
                            </table>

                        
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label>Link</label>
                                    <input type="text" class="form-control" name="link" id="display-link" required>
                                </div>
                                <div class="col">
                                    <label>Remark</label>
                                    <input type="text" class="form-control" name="remark" id="display-remark">
                                </div>
                            </div>

 <div class="form-group row">
                                <div class="col-md-12"><label>Chat Box </label></div>

                                <?php for ($i = 0; $i < 5; $i++): ?>

                                    <div class="col-md-6">
                                        <textarea name="chat_box[]" id="chat_box_<?= $i ?>" class="form-control mt-2"
                                            rows="2" placeholder="Chat point <?= $i + 1 ?>"></textarea>
                                    </div>
                                <?php endfor; ?>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <script>

            const allZones = <?= $zonesJson ?>;
            $(document).on('click', '.editBtn', function () {
                const month = $(this).data('month');
                const year = $(this).data('year');
                const ytd = $(this).data('ytd'); 
                let total_name = $(this).data('total_name');
                let total = $(this).data('total');
                let chatBox = $(this).attr('data-chat_box');

                let zonesData = $(this).attr('data-zones');  // Use attr instead of data to get raw string
                let link = $(this).data('link');
                let remark = $(this).data('remark');

                try {
                    zonesData = JSON.parse(zonesData);
                } catch (e) {
                    console.error("JSON parse error for zonesData:", e);
                    zonesData = [];
                }


                  let chatArray = [];
                try {
                    chatArray = JSON.parse(chatBox);
                    if (!Array.isArray(chatArray)) {
                        chatArray = [chatArray];
                    }
                } catch (e) {
                    chatArray = chatBox ? [chatBox] : [];
                }



                console.log('zonesData:', zonesData);  // Debug log

                $('#edit-month').val(month);
                $('#edit-year').val(year);
                $('#display-month').val(month);
                $('#display-total').val(total);


                 $('#display-month').val(month);
                 $('#display-year').val(year);
                 $('#display-total').val(total);

                //  $('#edit-link').val(link);
                // $('#edit-remark').val(remark);

                $('#display-link').val(link);
                $('#display-remark').val(remark);

                             if (parseInt(ytd) === 1) {
        $('#ytd-alert').removeClass('d-none');
    } else {
        $('#ytd-alert').addClass('d-none');
    }

    
                const tbody = $('#zonesTable tbody');
                tbody.empty();

                allZones.forEach((zone, idx) => {
                    const zoneInfo = zonesData.find(z => z.zone === zone) || { id: '', zone: zone, percentage: 0 };

                    const row = `
            <tr>
                <td>
                    <select name="zones[${idx}][zone]" class="form-control" disabled>
                        ${allZones.map(z => `<option value="${z}" ${z === zoneInfo.zone ? 'selected' : ''}>${z}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <input type="number" name="zones[${idx}][percentage]" class="form-control" min="0" max="100" step="0.01" value="${zoneInfo.percentage}" required>
                </td>
                <input type="hidden" name="zones[${idx}][id]" value="${zoneInfo.id}">
            </tr>
        `;

                    tbody.append(row);
                });

                
                for (let i = 0; i < 5; i++) {
                    $('#chat_box_' + i).val(chatArray[i] || '');
                }
                $('#editModal').modal('show');

                $('#editModal').modal('show');
            });



            $('#editForm').on('submit', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '../controllers/operational_dashboard_edit.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function (res) {
                        alert('Updated successfully!');
                        location.reload();
                    },
                    error: function () {
                        alert('Update failed!');
                    }
                });
            });

        </script>



      


    </main>

    <script>
   
    </script>


    <script>
        $(document).on('click', '.deleteBtn', function () {
            if (!confirm('Are you sure you want to delete this record?')) return;

            var id = $(this).data('id');

            $.ajax({
                url: '../controllers/delete_operational_dashboard.php',
                type: 'POST',
                data: { id: id },
                dataType: "json",
                success: function (response) {
                console.log("Test"+response);
                    if (response.success === true) {
                        alert('Record deleted successfully!');
                        location.reload(); // reload page to reflect changes
                    } else {
                        alert('Delete failed: ' + response);
                    }
                },
                error: function () {
                    alert('AJAX error occurred');
                }
            });
        }); 

    </script>


    <script>
        // $(document).on("click", ".editBtn", function () {
        //     const id = $(this).data("id");
        //     const zone = $(this).data("zone");
        //     const month = $(this).data("month");
        //     const year = $(this).data("year");
        //     const percentage = $(this).data("percentage");
        //     const remark = $(this).data("remark");
        //     const link = $(this).data("link");

        //     // Set values in the form
        //     $("#edit-id").val(id);
        //     $("#edit-zone").val(zone);         // sets dropdown selection
        //     $("#edit-month").val(month);       // sets dropdown selection
        //     $("#edit-year").val(year);
        //     $("#edit-percentage").val(percentage);
        //     $("#edit-remark").val(remark);
        //     $("#edit-link").val(link);

        //     $("#editModal").modal("show");
        // });


        // $("#editForm").on("submit", function (e) {
        //     e.preventDefault();
        //     $.ajax({
        //         url: "../controllers/operational_dashboard_edit.php",  // Change to your update URL
        //         type: "POST",
        //         data: $(this).serialize(),
        //         success: function (response) {
        //             alert("Updated Successfully!");
        //             location.reload(); // Refresh page or table
        //         },
        //         error: function () {
        //             alert("Error updating record.");
        //         }
        //     });
        // });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("operationForm");
            form.addEventListener("submit", function (event) {
                const confirmed = confirm("Are you sure that all the data are correctly entered?");
                if (!confirmed) {
                    event.preventDefault(); // Stop submission if user cancels
                }
            });
        });
    </script>


    <script>
        $(document).ready(function () {
            const updateBtn = $('#editForm button[type="submit"]');

            function checkDuplicateEdit() {
                const month = $('#edit-month').val();
                const year = $('#edit-year').val();
                const id = $('#edit-id').val();

                if (!month || !year || year.length < 4) {
                    $('.validation-error-edit').text('Please enter a valid Month and Year.');
                    updateBtn.prop('disabled', true);
                    return;
                }

                $.ajax({
                    url: 'check_month_year_exists.php',
                    type: 'POST',
                    data: {
                        month: month,
                        year: year,
                        exclude_id: id  // used to exclude current record
                    },
                    success: function (res) {
                        if (res.trim() === "1") {
                            $('.validation-error-edit').text("Record for this Month and Year already exists.");
                            updateBtn.prop('disabled', true);
                        } else {
                            $('.validation-error-edit').text('');
                            updateBtn.prop('disabled', false);
                        }
                    },
                    error: function () {
                        $('.validation-error-edit').text("Error checking data.");
                        updateBtn.prop('disabled', true);
                    }
                });
            }
            $('#edit-month, #edit-year').on('change keyup', checkDuplicateEdit);
        });
    </script>




</body>

</html>