<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Retail Communication View Details</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>
    <style>
        html {
            overflow-y: scroll;
            /* Reserve space for vertical scrollbar always */
            margin: 0;
            overflow: hidden;
        }

        .active-rc {
            background-color: #91171F;
            color: black;
        }

        .rc-item {
            background-color: #f8f9fa;
            /* Light background */
            color: #212529;
            /* Bootstrap default text color */
            border: 1px solid #ddd;
            cursor: pointer;
        }

        /* Hover effect for better UX */
        .rc-item:hover {
            background-color: #e2e6ea;
        }

        /* Active RC item */
        .rc-item.active-rc {
            background-color: #91171F;
            color: #fff;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom: 100px;">
        <!--<div-->
        <!--    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">-->
        <!--    <h1 class="pageHeading h2">Retail Communication View Details</h1>-->
        <!--</div>-->


<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <a href="retail_communication_view.php"><span class="h2 text-secondary">Retail Communication / </span></a>
        <span class="h2 pageHeading">Retail Communication View Details</span>
    </div>
</div>

        <!-- Flex wrapper for equal height columns background-color: rgb(209, 198, 193); -->
        <div class="row">
            <!-- RC Number Sidebar -->
            <div class="col-md-3 d-flex flex-column" style="height:85vh; overflow-x:auto;">
                <div class="d-flex mb-2">
                    <!-- <h5 class="mr-auto mb-0" style="color:#343a40;">RC Numbers</h5> -->
                    <input type="search" class="form-control form-control-sm" id="searchInput"
                        placeholder="Search RC and Subject Bucket.." style="border-radius: 10px; max-width: 1000%;height:55px">
                </div>


                <ul class="list-group flex-grow-1 overflow-auto" id="rc-list">
                    <?php
                     $rcResult = mysqli_query($conn, "
                    SELECT id, rc_no, subject 
                    FROM retail_communication_demo
                    ORDER BY id DESC
             ");
                    while ($row = $rcResult->fetch_assoc()):
                        ?>
                        <li class="list-group-item rc-item" data-id="<?= $row['id'] ?>" style="cursor:pointer;">
                            <div><?= html_entity_decode($row['rc_no']) ?></div>
                            <div><small><?= html_entity_decode($row['subject']) ?></small></div>
                        </li>
                    <?php endwhile; ?>
                </ul>

            </div>

            <!-- <div class="col-md-1 d-flex" style="background-color: rgba(255, 0, 0, 0.3); min-height: 87vh;width:3px"></div> -->
            <div class="col-md-1 d-flex justify-content-center">
                <div style="width: 2px; background-color: #6b161d; height: 100%; min-height: 87vh; position: sticky;">
                </div>
            </div>


            <!-- RC Details Panel -->
            <div class="col-md-8 d-flex flex-column justify-content-between" id="rc-details"
                style=" height:85vh; overflow-x:auto;">
                <div>
                    <p>Please select an RC Number from the left sidebar.</p>
                </div>
            </div>

        </div>
    </main>


    <script>
        $(document).ready(function () {
            // Highlight and load RC if rc_id is present in URL
            const urlParams = new URLSearchParams(window.location.search);
            const rcId = urlParams.get('rc_id');

            if (rcId) {
                $('.rc-item').each(function () {
                    if ($(this).data('id') == rcId) {
                        // $(this).addClass('active');
                        $(this).addClass('active-rc');
                    }
                });
                // Load RC details using AJAX
                $.ajax({
                    url: '../controllers/ajax/get_retali_communication.php',
                    type: 'POST',
                    data: { id: rcId },
                    success: function (response) {
                        $('#rc-details').html(response);
                    },
                    error: function () {
                        $('#rc-details').html('<p>Error loading details.</p>');
                    }
                });
            }

            // On click RC items
            $('.rc-item').on('click', function () {
                let id = $(this).data('id');
                // $('.rc-item').removeClass('active');
                $('.rc-item').removeClass('active-rc');
                $(this).addClass('active-rc');
                $.ajax({
                    url: '../controllers/ajax/get_retali_communication.php',
                    type: 'POST',
                    data: { id: id },
                    success: function (response) {
                        $('#rc-details').html(response);
                    },
                    error: function () {
                        $('#rc-details').html('<p>Error loading details.</p>');
                    }
                });
            });
        });

        function fetchTranslatedContent(rc_no, lan) {
            $.ajax({
                url: '../controllers/ajax/ajax_retail_communication_content_fetch.php',
                type: 'POST',
                data: { rc_no, language: lan },
                success: function (response) {
                    $('#content_display').html(response); // safe to inject here
                },
                error: function () {
                    alert("Failed to fetch content.");
                }
            });
        }
        
        $(document).ready(function () {
    $('#searchInput').on('keyup', function () {
        var searchTerm = $(this).val().toLowerCase();

        $('#rc-list .rc-item').each(function () {
            var rcText = $(this).text().toLowerCase();
            var bucketVal = $(this).find('.subject-bucket').val()?.toLowerCase() || '';

            if (rcText.includes(searchTerm) || bucketVal.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });
});
    </script>

</body>

</html>