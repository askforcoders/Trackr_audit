<?php
include 'connection.php'; // should set $conn = mysqli_connect(...)
include '../../includes/functions.php';

$id = sanitize_input($conn, $_POST['id']);

// Get exchange record
$sql1 = "SELECT * FROM exchange_records WHERE id = '$id'";
$result1 = mysqli_query($conn, $sql1);
$record = mysqli_fetch_assoc($result1);

// Get associated product details
$sql2 = "SELECT * FROM exchange_record_product_details WHERE record_id = '$id'";
$result2 = mysqli_query($conn, $sql2);

// Store all products into array
$products = [];
while ($row = mysqli_fetch_assoc($result2)) {
    $products[] = $row;
}
?>


<form method="POST" action="../controllers/exchange_edit.php" id="exchange_edit_form" autocomplete="off">
  <input type="hidden" name="record_id" value="<?= $record['id'] ?>">

  <div class="form-group row">
    <div class="col-md-4">
      <label>Date of Exchange</label>
      <input type="text" name="exchangeDate" class="form-control" value="<?= date('d-m-Y', strtotime($record['exchange_date'])) ?>" readonly required>
    </div>
    <div class="col-md-4">
      <label>Bill No</label>
      <input type="text" name="billNo" id="editBillNo" class="form-control" value="<?= htmlspecialchars($record['bill_no']) ?>" required>
    </div>
    <div class="col-md-4">
      <label>Bill Date</label>
      <input type="text" name="billDate" class="form-control" value="<?= date('d-m-Y', strtotime($record['bill_date'])) ?>" required>
    </div>
  </div>

  <div class="form-group row">
    <div class="col-md-4">
      <label>Credit Note</label>
      <input type="text" name="creditNote" id="editCreditNote" class="form-control" value="<?= htmlspecialchars($record['credit_note']) ?>" required>
    </div>
    <div class="col-md-4">
      <label>Gate Pass</label>
      <input type="text" name="gatePass" class="form-control" value="<?= htmlspecialchars($record['gate_pass']) ?>" required>
    </div>
    <div class="col-md-4">
      <label>Customer Mobile</label>
      <input type="text" name="customerMobile" id="editCustomerMobile" class="form-control" value="<?= $record['customer_mobile'] ?>" required>
    </div>
  </div>

  <table class="table table-bordered table-sm" id="editExchangeTable">
    <thead>
      <tr>
        <th>Barcode</th>
        <th>Reason</th>
        <th>Division</th>
        <th>Qty</th>
        <th>MRP</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $p): ?>
      <tr>
        <td><input type="text" name="barcode[]" value="<?= $p['barcode'] ?>" class="form-control" required></td>
        <td>
          <select name="exchangeReason[]" class="form-control" required>
            <option value="">Select Reason</option>
            <?php
              $reasons = ["Colour Fade", "Damage/Defective", "Offer Issue", "Colour Exchange", "Size Exchange", "Wrong Billing", "Oneclick Exchange", "Other"];
              foreach ($reasons as $reason) {
                  $selected = ($reason == $p['exchange_reason']) ? 'selected' : '';
                  echo "<option value='$reason' $selected>$reason</option>";
              }
            ?>
          </select>
        </td>
        <td>
          <select name="division[]" class="form-control" required>
            <option value="">Select Division</option>
            <?php
              $divisions = ["Mens", "Ladies", "Boys", "Girls", "Infant", "Footmart", "HomeMart", "Lifestyle", "Lifestyle NonApps", "Toys n Games", "Smart Gadgets", "FMCG Food", "FMCG Non Food", "FMCG Staple"];
              foreach ($divisions as $div) {
                  $selected = ($div == $p['division']) ? 'selected' : '';
                  echo "<option value='$div' $selected>$div</option>";
              }
            ?>
          </select>
        </td>
        <td><input type="number" name="exchangeQty[]" value="<?= $p['exchange_qty'] ?>" class="form-control" required></td>
        <td><input type="number" name="mrp[]" value="<?= $p['mrp'] ?>" class="form-control" required></td>
        <td><img src="../img/cancel.png" width="20px" class="removeRow"></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="text-right my-2">
    <button type="button" class="btn btn-secondary btn-sm" id="addMoreItem">+ Add Item</button>
  </div>

  <div class="form-group row">
    <div class="col-md-6">
      <label>Merchandise handed over to (after fixing sensor tag)</label>
      <input type="text" class="form-control" name="sensor_tag" value="<?= $record['sensor_tag'] ?>">
    </div>
    <div class="col-md-6">
      <label>Employee Code</label>
      <input type="text" class="form-control" name="empcode1" id="editEmpcode1" value="" required>
    </div>
  </div>

  <button type="submit" class="btn btn-block" style="background-color: #CD5D67; color:#fff;">Update</button>
</form>


<?php
if (isset($conn)) {
    mysqli_close($conn);
}

?>


