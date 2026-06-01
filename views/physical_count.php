<?php
include '../includes/check.php';
include '../includes/functions.php';

$audit_master_id = $_GET['audit_master_id'] ?? null;
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Physical Count List</title>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
        
        .table-responsive {
            border-radius: 12px;
            overflow-x: auto;
        }
        
        .table {
            min-width: 1000px;
        }
        
        .edit-btn {
            background: none;
            border: none;
            color: #7f0d1d;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .edit-btn:hover {
            background: #f2dede;
        }
        
        .badge-draft {
            background: #fef3c7;
            color: #d97706;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .badge-submitted {
            background: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-3 px-md-4" style="margin-bottom:100px;">
        <div class="d-flex justify-content-between flex-nowrap align-items-center pt-2 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 mb-0 ml-0">
                <i class="fas fa-boxes"></i> Physical Count
            </h1>
            <?php
            if ($user_category == 'Audit Admin') { ?>
                <a href="physical_count_setting.php" class="btn btn-primary" style="background-color:#7f0d1d; border:none;">
                    <i class="fa fa-cog"></i> Settings
                </a>
            <?php } ?>
        </div>

        <div class="table-responsive">
            <table class="table table-sm " id="physicalCountTable" width="100%">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <!-- <th width="10%">PC Code</th> -->
                        <th width="10%">Audit Date</th>
                        <th width="15%">Store</th>
                        <th width="15%">Division</th>
                        <th width="20%">Section</th>
                        <th width="8%">Book Qty</th>
                        <th width="10%">Physical Qty</th>
                        <th width="8%">Variance</th>
                        <th width="8%">Status</th>
                        <?php if ($user_category != 'Audit Admin') { 
                            echo '<th width="8%">Action</th>'; }
                             ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($user_category != 'Audit Admin') {
                        $where = "WHERE p.auditor_id='$employee_code'";
                    } else {
                        $where = "WHERE p.status='1' AND p.audit_master_id='$audit_master_id'";
                    }

                    $c = 1;
                    $query = mysqli_query($conn, "
                        SELECT 
                            p.*,
                            s.store_name,
                            pd.division,
                            pd.section_name,
                            pd.book_qty,
                            pd.physical_qty,
                            pd.variance_qty,
                            pd.id AS p_count_id,
                            pd.status AS detail_status
                        FROM physical_count p
                        LEFT JOIN physical_count_details pd ON p.id = pd.physical_count_id
                        LEFT JOIN stores s ON s.id = p.store_id
                        $where
                        ORDER BY p.id DESC
                    ");
                    
                    if(mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            $status_label = ($row['status'] == 3) ? '<span class="badge-draft"><i class="far fa-save"></i> Draft</span>' : '<span class="badge-submitted"><i class="fa fa-check-circle"></i> Submitted</span>';
                    ?>
                    <tr>
                        <td class="text-center"><?= $c++; ?></td>
                        <!-- <td><?= htmlspecialchars($row['pc_code'] ?? 'N/A'); ?></td> -->
                        <td><?= date('d-m-Y', strtotime($row['audit_date'])); ?></td>
                        <td><?= htmlspecialchars($row['store_name']); ?></td>
                        <td><?= htmlspecialchars($row['division'] ?? 'N/A'); ?></td>
                        <td><?= htmlspecialchars($row['section_name'] ?? 'N/A'); ?></td>
                        <td class="text-right"><?= number_format($row['book_qty'] ?? 0, 2); ?></td>
                        <td class="text-right"><?= number_format($row['physical_qty'] ?? 0, 2); ?></td>
                        <td class="text-right <?= (($row['variance_qty'] ?? 0) != 0) ? 'text-danger' : ''; ?>">
                            <?= number_format($row['variance_qty'] ?? 0, 2); ?>
                        </td>
                        <td class="text-center"><?= $status_label; ?></td>
                        <?php if ($user_category != 'Audit Admin') { ?>
                            <td class="text-center">
                                <?php if(($row['status'] ?? 0) == 3): ?>
                                    <button class="edit-btn" onclick="openEditModal(
                                        <?= $row['p_count_id']; ?>,
                                        '<?= $row['audit_date']; ?>',
                                        <?= $row['store_id']; ?>,
                                        '<?= addslashes($row['division']); ?>',
                                        '<?= addslashes($row['section_name']); ?>',
                                        <?= $row['book_qty'] ?? 0; ?>,
                                        <?= $row['physical_qty'] ?? 0; ?>,
                                        <?= $row['variance_qty'] ?? 0; ?>
                                    )">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">View Only</span>
                                <?php endif; ?>
                            </td>
                        <?php } ?>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="10" class="text-center">No records found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background:#7f0d1d; color:white;">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Physical Count</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editForm" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="p_count_id" id="p_count_id">
                        <input type="hidden" name="action" value="update_data">
                        
                        <div class="form-group">
                            <label><i class="fa fa-calendar"></i> Audit Date</label>
                            <input type="text" name="edit_audit_date" id="edit_audit_date" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-store"></i> Store</label>
                            <select name="edit_store_id" id="edit_store_id" class="form-control" required>
                                <option value="">Select Store</option>
                                <?php
                                $storeQuery = mysqli_query($conn, "SELECT id, store_name FROM stores ORDER BY store_name ASC");
                                while ($store = mysqli_fetch_assoc($storeQuery)) {
                                    echo '<option value="' . $store['id'] . '">' . htmlspecialchars($store['store_name']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Division</label>
                            <input type="text" name="edit_division" id="edit_division" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-list"></i> Section</label>
                            <input type="text" name="edit_section" id="edit_section" class="form-control" readonly>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-book"></i> Book Qty</label>
                                    <input type="number" name="edit_book_qty" id="edit_book_qty" class="form-control" step="any" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><i class="fas fa-clipboard-list"></i> Physical Qty</label>
                                    <input type="number" name="edit_physical_qty" id="edit_physical_qty" class="form-control" step="any" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-chart-line"></i> Variance Qty</label>
                            <input type="number" name="edit_variance_qty" id="edit_variance_qty" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" style="background:#7f0d1d; border:none;">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#physicalCountTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "searching": true,
                "paging": true,
                "info": true,
                "responsive": true,
                "language": {
                    "emptyTable": "No physical count records found"
                }
            });
            
            $('#edit_store_id').select2({
                width: '100%',
                dropdownParent: $('#editModal')
            });
        });

        // Calculate variance
        $(document).on('keyup change', '#edit_book_qty, #edit_physical_qty', function() {
            let bookQty = parseFloat($('#edit_book_qty').val()) || 0;
            let physicalQty = parseFloat($('#edit_physical_qty').val()) || 0;
            let varianceQty = physicalQty - bookQty;
            
            // Format without .00 if integer
            if (varianceQty % 1 === 0) {
                $('#edit_variance_qty').val(varianceQty);
            } else {
                $('#edit_variance_qty').val(varianceQty.toFixed(2));
            }
        });

        // Open edit modal
        function openEditModal(id, auditDate, storeId, division, section, bookQty, physicalQty, varianceQty) {
            $('#p_count_id').val(id);
            $('#edit_audit_date').val(auditDate);
            $('#edit_division').val(division);
            $('#edit_section').val(section);
            $('#edit_book_qty').val(bookQty);
            $('#edit_physical_qty').val(physicalQty);
            
            // Format variance
            if (varianceQty % 1 === 0) {
                $('#edit_variance_qty').val(varianceQty);
            } else {
                $('#edit_variance_qty').val(varianceQty.toFixed(2));
            }
            
            // Set store dropdown
            $('#edit_store_id').val(storeId).trigger('change.select2');
            
            $('#editModal').modal('show');
        }

        // Update form submission
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to update this record?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#7f0d1d',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Update it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData(this);
                    
                    $.ajax({
                        url: '../controllers/physical_count_edit.php',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            let res = JSON.parse(response);
                            if (res.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Updated!',
                                    text: res.message,
                                    confirmButtonColor: '#7f0d1d'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Failed!',
                                    text: res.message,
                                    confirmButtonColor: '#7f0d1d'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Something went wrong. Please try again.',
                                confirmButtonColor: '#7f0d1d'
                            });
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>