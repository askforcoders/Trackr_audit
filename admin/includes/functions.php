<?php
function singleRowFromTable($conn, $sql, $col_required){

	if($row=mysqli_fetch_array(mysqli_query($conn,$sql))){
    return $row[$col_required];
  }
  else{
   return "N.A.";
  }



}




function formatTimestamp($ts) {
    if ($ts == '0000-00-00 00:00:00' || empty($ts)) return '-';
    $timestamp = strtotime($ts);
    $hour = date('H', $timestamp);
    $minute = date('i', $timestamp);
    return ($hour == '00' && $minute == '00') ? date('d-M-Y', $timestamp) : date('d-M-Y h:i A', $timestamp);
}




function formatMinutesToHrMin($minutes) {
    $hr = floor(abs($minutes) / 60);
    $min = abs($minutes) % 60;

    $formatted = '';
    if ($minutes < 0) $formatted .= '-'; // show negative deficit

    if ($hr > 0) {
        $formatted .= $hr . ' hr';
    }
    if ($min > 0 || $hr == 0) {
        if ($hr > 0) $formatted .= ' ';
        $formatted .= $min . ' min';
    }

    return $formatted;
}


function sanitize_input($conn,$data){
	
  $data = mysqli_real_escape_string($conn,$data);
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  $data = strip_tags($data);
  return $data;
  }



function fetch_data($conn,$table_name,$id,$condition_id)
{
  $sql = "SELECT * FROM $table_name WHERE $id='$condition_id' ";
  $query = mysqli_query($conn,$sql);
  $row = mysqli_fetch_array($query);
  return $row;
}


function dateForm($dateStr){
	return date('d M, y h:i a', strtotime($dateStr));
  }
  
  function dateForm1($dateStr){
	return date('d M, y', strtotime($dateStr));
  }
  



function find_stock_transfer_reason($conn, $transfer_reason_id, $transfer_reason_supporting_id)
{
  $reason="";
  $supporting_document="";

  if($transfer_reason_id==1){
    $reason="Sale";
    // query to find sale reason
    $supporting_document="Stock reduced via Sale";
  }
  elseif ($transfer_reason_id==2){
    $reason="Sale Return";
    // query to find sale return reason
    $supporting_document="Sale Return via Issued credit Note No. - YYY";
  }
  elseif ($transfer_reason_id==3){
    $reason="Purchase";
    // query to find purchase reason
    $purchase=fetch_data($conn,"purchase_details","id",$transfer_reason_supporting_id);

    $supporting_document="Purchase via Purchase Order No. - ".$purchase["po_no"];
  }
  elseif ($transfer_reason_id==4){
    $reason="Purchase Return";
    // query to find purchase return reason
    $supporting_document="Purchase Return via Issued debit Note No. -AAA ";
  }
  elseif ($transfer_reason_id==5){
    $reason="Items Scrapped";
    // query to find scrapped reason
    $supporting_document="N.A.";
  }
  elseif ($transfer_reason_id==6){
    $reason="Items Damaged";
    // query to find scrapped reason
    $supporting_document="N.A.";
  }
  elseif ($transfer_reason_id==7){
    $reason="Lost-in-transit";
    // query to find scrapped reason
    $supporting_document="N.A.";
  }
  elseif ($transfer_reason_id==8){
    $reason="Fraud";
    // query to find scrapped reason
    $supporting_document="N.A.";
  }
  elseif ($transfer_reason_id==9){
    $reason="Assembly";
    // query to find assembly details and its details
    $supporting_document="Assembly";
  }



  elseif ($transfer_reason_id==10){
    $reason="Opening Stock";
    // query to find assembly details and its details
    $supporting_document="Opening Stock Entry";
  }

  elseif ($transfer_reason_id==11){
    $reason="Stock Shifting";
    // query to find assembly details and its details
    $supporting_document="Stock Shifting";
  }


  return array('reason'=>$reason, 'support'=>$supporting_document);
}



function find_stock_quantity($conn, $item_id,$item_type)
{

$in=0;
$out=0;

$sql="SELECT * FROM stock_transfer_location WHERE item_id='$item_id' AND item_type='$item_type'";
$result=mysqli_query($conn,$sql);
 while($row=mysqli_fetch_array($result)){
  
 
  $inventory_transfer_id=$row['inventory_transfer_id'];
  if($item_type==1){
    $table_name="item";
  }elseif($item_type==2){
      $table_name="product";
  }

 $base_uom_id_original= fetch_data($conn,$table_name,"id",$item_id);

  $stock_uom_id=$row["uom_id"];

if($stock_uom_id!=$base_uom_id_original["uom_id"]){
$uom_check=  stock_interchange_uom_qty($conn, $stock_uom_id, $row['quantity'], $base_uom_id_original["uom_id"]);
}
else{
$uom_check=$row['quantity'];
$uom_name="";
}




if($row['transfer_type']==1){
  $in+=$uom_check ;
}
elseif($row['transfer_type']==2){
  $out+=$uom_check;
}

$uom_name=fetch_data($conn,"uom","id",$base_uom_id_original['uom_id']);
$uom=$uom_name["uom_name"];

}
$stock= ($in-$out);

if($stock>0){
$uom_data_check=$uom;
}else{
  $uom_base_of_item=check_item_or_product_data($conn,$item_id,$item_type);

  $uom_data_check=$uom_base_of_item["uom_name"];
}


$data_array=array('in'=>$in, 'out'=>$out,'total'=>$stock,'uom_name'=>$uom_data_check);
// echo serialize($data_array);
return $data_array;



}






function find_stock_quantity_from_location_id($conn, $item_id,$item_type, $location_id){

  $in=0;
  $out=0;

  $sql="SELECT * FROM stock_transfer_location WHERE item_id='$item_id' AND item_type='$item_type' AND location_id='$location_id'";
  $result=mysqli_query($conn,$sql);

  if(mysqli_num_rows($result)>0){
   while($row=mysqli_fetch_array($result)){
    
   
    $inventory_transfer_id=$row['inventory_transfer_id'];
    if($item_type==1){
      $table_name="item";
    }elseif($item_type==2){
        $table_name="product";
    }

   $base_uom_id_original= fetch_data($conn,$table_name,"id",$item_id);

    $stock_uom_id=$row["uom_id"];

if($stock_uom_id!=$base_uom_id_original["uom_id"]){
  $uom_check=  stock_interchange_uom_qty($conn, $stock_uom_id, $row['quantity'], $base_uom_id_original["uom_id"]);
}
else{
  $uom_check=$row['quantity'];
  $uom_name="";
}
 $uom_name=fetch_data($conn,"uom","id",$base_uom_id_original['uom_id']);
 $uom=$uom_name["uom_name"];



  if($row['transfer_type']==1){
    $in+=$uom_check ;
  }
  elseif($row['transfer_type']==2){
    $out+=$uom_check;
    
  }

}
$stock= ($in-$out);
$data_array=array('in'=>$in, 'out'=>$out,'total'=>$stock,'uom_name'=>$uom);

  }

  else{

    $product= check_item_or_product_data($conn,$item_id,$item_type);


    $data_array=array('in'=>'0', 'out'=>'0','total'=>'0','uom_name'=>$product['uom_name']);
  }
return $data_array;


}


function uom($conn,$uomId,$t){
  $val="";
$sqlBaseSame=mysqli_query($conn,"SELECT * FROM `uom_conversion_setting` WHERE form_unit_source='$uomId' OR to_unit_source='$uomId'");

while($rowOp=mysqli_fetch_array($sqlBaseSame)){

    $unitName=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$uomId'", "uom_name");


    if($rowOp['form_unit_source']==$uomId){

        $to_unit_id=$rowOp['to_unit_source'];
        $to_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$to_unit_id'", "uom_name");
        $to_unit_value=$rowOp['to_unit_value'];

        $from_unit_value=$rowOp['form_unit_value'];
        $val=  $to_unit_value*$t." ".$to_unit_name;

    }


    if($rowOp['to_unit_source']==$uomId){

        $from_unit_id=$rowOp['form_unit_source'];
        $from_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$from_unit_id'", "uom_name");
        $from_unit_value=$rowOp['form_unit_value'];

        $to_unit_value=$rowOp['to_unit_value'];
        $val= $from_unit_value*$t." ".$from_unit_name;

    }
}

return $val; 
}



function find_item_base_uom($conn, $item_id, $item_type){
  if($item_type==1){
    $table_name="item";
    $sql="SELECT * FROM item WHERE id='$item_id'";
  }elseif($item_type==2){
      $table_name="product";
      $sql="SELECT * FROM product WHERE id='$item_id'";
  }

  $rs=mysqli_query($conn,$sql);

  if(mysqli_num_rows($rs)>0){
    $row=mysqli_fetch_array($sql);
    $uom_id=$row["uom_id"];
    $base_uom_name_original= fetch_data($conn,"uom","id",$uom_id);
    // $base_uom_name_original["uom_name"];
    return array( $uom_id, $base_uom_name_original["uom_name"]);
    
  }else{
    return array("0", "0");
  }

  
 }






function findConversionSetting($conn, $source_uom_id, $target_uom_id){


  $retStr="";
  $conoption1=mysqli_query($conn,"SELECT * FROM uom_conversion_setting WHERE form_unit_source='$source_uom_id' AND to_unit_source='$target_uom_id'");

  if(mysqli_num_rows($conoption1)==1){
      $rowOp=mysqli_fetch_array($conoption1);

      $from_unit_id=$rowOp['form_unit_source'];
      $from_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$from_unit_id'", "uom_name");

      $to_unit_id=$rowOp['to_unit_source'];
      $to_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$to_unit_id'", "uom_name");
      $retStr=$rowOp['form_unit_value']."-".$from_unit_id."-".$rowOp['to_unit_value']."-".$to_unit_id;
  }


  $conoption2=mysqli_query($conn,"SELECT * FROM uom_conversion_setting WHERE form_unit_source='$target_uom_id' AND to_unit_source='$source_uom_id'");

  if(mysqli_num_rows($conoption2)==1){
      $rowOp=mysqli_fetch_array($conoption2);

      $from_unit_id=$rowOp['form_unit_source'];
      $from_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$from_unit_id'", "uom_name");

      $to_unit_id=$rowOp['to_unit_source'];
      $to_unit_name=singleRowFromTable($conn, "SELECT * FROM uom WHERE id='$to_unit_id'", "uom_name");

      $retStr=$rowOp['to_unit_value']."-".$to_unit_id."-".$rowOp['form_unit_value']."-".$from_unit_id;
  }

return $retStr;

}




function stock_interchange_uom_qty($conn, $base_stock_uom_id, $base_quantity, $target_stock_uom_id){


  if($base_stock_uom_id!=$target_stock_uom_id){

    $conversionSettingStr=findConversionSetting($conn, $base_stock_uom_id, $target_stock_uom_id);

    $conversionSettingArray=explode("-",$conversionSettingStr);

    $source_uom_id=$conversionSettingArray[1];
    $source_uom_val=$conversionSettingArray[0];
    $target_uom_id=$conversionSettingArray[3];
    $target_uom_val=$conversionSettingArray[2];
  

  $valueOfSingleBaseUnitToTaget=$target_uom_val/$source_uom_val;
  $data= $valueOfSingleBaseUnitToTaget*$base_quantity;

  }else{
    $data= $base_quantity;
  }
  
  return  $data;
  
  }
  



  

function find_stock_quantity_recipe($conn, $item_id,$item_type,$need_qty,$uom_id){
    
  $in=0;
  $out=0;

  $sql="SELECT * FROM stock_transfer_location WHERE item_id='$item_id' AND item_type='$item_type'";
  $result=mysqli_query($conn,$sql);
   while($row=mysqli_fetch_array($result)){
    
   
    $inventory_transfer_id=$row['inventory_transfer_id'];
    if($item_type==1){
      $table_name="item";
    }elseif($item_type==2){
        $table_name="product";
    }

   $base_uom_id_original= fetch_data($conn,$table_name,"id",$item_id);

    $stock_uom_id=$row["uom_id"];

if($stock_uom_id!=$base_uom_id_original["uom_id"]){
  $uom_check=  stock_interchange_uom_qty($conn, $stock_uom_id, $row['quantity'], $base_uom_id_original["uom_id"]);
}
else{
  $uom_check=$row['quantity'];
  $uom_name="";
}
 $uom_name=fetch_data($conn,"uom","id",$base_uom_id_original["uom_id"]);
 $uom=$uom_name["uom_name"];



  if($row['transfer_type']==1){
    $in+=$uom_check ;
  }
  elseif($row['transfer_type']==2){
    $out+=$uom_check;
    
  }

}
$stock= ($in-$out);
$data_array=array('in'=>$in, 'out'=>$out,'total'=>$stock,'uom_name'=>$uom);
return $data_array;
}




// function stock_transfer_item_type_fetch_from_inventory_transfer_detail($conn,$item_id,$inventory_transfer_id)
// {
//   $sql = "SELECT * FROM inventory_transfer_details WHERE $inventory_transfer_id='$inventory_transfer_id' AND $item_id='$item_id' AND status='2'";
//   $query = mysqli_query($conn,$sql);
//   $row = mysqli_fetch_array($query);

//   $data = array('item_type' => $row["item_type"],
//                 'uom_id' => $row["uom_id"], 
//                 'qty' => $row["quantity"], 
//                 'transfer_type' => $row["transfer_type"], 
//                 'row_created_on' => $row["row_created_on"]);
//   return $data;
// }











function find_stock_quantity_recipe_location($conn, $item_id,$item_type,$need_qty,$uom_id,$location_id){
    
  $in=0;
  $out=0;

  $sql="SELECT * FROM stock_transfer_location WHERE item_id='$item_id' AND item_type='$item_type' AND location_id='$location_id'";
  $result=mysqli_query($conn,$sql);
   while($row=mysqli_fetch_array($result)){
    
   
    $inventory_transfer_id=$row['inventory_transfer_id'];
    if($item_type==1){
      $table_name="item";
    }elseif($item_type==2){
        $table_name="product";
    }

   $base_uom_id_original= fetch_data($conn,$table_name,"id",$item_id);
    $stock_uom_id=$row["uom_id"];

if($stock_uom_id!=$base_uom_id_original["uom_id"]){
  $uom_check=  stock_interchange_uom_qty($conn, $stock_uom_id, $row['quantity'], $base_uom_id_original["uom_id"]);
}
else{
  $uom_check=$row['quantity'];
  $uom_name="";
}

 $uom_name=fetch_data($conn,"uom","id",$base_uom_id_original["uom_id"]);
 $uom=$uom_name["uom_name"];



  if($row['transfer_type']==1){
    $in+=$uom_check ;
  }
  elseif($row['transfer_type']==2){
    $out+=$uom_check;
    
  }

}
$stock= ($in-$out);
$data_array=array('in'=>$in, 'out'=>$out,'total'=>$stock,'uom_name'=>$uom,'uom_id'=>$base_uom_id_original["uom_id"]);
return $data_array;
}




function inventory_transfer_status($conn,$status){
   if($status==1){
     $status_remark="<button type='button' class='btn btn-warning btn-block'>Pending</button>";
   }elseif($status==2){
    $status_remark="<button type='button' class='btn btn-success btn-block'>Accepted</button>";
   }elseif($status==3){
    $status_remark="<button type='button' class='btn btn-danger btn-block'>Discarded</button>";
   }
  return $status_remark;
}







function check_item_or_product_data($conn,$item_id,$item_type)
{

  if($item_type==1){
    $sql = "SELECT * FROM item WHERE id='$item_id'";
    $query = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($query);
    $uom_id=$row["uom_id"];
    $uom_details_array=fetch_data($conn,"uom","id",$uom_id);
    $data = array('uom_id' => $row["uom_id"], 'name' => $row["item"],'uom_name' => $uom_details_array["uom_name"]);
  
  }elseif($item_type==2){
    $sql = "SELECT * FROM product WHERE id='$item_id'";
    $query = mysqli_query($conn,$sql);
    $row = mysqli_fetch_array($query);
    $uom_id=$row["uom_id"];
    $uom_details_array=fetch_data($conn,"uom","id",$uom_id);
    $data = array('uom_id' => $row["uom_id"], 'name' => $row["name"],'uom_name' => $uom_details_array["uom_name"]);
  }

  return $data;
}







function uom_relation_data($conn,$uom_id){
$c=0;
$data_uom="";
$sql="SELECT * FROM uom_conversion_setting WHERE form_unit_source='$uom_id' OR to_unit_source='$uom_id'";
$result=mysqli_query($conn,$sql);
 while($row=mysqli_fetch_array($result)){

  $c++;
 
  $data =  fetch_data($conn,"uom","id",$uom_id);

  $data_uom.= "<option value='".$uom_id."' selected>". $data["uom_name"]."</option>";


if($row["form_unit_source"]==$uom_id){


    $to_unit_source = $row["to_unit_source"];
    $data =  fetch_data($conn,"uom","id",$to_unit_source);
      
    $data_uom.="<option value='".$row["to_unit_source"]."'>". $data["uom_name"]."</option>";

}elseif($row["to_unit_source"]==$uom_id){

  $form_unit_source = $row["form_unit_source"];
  $data =  fetch_data($conn,"uom","id",$form_unit_source);
    
    $data_uom.= "<option value='".$row["form_unit_source"]."'>". $data["uom_name"]."</option>";
}

}

return $data_uom;
 }






 
// // Function to calculate total working hours
// function calculateTotalTime($in_time, $out_time) {
//   if (empty($in_time) || empty($out_time)) {
//       return "N/A"; // Handle cases where times are not available
//   }

//   // Convert time strings into DateTime objects
//   $startTime = DateTime::createFromFormat('H:i:s', $in_time);
//   $endTime = DateTime::createFromFormat('H:i:s', $out_time);

//   // Check if conversion was successful
//   if (!$startTime || !$endTime) {
//       return "Invalid Time";
//   }

//   // Calculate the time difference
//   $interval = $startTime->diff($endTime);

//   // Format the total time as HH hours MM minutes
//   return sprintf("%02d Hours %02d Minutes", $interval->h, $interval->i);
// }





// above code problem is showing 00 hour 00 minute
// Function to calculate total working hours
function calculateTotalTime($in_time, $out_time) {
  if (empty($in_time) || empty($out_time)) {
      return "N/A"; // Handle cases where times are not available
  }

  // Convert time strings into DateTime objects
  $startTime = DateTime::createFromFormat('H:i:s', $in_time);
  $endTime = DateTime::createFromFormat('H:i:s', $out_time);

  // Check if conversion was successful
  if (!$startTime || !$endTime) {
      return "Invalid Time";
  }

  // Calculate the time difference
  $interval = $startTime->diff($endTime);

  // Generate output string based on available time values
  $output = [];

  if ($interval->h > 0) {
      $output[] = sprintf("%d Hours", $interval->h);
  }
  
  if ($interval->i > 0) {
      $output[] = sprintf("%d Minutes", $interval->i);
  }

  return !empty($output) ? implode(" ", $output) : "0 Minutes"; // If both are 0, return '0 Minutes'
}



function getPendingPacketsAndQty($conn, $dsd_record_id) { 
  
 
    // Query to get already processed total packets and quantity
    $sql1 = "SELECT 
                IFNULL(SUM(total_packets_grc), 0) AS tot_packets_already_grc_done,
                IFNULL(SUM(total_qty_grc), 0) AS tot_quantity_already_grc_done
             FROM dsd_inward_records_extention 
             WHERE dsd_records_id = '$dsd_record_id'";

    $res1 = mysqli_query($conn, $sql1);
    $row1 = mysqli_fetch_assoc($res1);

    $tot_packets_already_grc_done = $row1['tot_packets_already_grc_done'];
    $tot_quantity_already_grc_done = $row1['tot_quantity_already_grc_done'];

    // Query to get total_packets and total_qty_invoice from main record table
    $sql2 = "SELECT total_packets, total_qty_invoice FROM dsd_inward_records WHERE id = '$dsd_record_id'";
    $res2 = mysqli_query($conn, $sql2);

    if (mysqli_num_rows($res2) > 0) {
        $row2 = mysqli_fetch_assoc($res2);
        $total_packets = $row2["total_packets"];
        $total_qty_invoice = $row2["total_qty_invoice"];
    } else {
        return ["error" => "Record not found"];
    }

    // Calculate pending values
    $total_packets_pending = max(0, $total_packets - $tot_packets_already_grc_done);
    $total_qty_pending = max(0, $total_qty_invoice - $tot_quantity_already_grc_done);

    return [
        "total_packets_pending" => $total_packets_pending,
        "total_qty_pending" => $total_qty_pending
    ];
}




// Function to insert data into e_tract_action_history
function insertActionHistory($conn, $register_file_id, $emp_code, $row_created_on, $store_id, $status, $reason) {
  $query = "INSERT INTO `e_tract_action_history` 
            (`register_file_id`, `emp_code`, `row_created_on`, `store_id`, `status`, `reason`) 
            VALUES ('$register_file_id', '$emp_code', '$row_created_on', '$store_id', '$status', '$reason')";

  $result = mysqli_query($conn, $query);

  if ($result) {
      return "Data inserted successfully!";
  } else {
      return "Error: " . mysqli_error($conn);
  }
}






///////////////////////////////////////////////FOR RETAIL COMMUNICATION LANGUAGE CONVERTING////////////////////////


function translateText($originalMsg, $targetLangCode = 'hi') {
    $apiUrl = "https://translate.googleapis.com/translate_a/single?client=gtx&sl=auto&tl="
        . urlencode($targetLangCode) . "&dt=t&q=" . urlencode($originalMsg);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 seconds max
    $response = curl_exec($ch);
    curl_close($ch);

    if (!$response) return false;

    $data = json_decode($response, true);
    if (!isset($data[0])) return false;

    $translated = '';
    foreach ($data[0] as $part) {
        $translated .= $part[0];
    }

    return $translated;
}


function translateHTMLPreservingTags($html, $targetLang) {
    // Use Google Translate API or local model here
    // This version just mocks translation

    libxml_use_internal_errors(true); // suppress HTML5 tag warnings

    $doc = new DOMDocument();
    $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    
    $xpath = new DOMXPath($doc);

    foreach ($xpath->query('//text() [not(ancestor::script) and not(ancestor::style)]') as $node) {
        $original = $node->nodeValue;
        $translated = translateText($original, $targetLang); // Replace with your translation API
        $node->nodeValue = $translated;
    }

    $body = $doc->getElementsByTagName('body')->item(0);
    $innerHTML = '';
    foreach ($body->childNodes as $child) {
        $innerHTML .= $doc->saveHTML($child);
    }
    return $innerHTML;
}






function generateRCNumber($conn) {
    // Find last rc_number starting with 'RC'
    $sql = "SELECT rc_no FROM `retail_communication_demo` WHERE `rc_no` LIKE 'RC%' ORDER BY rc_no DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastRc = $row['rc_no'];

        // Extract last 5 digits as serial number
        $lastSerialStr = substr($lastRc, 2); // Remove 'RC' prefix
        $lastSerial = (int)$lastSerialStr;

        $newSerial = $lastSerial + 1;
    } else {
        // No previous record, start at 1
        $newSerial = 1;
    }

    // Format serial with leading zeros (5 digits)
    $serialFormatted = str_pad($newSerial, 5, '0', STR_PAD_LEFT);

    // Create new RC number
    $rcNumber = "RC" . $serialFormatted;

    return $rcNumber;
}



///////////////////////////////////////////////FOR RETAIL COMMUNICATION LANGUAGE CONVERTING END////////////////////////

?>