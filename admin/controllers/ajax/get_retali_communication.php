<?php
ob_start();
include 'connection.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $result = $conn->query("SELECT * FROM retail_communication_demo WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $rc_no = $row['rc_no'];
        $to = $row['to'];
        ?>
        <form id="understandingForm" method="POST" action="retail_communication_demo.php">
       <h5><b>RC Details FOR - <span style="color: #6b161d;"><?= htmlspecialchars($row['rc_no']) ?></span></b></h5>
            <!-- <hr> -->

            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">TO</th>
                    <td><?= htmlspecialchars($to) ?></td>
                </tr>
                <tr>
                    <th style="width: 200px;">Subject Bucket</th>
                    <td><?= htmlspecialchars_decode($row['subject']) ?></td>
                </tr>

                <tr>
                    <th>Complete Subject</th>
                    <td><?= htmlspecialchars_decode($row['complete_subject']) ?></td>
                </tr>
                <tr>
                    <th>Preferred Language</th>
                    <td>
                        <select id="language_select" class="form-control" onchange="fetchTranslatedContent('<?= $rc_no ?>', this.value)" style="width:250px">
                            <option value="en">English</option>
                            <option value="hi">Hindi</option>
                            <option value="bn">Bengali</option>
                            <option value="mr">Marathi</option>
                            <option value="or">Odia</option>
                            <option value="ta">Tamil</option>
                            <option value="te">Telugu</option>
                            <option value="kn">Kannada</option>
                            <option value="as">Assamese</option>
                            <option value="gu">Gujarati</option>
                            <option value="pa">Punjabi</option>
                            <option value="mni-Mtei">Manipuri</option>
                            <option value="ur">Urdu</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Content</th>
                    <td>
                        <div id="content_display">
                            <?= html_entity_decode($row['content'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>
                        </div>
                    </td>
                </tr>

                <tr>
                    <th>Attachments</th>
                    <td>
                        <div class="row">
                            <?php
                            $attachmentData = unserialize($row['attachment']);
                            if (!empty($attachmentData) && is_array($attachmentData)):
                                foreach ($attachmentData as $file):
                                    $fileName = basename($file['file_name']);
                                    $fileType = strtolower($file['file_type']);
                                    $filePath = "../img/".$file['file_path'];
                                    ?>
                                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4 text-center">
                                        <?php
                                        if (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                                            echo "<img src='{$filePath}' class='img-thumbnail mb-2' style='height:50px; width:100px;'><br>";
                                        } else {
                                            if ($fileType === 'pdf') {
                                                echo "<i class='fas fa-file-pdf fa-3x text-danger mb-2 d-block'></i>";
                                            } elseif (in_array($fileType, ['doc', 'docx'])) {
                                                echo "<i class='fas fa-file-word fa-3x text-primary mb-2 d-block'></i>";
                                            } elseif (in_array($fileType, ['xls', 'xlsx', 'csv'])) {
                                                echo "<i class='fas fa-file-excel fa-3x text-success mb-2 d-block'></i>";
                                            } else {
                                                echo "<i class='fas fa-file-alt fa-3x text-muted mb-2 d-block'></i>";
                                            }
                                        }
                                        echo "<a href='{$filePath}' download title='Download {$fileName}'>";
                                        echo "<i class='fas fa-download fa-lg text-info'></i>";
                                        echo "</a><br>";
                                        echo "<small class='d-block text-truncate' style='max-width: 100%;' title='{$fileName}'>{$fileName}</small>";
                                        ?>
                                    </div>
                                    <?php
                                endforeach;
                            else:
                                echo '<div class="col-12">No attachments</div>';
                            endif;
                            ?>
                        </div>
                    </td>
                </tr>
            </table>
        </form>

        <!-- <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p> -->
        <?php
    } else {
        echo "<p>No data found for selected RC.</p>";
    }


}
$conn->close();
?>