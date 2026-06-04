<?php
include 'connection.php';


if (isset($_POST['language'])) {
    $language = $_POST['language'];
    $dir = "../../pdfs/" . $language;

    if (is_dir($dir)) {
        $files = array_diff(scandir($dir), array('..', '.'));
        if (count($files) > 0) {
            foreach ($files as $file) {

                if($file!="index.php"){
                    $newString = substr($file, 0, -3);

                    echo "<div class='col-md-12 mb-2' >";
                    echo "<div class='card p-2 text-center' style='background-color:#91171f; color:#fff;'>";
                    echo "<a href='store/$dir/$file' target='_blank' class='text-decoration-none'><b>$newString</b></a>";
                    echo "</div></div>";
                }

              
            }
        } else {
            echo "<div class='col-12 text-danger'>No PDF files found.</div>";
        }
    } else {
        echo "<div class='col-12 text-danger'>Invalid directory.</div>";
    }
}



if (isset($conn)) {
    mysqli_close($conn);
}

?>
