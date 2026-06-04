<?php
 include '../includes/check.php';
 include '../includes/functions.php';

 
 $expectedHeaders = ['employee_code', 'name', 'designation', 'category', 'status'];
 $user_category_id=3;
 
 if (isset($_FILES['employee_excel']['tmp_name'])) {
     $fileTmp = $_FILES['employee_excel']['tmp_name'];
 
     if (($handle = fopen($fileTmp, 'r')) !== false) {
         $headers = fgetcsv($handle);
         $headers = array_map('strtolower', array_map('trim', $headers));
 
         if ($headers !== $expectedHeaders) {
             echo "<div class='alert alert-danger'>? Header mismatch.</div>";
             fclose($handle);
             exit;
         }
 
         $excelCodes = [];
         $successInserts = 0;
         $successUpdates = 0;
         $skipped = 0;
 
         // Read all data
         $dataRows = [];
         while (($row = fgetcsv($handle)) !== false) {
             if (count($row) < 5) {
                 $skipped++;
                 continue;
             }
 
             $employee_code = trim($row[0]);
             $name          = trim($row[1]);
             $designation   = trim($row[2]);
             $category      = trim($row[3]);
             $status_raw    = trim($row[4]);
 
             // Skip rows with any empty required fields
             if (
                 empty($employee_code) ||
                 empty($name) ||
                 empty($designation) ||
                 empty($category)
             ) {
                 $skipped++;
                 continue;
             }
 
             // Normalize status
             $status = strtolower($status_raw) === 'inactive' ? 'Inactive' : 'Active';
 
             $excelCodes[] = $employee_code;
 
             $dataRows[] = [
                 'employee_code' => $employee_code,
                 'name' => $name,
                 'designation' => $designation,
                 'category' => $category,
                 'status' => $status
             ];
         }
 
         fclose($handle);
 
         // Step 1 + 2: Insert new or activate existing
         foreach ($dataRows as $row) {
             $employee_code = $row['employee_code'];
             $name = $row['name'];
             $designation = $row['designation'];
             $category = $row['category'];
 
             // Check if employee already exists
             $check = $conn->prepare("SELECT status FROM employee_code WHERE user_category_id=? AND employee_code = ?");
             $check->bind_param("ss", $user_category_id,$employee_code);
             $check->execute();
             $check->store_result();
 
             if ($check->num_rows > 0) {
                 $check->bind_result($existingStatus);
                 $check->fetch();
 
                //  if ($existingStatus == 0) {
                //      $update = $conn->prepare("UPDATE employee_code SET  user_category_id=?,status = 1, inactive_date_time = NULL WHERE employee_code = ?");
                //      $update->bind_param("ss", $user_category_id,$employee_code);
                //      $update->execute();
                //      $successUpdates++;
                //  }





                 // Always update fields and reactivate
    $update = $conn->prepare("UPDATE employee_code 
                              SET user_category_id = ?, 
                                  name = ?, 
                                  designation = ?, 
                                  category = ?, 
                                  status = 1, 
                                  inactive_date_time = NULL 
                              WHERE employee_code = ?");
    $update->bind_param("sssss", $user_category_id, $name, $designation, $category, $employee_code);
    $update->execute();
    $successUpdates++;




                 // If already active, skip  nothing to do
             } else {
                 // Insert new employee
                 $insert = $conn->prepare("INSERT INTO employee_code (user_category_id,employee_code, name, designation, category, status, row_created_on) VALUES (?,?, ?, ?, ?, 'Active', NOW())");
                 $insert->bind_param("sssss", $user_category_id,$employee_code, $name, $designation, $category);
                 $insert->execute();
                 $successInserts++;
             }
         }
 
         // Step 3: Deactivate employees not in Excel
         $safeCodes = "'" . implode("','", array_map([$conn, 'real_escape_string'], $excelCodes)) . "'";
         $deactivateSQL = "UPDATE employee_code 
                           SET status = 0, inactive_date_time = NOW() 
                           WHERE user_category_id='$user_category_id' AND employee_code NOT IN ($safeCodes)";
         $conn->query($deactivateSQL);
         $deactivated = $conn->affected_rows;
 
         // Final Output
         echo "<div class='alert alert-success'>
                 ? Inserted: <strong>$successInserts</strong><br>
                 ?? Reactivated: <strong>$successUpdates</strong><br>
                 ?? Deactivated (not in Excel): <strong>$deactivated</strong><br>
                 ?? Skipped (incomplete/invalid): <strong>$skipped</strong>
               </div>";
     } else {
         echo "<div class='alert alert-danger'>? Could not open CSV file.</div>";
     }
 } else {
     echo "<div class='alert alert-danger'>? No file uploaded.</div>";
 }
 





































































































// // Expected headers (in exact order)
// $expectedHeaders = ['employee_code', 'name', 'designation', 'category', 'status'];

// if (isset($_FILES['employee_excel']['tmp_name'])) {
//     $fileTmp = $_FILES['employee_excel']['tmp_name'];

//     if (($handle = fopen($fileTmp, 'r')) !== false) {
//         $headers = fgetcsv($handle); // read first row

//         // Normalize and check headers
//         $headers = array_map('strtolower', array_map('trim', $headers));
//         if ($headers !== $expectedHeaders) {
//             echo "<div class='alert alert-danger'>? Header mismatch.<br>
//                   Expected: <code>" . implode(' | ', $expectedHeaders) . "</code><br>
//                   Found: <code>" . implode(' | ', $headers) . "</code></div>";
//             fclose($handle);
//             exit;
//         }

//         $stmt = $conn->prepare("INSERT INTO employee_code (employee_code, name, designation, category, status, row_created_on) VALUES (?, ?, ?, ?, ?, NOW())");
//         $successCount = 0;

//         while (($row = fgetcsv($handle)) !== false) {
//             if (count(array_filter($row)) < 5) continue; // skip incomplete rows

//             $employee_code = trim($row[0]);
//             $name          = trim($row[1]);
//             $designation   = trim($row[2]);
//             $category      = trim($row[3]);
//             $status        = strtolower(trim($row[4])) === 'inactive' ? 'Inactive' : 'Active';

//             $stmt->bind_param("sssss", $employee_code, $name, $designation, $category, $status);
//             $stmt->execute();
//             $successCount++;
//         }

//         fclose($handle);
//         echo "<div class='alert alert-success'>? $successCount records imported successfully.</div>";

//     } else {
//         echo "<div class='alert alert-danger'>? Could not open the file.</div>";
//     }
// } else {
//     echo "<div class='alert alert-danger'>? No file uploaded.</div>";
// }
?>
