<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Department</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>


    <style>
    .chart-container {
        padding: 20px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }
    </style>
</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2 ml-0">Functional Area Master (Department)</h1>
        </div>


        <ul class="nav nav-tabs nav-justified">
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#home">Create Data</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#menu1">Existing data</a>
            </li>

        </ul>

  


        <br>

        <div class='tab-content'>
            <div id='home' class='tab-pane in fade'>
                <form class='form-horizontal' action='../controllers/departments_add.php' method='post'>

                    <!-- //  content  1 -->
                    <div class='form-group row'>
                        <!-- <div class='col-md-1'></div> -->
                        <div class='col-md-2'><label class='control-label' for='uom'><b>Functional Area Name</b></label></div>
                        <div class='col-md-10'>
                            <input type='text' class='form-control' placeholder='Enter Functional Area Name' name='name'
                                id='name'>
                        </div>
                    </div>
                    <div class='row'>
                        <div class='col-md-2'></div>
                        <div class='col-md-10'>
                            <div class='d-grid'>
                                <button type='submit' class='btn btn-secondary btn-block m'>Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <br>
            <div id='menu1' class='tab-pane active'>
                <table class='table table-sm' id='example'>
                    <thead>
                        <th>#</th>
                        <th>Functional Area</th>
                        <th>Edit</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <!--- // ************************************************************ -->
                        <?php
   $c=1; 
 
              $sql='SELECT * FROM departments WHERE status="1"';
              $result=mysqli_query($conn,$sql);
               while($row=mysqli_fetch_array($result)){
               $id=$row['id'];
               $status=$row['status'];
$name=$row['name'];
echo '<tr>';
               echo '<td>'.$c.'</td>';
 echo '<td>'. $row['name'].'</td>';
$c++
;$edit_modal_params_string="'$id','$name','$status'";
$edit_modal_params='openModel('.$edit_modal_params_string.')';
echo '<td><span><img src="../img/edit.png" width="20px" data-toggle="modal" data-target="#myModal" onclick="'.$edit_modal_params.'"></span></td>';
echo '<td><a href="../controllers/departments_del.php?id='.$id.'"><img src="../img/delete.png" width="20px"></a></td>';
 echo '</tr>';
}
 ?>
                    </tbody>
                </table>
            </div>
            <!--// for tab-content  -->
        </div>
        <!--// container-fluid -->

        <!-- The Modal -->
        <div class='modal' id='myModal'>

            <div class='modal-dialog modal-lg'>

                <div class='modal-content'>

                    <!-- Modal Header -->

                    <div class='modal-header'>

                        <h4 class='modal-title'>Functional Area Edit</h4>

                        <button type='button' class='close' data-dismiss='modal'>&times;</button>
                    </div>

                    <!-- Modal body -->

                    <div class='modal-body'>
                        <form class='form' action='../controllers/departments_update.php' method='POST'>
                            <input type='hidden' class='form-control' name='id_E' id='id_E'>

                            <!-- //  content  1 -->
                            <div class='row mt-3'>
                                <div class='col-md-4'>
                                    <label for='comment'>Functional Area</label>
                                </div>
                                <div class='col-md-8'>
                                    <input type='text' class='form-control' placeholder='Enter Name' name='name_E'
                                        id='name_E'>
                                </div>
                            </div>
                            <div class='row mt-3'>
                                <div class='col-md-4'></div>
                                <div class='col-md-8'>
                                    <button type='submit' class='btn btn-secondary btn-block btn-sm'>Submit</button>
                                </div>
                            </div>
                        </form>

                    </div>
                    <!-- Modal footer -->
                    <div class='modal-footer'>
                        <button type='button' class='btn btn-danger' data-dismiss='modal'>Close</button>
                    </div>

                </div>
            </div>
        </div>
        </div>
        <script>
        function openModel(id, name, status) {
            $('#id_E').val(id);
            $('#name_E').val(name);
        }
        </script>









































    </main>


    <?php
include '../includes/footer.php';
?>