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
    </style>
</head>

<body style="height:100vh; overflow-y: auto;">

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Retail Communication view</h1>
        </div>
 
         <div class="form-group row">
                    <label for="inputField" class="col-sm-8 col-form-label"></label>
                    <div class="col-sm-4">
   <a href="retail_communication_creation.php"><button class="btn float-right"  style="background-color: #6b161d; color:#fff;" type="submit">+ Retail Communication Creation</button></a>
</div></div>
       <table id="retailTable" class="table table-bordred" style="width:100%">
    <thead>
        <tr>
            <th>#</th>
            <th>RC No</th>
            <th>Subject Bucket</th>
            <th>Complete Subject</th>
            <th>Content</th>
            <th>Attachment</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $c = 1;
        $sql = "SELECT * FROM retail_communication_demo ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
        if ($result && mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
        ?>
        <tr style="<?= $row['view_status'] == 0 ? 'background-color: rgba(0, 0, 0, 0.1);' : '' ?>">
            <td><?= $c++ ?></td>
            <td><?= htmlspecialchars($row['rc_no']) ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['complete_subject']) ?></td>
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
                        $filePath =$file['file_path'];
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
                            $filePath =$file['file_path'];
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

    <script>
        $(document).ready(function () {
            $('#retailTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 15, 25, 50, 100],
                "ordering": true
            });
        });
    </script>

</body>
</body>

</html>