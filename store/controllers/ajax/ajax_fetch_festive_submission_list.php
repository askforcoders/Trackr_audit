<?php
include 'connection.php';

$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$current_store_id = isset($_GET['current_store_id']) ? intval($_GET['current_store_id']) : 0;

// Count total entries
$totalQuery = "SELECT COUNT(*) as total FROM festive_checklist_for_store fcs
JOIN registers r ON fcs.festive_category_id = r.id
WHERE fcs.status = 1 AND r.register_category = 3 AND fcs.store_id = '$current_store_id'";
$totalRes = mysqli_query($conn, $totalQuery);
$totalRows = mysqli_fetch_assoc($totalRes)['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch paginated list
$sql = "SELECT fcs.id, fcs.festive_date, r.register_name 
        FROM festive_checklist_for_store fcs
        JOIN registers r ON fcs.festive_category_id = r.id
        WHERE fcs.status = 1 AND r.register_category = 3 AND fcs.store_id='$current_store_id'
        ORDER BY fcs.id DESC
        LIMIT $limit OFFSET $offset";
$res = mysqli_query($conn, $sql);

$html = '';
while ($row = mysqli_fetch_assoc($res)) {
  $html .= "<a href='#' class='list-group-item list-group-item-action' data-id='{$row['id']}'>
              <strong>" . html_entity_decode($row['register_name']) . "</strong><br>
              <small class='text-muted'>Date: " . date('d-m-Y', strtotime($row['festive_date'])) . "</small>
            </a>";
}

// Pagination
$pagination = '';
for ($p = 1; $p <= $totalPages; $p++) {
  $active = ($p == $page) ? 'active' : '';
  $pagination .= "<li class='page-item $active'>
                    <a href='#' class='page-link' data-page='$p'>$p</a>
                  </li>";
}

// Combine and split
echo $html . "<!--SPLIT--><ul class='pagination pagination-sm'>$pagination</ul>";
