<?php
ob_start();
include '../includes/check.php';
?>


<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Retail Communication view</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <style>
        .dropdown-menu {
            max-height: 250px;
            max-width: 300px;
            overflow-y: auto;
            overflow-x: hidden;
            white-space: normal;
            left: auto !important;
            right: 0 !important;
            z-index: 1050;
        }

        .thumbnail-hover-container {
            position: relative;
            display: inline-block;
        }

        .thumbnail-hover-container .full-image-preview {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
            display: none;
            width: 80vw;
            height: auto;
            max-height: 90vh;
            /* object-fit: contain; */
            background-color: rgba(0, 0, 0, 0.8);

        }

        .thumbnail-hover-container:hover img.full-image-preview {
            display: block;
        }

        #attachmentDropArea {
            border: 2px dashed #ccc;
            border-radius: 5px;
            padding: 20px;
            text-align: center;
            color: #999;
            cursor: pointer;
        }

        #attachmentDropArea.dragover {
            border-color: #007bff;
            color: #007bff;
            background: #f0f8ff;
        }
    </style>
</head>

<body style="height:100vh; overflow-y: auto;">

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <!--<div-->
        <!--    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">-->
        <!--    <h1 class="pageHeading h2">Retail Communication view</h1>-->
        <!--</div>-->
        
        
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">

    <!-- Left side: breadcrumb + heading -->
    <div>
        <span class="h2 pageHeading">Retail Communication View</span>
    </div>

    <!-- Right side: button -->
    <a href="retail_communication_creation.php" class="btn" 
       style="background-color: #6b161d; color:#fff;">
        + Retail Communication Creation
    </a>
</div>




        <!--<div class="form-group row">-->
        <!--    <label for="inputField" class="col-sm-8 col-form-label"></label>-->
        <!--    <div class="col-sm-4">-->
        <!--        <a href="retail_communication_creation.php"><button class="btn float-right"-->
        <!--                style="background-color: #6b161d; color:#fff;" type="submit">+ Retail Communication Creation</button></a>-->
        <!--    </div>-->
        <!--</div>-->
        <table id="retailTable" class="table table-bordred" style="width:100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>RC No</th>
                    <th>For</th>
                    <th>Subject Bucket</th>
                    <th>Complete Subject</th>
                    <th>Content</th>
                    <th>Attachment</th>
                    <!-- <th>Edit</th> -->
                </tr>
            </thead>
            <tbody>
                <?php
                $c = 1;
                $sql = "SELECT * FROM `retail_communication_demo` ORDER BY `id` DESC";
                $result = mysqli_query($conn, $sql);
                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr style="<?= $row['view_status'] == 0 ? 'background-color: rgba(0, 0, 0, 0.1);' : '' ?>">
                            <td><?= $c++ ?></td>
                            <td><?= htmlspecialchars_decode($row['rc_no']) ?></td>
                            <td><?= $row['to']; ?></td>
                            <td><?= htmlspecialchars_decode($row['subject']) ?></td>
                            <td><?= htmlspecialchars_decode($row['complete_subject']) ?></td>
                            <td>
                                <a href="retail_communication_mark_view.php?rc_id=<?= $row['id'] ?>"
                                    class="btn btn-sm btn-danger text-white">View</a>
                            </td>
                            <td>
                                <?php
                                $attachmentData = unserialize($row['attachment']);
                                if (!empty($attachmentData) && is_array($attachmentData)) {
                                    $count = count($attachmentData);

                                    if ($count === 1) {
                                        $file = $attachmentData[0];
                                        $filePath = $file['file_path'];
                                        $fileType = strtolower($file['file_type']);

                                        echo "<a href='{$filePath}' target='_blank' style='margin:5px;'>";

                                        if (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                            echo "<div class='thumbnail-hover-container'>";
                                            echo "<img src='{$filePath}' alt='img' style='height:30px;width:45px;' class='img-thumbnail'>";
                                            echo "<img src='{$filePath}' class='full-image-preview' alt='full image'>";
                                            echo "</div>";
                                        } elseif ($fileType === 'pdf') {
                                            echo "<i class='fas fa-file-pdf text-danger' style='font-size: 1.5rem;'></i>";
                                        } elseif (in_array($fileType, ['doc', 'docx'])) {
                                            echo "<i class='fas fa-file-word text-primary' style='font-size: 1.5rem;'></i>";
                                        } elseif (in_array($fileType, ['xls', 'xlsx', 'csv'])) {
                                            echo "<i class='fas fa-file-excel text-success' style='font-size: 1.5rem;'></i>";
                                        } else {
                                            echo "<i class='fas fa-file-alt text-muted' style='font-size: 1.5rem;'></i>";
                                        }

                                        echo "</a>";
                                    } else {
                                        echo '<div class="dropdown">';
                                        echo '<button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown">';
                                        echo 'View Attachments';
                                        echo '</button>';
                                        echo '<div class="dropdown-menu">';

                                        foreach ($attachmentData as $file) {
                                            $filePath = $file['file_path'];
                                            $fileType = strtolower($file['file_type']);
                                            $filename = basename($filePath);

                                            echo "<a class='dropdown-item' href='{$filePath}' target='_blank'>";

                                            if (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                                echo "<i class='fas fa-image text-info' style='font-size: 1.3rem;'></i> ";
                                            } elseif ($fileType === 'pdf') {
                                                echo "<i class='fas fa-file-pdf text-danger' style='font-size: 1.3rem;'></i> ";
                                            } elseif (in_array($fileType, ['doc', 'docx'])) {
                                                echo "<i class='fas fa-file-word text-primary' style='font-size: 1.3rem;'></i> ";
                                            } elseif (in_array($fileType, ['xls', 'xlsx', 'csv'])) {
                                                echo "<i class='fas fa-file-excel text-success' style='font-size: 1.3rem;'></i> ";
                                            } else {
                                                echo "<i class='fas fa-file-alt text-muted' style='font-size: 1.3rem;'></i> ";
                                            }

                                            echo htmlspecialchars($filename);
                                            echo "</a>";
                                        }

                                        echo '</div></div>';
                                    }
                                } else {
                                    echo "No attachment";
                                }
                                ?>
                            </td>                           
                        </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="6">No data found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </main>


    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color:#CD5D67; color:white;">
                    <h5 class="modal-title" id="editModalLabel">Edit Retail Communication</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span style="color:white;" aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="editModalBody">
                    <!-- The edit form will load here via JS -->
                </div>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function () {
            $('#retailTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 15, 25, 50, 100],
                "ordering": true
            });
        });
    </script>

    <!-- Edit Form Template -->
    <template id="retail_communication_form_template">
        <form id="retail_communication_form" method="post" action="../controllers/retail_communication_update.php"
            enctype="multipart/form-data"
            style="height:85vh; overflow-y:auto; overflow-x:hidden; scrollbar-width: none; -ms-overflow-style: none;"
            autocomplete="off">

            <div class="form-group row">
                <div class="col-md-6">
                    <label for="communication_to">To</label>
                    <select name="communication_to" class="form-control" required>
                        <option value="All Stores">All Stores</option>
                        <option value="UP Zone">UP Zone</option>
                        <option value="North Zone">North Zone</option>
                        <option value="South Zone">South Zone</option>
                        <option value="East Zone">East Zone</option>
                        <option value="Bihar Zone">Bihar Zone</option>
                        <option value="Business Team">Business Team</option>
                        <option value="RM">RM</option>
                        <option value="ROM">ROM</option>
                        <option value="ZBH">ZBH</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="rc_no">RC No</label>
                    <input type="text" class="form-control" name="rc_no" readonly>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-6">
                    <label for="subject_bucket">Subject Bucket</label>
                    <select name="subject_bucket" class="form-control" required>
                        <option value="Incentive">Incentive</option>
                        <option value="Offer">Offer</option>
                        <option value="Loss Prevention">Loss Prevention</option>
                        <option value="Operation">Operation</option>
                        <option value="Process">Process</option>
                        <option value="HR Guidleine">HR Guidleine</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Target & Achievement">Target & Achievement</option>
                        <option value="VM Guideline">VM Guideline</option>
                        <option value="Festive Communication">Festive Communication</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label>Complete Subject</label>
                    <input type="text" class="form-control" name="complete_subject" required>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-6">
                    <label>Message:</label>
                    <textarea name="content" id="emailBody"></textarea>
                </div>
                <div class="col-md-6">
                    <button type="button" class="btn btn-primary mb-2" id="convertBtn">
                        Convert to Hindi
                    </button>
                    <label>Converted Message (Hindi):</label>
                    <textarea name="translated_content" class="form-control" id="hindiBody" readonly
                        style="height:300px;"></textarea>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-12">
                    <label>Attachments:</label>
                    <div id="attachmentDropArea">Drag & drop files here or click to select</div>
                    <input type="file" id="attachmentInput" name="attachment[]" multiple style="display:none;" />
                    <ul id="fileList"></ul>
                </div>
            </div>

            <input type="hidden" name="id" value="">
            <div class="form-group row">
                <div class="col-md-12">
                    <button class="btn btn-block" type="submit" style="background-color: #CD5D67; color:#fff;"
                        id="submitBtn">Update</button>
                </div>
            </div>
        </form>
    </template>

    <script>

        $(document).on('click', '.edit-rc-btn', function () {
            let id = $(this).data('id');

            // Load template into modal body
            const formHtml = $('#retail_communication_form_template').html();
            $('#editModalBody').html(formHtml);

            $.ajax({
                url: '../controllers/ajax/get_retali_communication_edit_data.php',
                type: 'POST',
                dataType: 'json',
                data: { id: id },
                success: function (data) {
                    let form = $('#editModalBody').find('#retail_communication_form');

                    // Populate form fields correctly
                    form.find('select[name="to"]').val(data.to);
                    form.find('input[name="rc_no"]').val(data.rc_no);
                    form.find('select[name="subject"]').val(data.subject);
                    form.find('input[name="complete_subject"]').val(data.complete_subject);
                    form.find('textarea[name="content"]').val(data.content);
                    form.find('input[name="id"]').val(data.id);

                    // Initialize Summernote with content
                    $('#editModalBody').find('#emailBody').summernote({
                        height: 250
                    }).summernote('code', data.content);

                    // Bind Convert button
                    $('#editModalBody').find('#convertBtn').off('click').on('click', function () {
                        let htmlContent = $('#editModalBody').find('#emailBody').summernote('code');

                        $.ajax({
                            url: '../controllers/ajax/ajax_retail_communication_content_fetch.php',
                            type: 'POST',
                            data: {
                                rc_no: form.find('input[name="rc_no"]').val(),
                                language: 'hi',
                                content: htmlContent
                            },
                            success: function (translatedText) {
                                $('#editModalBody').find('#hindiBody').val(translatedText);
                            },
                            error: function () {
                                alert('Translation failed.');
                            }
                        });
                    });

                    // Optionally, handle showing existing attachments if you wish
                },
                error: function () {
                    alert('Error loading RC data.');
                }
            });
        });

    </script>
</body>

</html>