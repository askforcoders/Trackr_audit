<?php
include '../includes/check.php';
include '../includes/functions.php';

$festive_view_id=$_GET["festive_view_id"];;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Festive Checklist View</title>
  <?php include '../includes/header.php'; ?>
  <?php include '../includes/navbar.php'; ?>
  <style>
    .question-card { border-bottom: 1px solid #ccc; padding: 10px 0; }
    .question-card strong { color: #333; }
    .highlight-row:hover { background-color: #f0f0f0; cursor: pointer; }
    #detailDisplay {
      max-height: 75vh;
    }

      .highlight-row:hover {
      background-color: #f0f0f0;
      cursor: pointer;
    }
  
    .answer-yes { color: green; font-weight: bold; }
    .answer-no { color: red; font-weight: bold; }
    .answer-na { color: gray; font-weight: bold; }


 .list-group-item.active-green {
    background-color: #91171f !important;
    border-color: #ffff !important;
    color: #ffff;
  }



    #submissionListWrapper::-webkit-scrollbar {
    width: 8px;
  }

  #submissionListWrapper::-webkit-scrollbar-thumb {
    background-color: #ccc;
    border-radius: 4px;
  }

  #submissionListWrapper::-webkit-scrollbar-track {
    background-color: #91171f;
  }
  </style>
</head>
<body>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4" style="margin-bottom:100px;">
  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="pageHeading h2">Festive Checklist</h1>
  </div>

  <div class="mt-4">
    <div class="row">
      
      <!-- Left List -->
  

<div class="col-md-4">
  <div id="submissionListWrapper" style="max-height: 75vh; overflow-y: auto; border: 1px solid #ddd; border-radius: 4px;">
    <div id="submissionList" class="list-group">
      <!-- List items will be loaded here dynamically -->
    </div>
  </div>

 <!-- Footer-style Pagination inside the column -->
  <!-- <nav class="mt-2">
    <ul class="pagination pagination-sm justify-content-center mb-0" id="paginationControls"></ul>
  </nav> -->

 <!-- Fixed Footer-style Pagination -->
  <nav class="mt-2" style="border-top: 1px solid #ccc; padding-top: 5px;">
    <ul class="pagination pagination-sm justify-content-center mb-0" id="paginationControls"></ul>
  </nav>
</div>

      <!-- Right Details -->
      <div class="col-md-8">
        <div id="detailDisplay">
          <p class="text-muted">Select a submission on the left to view details.</p>
        </div>
      </div>

    </div>
  </div>
</main>

<script>

function fetchDetails(id) {
  const display = document.getElementById('detailDisplay');
  display.innerHTML = '<div class="text-info">Loading...</div>';

  fetch('../controllers/ajax/ajax_fetch_checklist_details.php?id=' + id)
    .then(response => response.text())
    .then(html => {
      display.innerHTML = html;
    })
    .catch(error => {
      display.innerHTML = '<div class="text-danger">Error loading data.</div>';
      console.error(error);
    });
}





function loadSubmissionList(page = 1) {
    const currentStoreId = <?php echo json_encode($current_store_id); ?>;
  fetch(`../controllers/ajax/ajax_fetch_festive_submission_list.php?page=${page}&current_store_id=${currentStoreId}`)
    .then(res => res.text())
    .then(html => {
      const [listHtml, paginationHtml] = html.split('<!--SPLIT-->');
      document.getElementById('submissionList').innerHTML = listHtml;
      document.getElementById('paginationControls').innerHTML = paginationHtml;

      // Highlight selected item
      document.querySelectorAll('#submissionList .list-group-item').forEach(item => {
        item.addEventListener('click', function () {
          document.querySelectorAll('#submissionList .list-group-item').forEach(el => {
            el.classList.remove('active-green');
          });
          this.classList.add('active-green');
          const id = this.dataset.id;
          fetchDetails(id); // your detail view logic
        });
      });

      // Pagination links
      document.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', function (e) {
          e.preventDefault();
          const newPage = this.dataset.page;
          loadSubmissionList(newPage);
        });
      });
    });
}

document.addEventListener('DOMContentLoaded', function () {
  loadSubmissionList(); // Initial load

  var festive_view_id="<?php echo $festive_view_id;?>";
  console.log(festive_view_id);
   fetchDetails(festive_view_id); // your detail view logic

});
</script>
</body>
</html>
