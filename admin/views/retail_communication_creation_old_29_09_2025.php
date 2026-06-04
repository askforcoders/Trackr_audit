<?php
ob_start();
include '../includes/check.php';
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <title>TrackR - Retail Communication</title>
    <?php include '../includes/functions.php'; ?>
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/navbar.php'; ?>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>

    <style>
        html {
            overflow-y: scroll;
            /* Reserve space for vertical scrollbar always */
            margin: 0;
            /* overflow: hidden; */

        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        select {
            padding: 10px;
            /* width: 300px; Fixed width for consistency */
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            height: 45px;
            /* Fixed height to ensure consistent size */
            box-sizing: border-box;
            /* Ensures padding doesn't affect size */
        }

        /* Remove number input arrows */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Style for error indication */
        .error {
            border: 2px solid red;
            background-color: #ffe6e6;
        }


        #rc-list .list-group-item.active {
            background-color: transparent !important;
            color: #000 !important;
            border-color: #ccc !important;
        }

        /* Prevent RC list from overflowing */
        #rc-list {
            max-height: 73vh;
            overflow-y: auto;
        }

        .active-rc {
            background-color: #91171F;
            color: #fff;
        }

        /* 
    .container {
    height: 100vh;
        overflow-x: auto;
    } */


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

    <script>
        $(document).ready(function () {
            $('#emailBody').summernote({
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],  // ✅ Color options added
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['view', ['fullscreen', 'codeview']]
                ],
                fontSizes: ['8', '10', '12', '14', '16', '18', '20', '24', '28', '32', '36', '40', '48', '64', '72'] // ✅ Customize font sizes
            });
        });
    </script>

</head>

<body style=" overflow-y: auto;">

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
        <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="pageHeading h2">Retail Communication</h1>
        </div>


        <div class="tab-content">


         <div class="form-group row">
                    <label for="inputField" class="col-sm-8 col-form-label"></label>
                    <div class="col-sm-4">
   <a href="retail_communication_view.php"><button class="btn float-right"  style="background-color: #6b161d; color:#fff;" type="submit"> Retail Communication View</button></a>
</div></div>
        
            <div class="container">
                <form id="retail_communication_form" method="post"
                    action="../controllers/retail_communication_creation_insert.php" enctype="multipart/form-data"
                    style="height:85vh; overflow-y:auto; overflow-x:hidden; scrollbar-width: none; -ms-overflow-style: none;" autocomplete="off">


                    <div class="form-group row">
                        <!-- Communication To -->
                        <div class="col-md-6">
                            <label for="communication_to">To</label>

                            <select name="communication_to" id="rc_no" class="form-control" required>
                                <option value="All Stores"> All Stores</option>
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

                        <!-- RC No -->
                        <div class="col-md-6 ">
                            <label for="rc_no">RC No</label>
                            <?php $rcNumber = generateRCNumber($conn); ?>
                            <input type="text" class="form-control" name="rc_no" value="<?php echo $rcNumber; ?>"
                                readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <!-- Subject Bucket -->
                        <div class="col-md-6">
                            <label for="subject_bucket">Subject Bucket</label>
                            <select name="subject_bucket" id="subject_bucket" class="form-control" required>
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

                        <!-- Complete Subject -->
                        <div class="col-md-6">
                            <label>Complete Subject</label>
                            <input type="text" class="form-control" name="complete_subject" required>
                        </div>
                    </div>

                    <!-- Message (Summernote) and Attachment -->
                    <div class="form-group row">
                        <div class="col-md-12">
                            <label for="emailBody">Message:</label>
                            <textarea id="emailBody" name="content" required></textarea>

                            <label>Attachments:</label>
                            <div id="attachmentDropArea">Drag & drop files here or click to select</div>
                            <input type="file" id="attachmentInput" name="attachment[]" multiple
                                style="display:none;" />
                            <ul id="fileList"></ul>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group row">
                        <div class="col-md-12">
                            <button class="btn btn-block" type="submit" style="background-color: #CD5D67; color:#fff;"
                                id="submitBtn">Submit</button>
                        </div>
                    </div>

                </form>

                <div class="modal fade" id="languageModal" tabindex="-1" role="dialog"
                    aria-labelledby="languageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content" style="border-radius: 10px;">
                            <div class="modal-header">
                                <h5 class="modal-title" id="languageModalLabel">Language Conversion In Progress</h5>
                            </div>
                            <div class="modal-body text-center">
                                <p id="languageStatus">Starting conversion...</p>
                                <div class="spinner-border text-primary mt-2" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </main>

    <script>
    


        $(document).ready(function () {
            $('.rc-item').on('click', function () {
                let id = $(this).data('id');
            //      $('.rc-item').removeClass('active');
            // $(this).addClass('active');
              $('.rc-item').removeClass('active-rc');
                $(this).addClass('active-rc');
                // alert(id);
                $.ajax({
                    url: '../controllers/ajax/get_retali_communication.php',
                    type: 'POST',
                    data: { id: id },
                    success: function (response) {
                        // alert(response);
                        $('#rc-details').empty();
                        $('#rc-details').append(response);
                    },
                    error: function () {
                        $('#rc-details').html('<p>Error loading details.</p>');
                    }
                });
            });
        });

        document.getElementById("retail_communication_form").addEventListener("submit", function (event) {
            // Show a confirmation dialog
            const userConfirmed = confirm("Are you sure that all the data are correctly entered?");
            // Prevent form submission if the user clicks "Cancel"
            if (!userConfirmed) {
                event.preventDefault(); // Stop form submission
            }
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

    </script>



    <script>
        const dropArea = document.getElementById('attachmentDropArea');
        const attachmentInput = document.getElementById('attachmentInput');
        const fileList = document.getElementById('fileList');
        const form = document.getElementById('retail_communication_form');
        let filesToUpload = [];

        dropArea.addEventListener('click', () => attachmentInput.click());

        dropArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropArea.classList.add('dragover');
        });

        dropArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropArea.classList.remove('dragover');
        });

        dropArea.addEventListener('drop', (e) => {
            e.preventDefault();
            dropArea.classList.remove('dragover');
            handleFiles(e.dataTransfer.files);
        });

        attachmentInput.addEventListener('change', () => {
            handleFiles(attachmentInput.files);
        });

        function handleFiles(files) {
    for (let i = 0; i < files.length; i++) {
        const newFile = files[i];

        // Check if the file already exists in filesToUpload (based on name and size)
        const exists = filesToUpload.some(f => f.name === newFile.name && f.size === newFile.size);
        
        if (!exists) {
            filesToUpload.push(newFile);
        }
    }
    renderFileList();
}

     function renderFileList() {
    fileList.innerHTML = '';
    filesToUpload.forEach(file => {
        const li = document.createElement('li');
        li.textContent = file.name + ' ';

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-sm btn-danger ml-2 mt-2';
        removeBtn.textContent = 'X';

        removeBtn.onclick = () => {
            // Find exact file match using name and size (more reliable than index)
            const fileIndex = filesToUpload.findIndex(f => f.name === file.name && f.size === file.size);
            if (fileIndex > -1) {
                filesToUpload.splice(fileIndex, 1);
                renderFileList();
            }
        };

        li.appendChild(removeBtn);
        fileList.appendChild(li);
    });
}

// form.addEventListener('submit', function (e) {
//     e.preventDefault();

//     const submitBtn = document.getElementById('submitBtn');
//     submitBtn.disabled = true;
//     submitBtn.textContent = "Submitting...";

//     const formData = new FormData(form);
//     formData.delete('attachment[]');

//     for (let i = 0; i < filesToUpload.length; i++) {
//         formData.append('attachment[]', filesToUpload[i]);
//     }

//     fetch(form.action, {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => response.text())
//     .then(data => {
//         console.log(data);
//         alert(" Form submitted!");

//         // Optional: short delay before reload
       
//             window.location.reload();
       
//     })
//     .catch(error => {
//         console.error(" Upload error", error);
//         submitBtn.disabled = false;
//         submitBtn.textContent = "Submit";
//     });
// });

    </script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById('retail_communication_form');
    const submitBtn = document.getElementById('submitBtn');
    const languageStatus = document.getElementById('languageStatus');



    form.addEventListener('submit', function (e) {
    e.preventDefault();

    // Show modal
    $('#languageModal').modal('show');

    // Disable button and show text
    submitBtn.disabled = true;
    submitBtn.textContent = "Submitting...";

    // Animate language conversion messages
    let index = 0;
    const interval = setInterval(() => {
        if (index < allLanguages.length) {
            languageStatus.textContent = `Converting to ${allLanguages[index]}...`;
            index++;
        } else {
            clearInterval(interval);
        }
    }, 1000);

    // Prepare FormData
    const formData = new FormData(form);

    if (typeof filesToUpload !== 'undefined') {
        formData.delete('attachment[]');
        for (let i = 0; i < filesToUpload.length; i++) {
            formData.append('attachment[]', filesToUpload[i]);
        }
    }

    // Submit via fetch
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        clearInterval(interval);
        $('#languageModal').modal('hide');

        // ✅ Show success alert with SweetAlert2
        Swal.fire({
            icon: 'success',
            title: 'Submitted!',
            text: 'Form submitted successfully.',
            confirmButtonColor: '#91171f'
        }).then(() => {
            window.location.reload();
        });
    })
    .catch(error => {
        clearInterval(interval);
        $('#languageModal').modal('hide');
        console.error("Submission error:", error);
        submitBtn.disabled = false;
        submitBtn.textContent = "Submit";

        // Show error alert with SweetAlert2
        Swal.fire({
            icon: 'error',
            title: 'Submission Failed',
            text: 'There was an error submitting the form.',
            confirmButtonColor: '#d33'
        });
    });
});


});
</script>


<?php
$languages = [
    'english' => 'en',
    'hindi' => 'hi',
    'bengali' => 'bn',
    'marathi' => 'mr',
    'odia' => 'or',
    'tamil' => 'ta',
    'telugu' => 'te',
    'kannada' => 'kn',
    'assamese' => 'as',
    'gujrati' => 'gu',
    'punjabi' => 'pa',
    'manipuri' => 'mni-Mtei',
    'urdu' => 'ur'
];
$languageNames = array_map('ucfirst', array_keys($languages));
?>

<script>
    const allLanguages = <?= json_encode($languageNames) ?>;
</script>





</body>

</html>