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


        .form-control {
    height: 45px; /* same height for text + select */
}
    </style>

</head>

<body style=" overflow-y: auto;">

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
       


<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom container-fluid">
    <h1 class="pageHeading h2 mb-0">Retail Communication</h1>
    <div class="d-flex gap-2">
        <a href="retail_communication_view.php" class="btn" style="background-color: #6b161d; color:#fff;">Retail Communication View</a>
    </div>
</div>



        <div class="tab-content">
      
        
            <div class="container-fluid">
                <form id="retail_communication_form" method="post"
                    action="../controllers/retail_communication_creation_insert.php" enctype="multipart/form-data"
                    style="height:85vh; overflow-y:auto; overflow-x:hidden; scrollbar-width: none; -ms-overflow-style: none;" autocomplete="off">


                    <div class="form-group row">
                        <!-- Communication To -->
                        <div class="col-md-3">

                            <label for="rc_no">RC No</label>
                            <?php $rcNumber = generateRCNumber($conn); ?>
                            <input type="text" class="form-control" name="rc_no" value="<?php echo $rcNumber; ?>"
                                readonly>

                                
                           
                        </div>

                        <!-- RC No -->
                         <?php
$sql = "SELECT DISTINCT zone 
FROM stores 
WHERE status = 1 
ORDER BY zone";

$result = mysqli_query($conn, $sql);
?>



                        <div class="col-md-3 ">
                         <label for="communication_to">To</label>
                            <select name="communication_to" id="communication_to" class="form-control" required>
                                <option value="All Stores"> All Stores</option>
                                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <option value="<?php echo $row['zone']; ?>">
            <?php echo $row['zone']; ?> Zone
        </option>
    <?php } ?>
                                <!-- <option value="UP Zone">UP Zone</option>
                                <option value="North Zone">North Zone</option>
                                <option value="South Zone">South Zone</option>
                                <option value="East Zone">East Zone</option>
                                <option value="Bihar Zone">Bihar Zone</option> -->
                                <!-- <option value="Business Team">Business Team</option> -->
                                <option value="RM">All RM</option>
                                <!-- <option value="ROM">ROM</option>
                                <option value="ZBH">ZBH</option> -->
                            </select>
                        </div>
                  
                        <!-- Subject Bucket -->
                        <div class="col-md-3">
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
                        <div class="col-md-3">
                            <label>Complete Subject</label>
                            <input type="text" class="form-control" name="complete_subject" required>
                        </div>
                    </div>

                    <!-- Message (Summernote) and Attachment -->
                    <div class="form-group row">
                        <div class="col-md-6">
                            <label for="emailBodyData">Message:</label>
                            <textarea id="emailBody" name="content" required></textarea>

                          
                        </div>
                            <div class="col-md-6">
                                <span id="convertBtn" class="badge badge-info" style="cursor:pointer;">
    Convert to Hindi
</span>
                            <label for="hindiBody">Converted Message (Hindi):</label>
                            <textarea id="hindiBody" name="translated_content" class="form-control" readonly></textarea>

                         </div>
                    </div>

                      <div class="form-group row">
                        <div class="col-md-12">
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

        //  Show success alert with SweetAlert2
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

$(document).ready(function () {
    $('#emailBody').summernote({
        height: 240,
        toolbar: [
            ['style', ['bold', 'italic', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']]
         
        ],
        callbacks: {
                onImageUpload: function(files) {
                    // Do nothing

                       // Block any image upload
            return false;
                },
                 onMediaDelete: function() {
            return false;
        },
               onDrop: function(e) {
            e.preventDefault();
            e.stopPropagation();
        },
                 onPaste: function(e) {
            let clipboardData = e.originalEvent.clipboardData;
            if (clipboardData && clipboardData.files && clipboardData.files.length) {
                e.preventDefault();   // block pasting files
            }
        }
            }
    });






    $('#hindiBody').summernote({
        height: 280,
        toolbar: [],
        disableResizeEditor: true

    }).summernote('disable');  // makes it readonly;

    function uploadInlineImage(file, editorSelector) {
        let formData = new FormData();
        formData.append("file", file);

        $.ajax({
            url: '../controllers/ajax/ajax_upload_inline_image.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (url) {
                $(editorSelector).summernote('insertImage', url);
            },
            error: function () {
                alert('Image upload failed.');
            }
        });
    }





    $('#convertBtn').on('click', function () {
    let content = $('#emailBody').summernote('code');
    if (!content || content === '<p><br></p>') {
        alert("Please enter some content.");
        return;
    }

    $('#convertBtn').prop('disabled', true).text('Converting...');

    $.ajax({
        url: '../controllers/ajax/ajax_translate_text.php',
        type: 'POST',
        dataType: 'json',
        data: {
            text: content,
            target_lang: 'hi'
        },
        success: function (response) {
            if (response.success) {
                $('#hindiBody').summernote('code', response.translated);
            } else {
                alert(response.message || "Translation failed.");
            }
        },
        error: function (xhr) {
            alert("Translation failed: " + xhr.status);
        },
        complete: function () {
            $('#convertBtn').prop('disabled', false).text('Convert to Hindi');
        }
    });
});

// // Block all drag events inside the editable div
// $(document).on('dragenter dragover drop', '.note-editable', function(e) {
//     e.preventDefault();
//     e.stopPropagation();
//     e.originalEvent.dataTransfer.dropEffect = 'none'; // 🚫 show "not-allowed" cursor
//     return false;
// });


// Block inside Summernote editable only
// $(document).on('dragover drop', '.note-editable', function(e) {
//     e.preventDefault();
//     e.stopPropagation();
//     return false;
// });



// Stop Chrome "Drag image or text here" everywhere except attachment drop area
// ['dragenter','dragover','dragleave','drop'].forEach(evt => {
//     window.addEventListener(evt, function(e) {
//         // Allow only inside #attachmentDropArea
//         if (e.target.closest('#attachmentDropArea')) {
//             return; // Let your custom code handle it
//         }
//         e.preventDefault();
//         e.stopPropagation();
//     }, false);
// });


});



</script>
    <script>
// // // Disable Firefox/Chrome built-in drag overlay globally
// ['dragenter','dragover','dragleave','drop'].forEach(evt => {
//     window.addEventListener(evt, function(e) {
//         // allow only inside the attachment drop area
//         if (!e.target.closest('#attachmentDropArea')) {
//             e.preventDefault();
//             e.stopPropagation();
//         }
//     }, true); // ⚠️ use capture = true so Firefox cancels early
// });


// const dropArea = document.getElementById('attachmentDropArea');

// Block Firefox overlay specifically on the box
['dragenter','dragover','dragleave','drop'].forEach(evt => {
    dropArea.addEventListener(evt, function(e) {
        e.preventDefault();
        e.stopPropagation();
    }, false);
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