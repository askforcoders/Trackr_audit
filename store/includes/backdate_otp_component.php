<!-- Global Backdate OTP Modal -->

<div class="modal fade" id="backdateApprovalModal" tabindex="-1" role="dialog" aria-labelledby="backdateApprovalModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="backdateApprovalModalLabel">Backdate Approval Required</h5></div>
      <div class="modal-body">
            <div class="form-group">
          <label for="approvalEmail">Approval For </label>
<input type="text" id="page_name" class="form-control">
<input type="hidden" id="store_name" class="form-control" value="<?php echo $store_name; ?>">
<input type="hidden" id="store_mail_id" class="form-control" value="<?php echo $store_mail_id; ?>">

  </div> 


<div class="form-group">
<?php

if (isset($store_zone)) {
    $store_zone = mysqli_real_escape_string($conn, $store_zone);

    $sql = "SELECT rm_mail_id, zbh_mail FROM stores WHERE `zone` = '$store_zone' AND status = 1";
    $result = mysqli_query($conn, $sql);

    $emails = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['rm_mail_id']) && filter_var($row['rm_mail_id'], FILTER_VALIDATE_EMAIL)) {
            $emails['RM - '.$row['rm_mail_id']] = $row['rm_mail_id'];
        }
        if (!empty($row['zbh_mail']) && filter_var($row['zbh_mail'], FILTER_VALIDATE_EMAIL)) {
            $emails['ZBH - '.$row['zbh_mail']] = $row['zbh_mail'];
        }
    }

    if (!empty($emails)) {
        echo '<select class="form-control" name="approver_email" id="approver_email">';
        echo '<option value="">Select Approver</option>';
        foreach ($emails as $label => $mail) {
            echo '<option value="'.$mail.'">'.$label.'</option>';
        }
        echo '</select>';
    } else {
        echo '<select class="form-control"><option value="">No Valid Approver Found</option></select>';
    }
} else {
    echo '<select class="form-control"><option value="">Zone Not Provided</option></select>';
}

?>

</div>

        <button type="button" class="btn btn-primary btn-block" id="sendOtpBtn" style="background-color: #CD5D67; color:#fff;">Send OTP</button>

        <div id="otpSection" style="display:none; margin-top: 15px;">
          <label for="otpCode">Enter OTP</label>
          <input type="text" class="form-control" id="otpCode" maxlength="6" required>
          <small class="text-danger">OTP is valid for 5 minutes only</small>
          <button type="button" class="btn btn-success btn-block mt-2" id="verifyOtpBtn" style="background-color: #CD5D67; color:#fff;">Verify OTP</button>
        </div>

      </div>
    </div>
  </div>
</div>

<script>


 $("#sendOtpBtn").click(function() {
    var email = $("#approver_email").val();
    var page_name = $("#page_name").val();
    var store_id = <?= $store_id;?>;
    var store_name ="<?= $store_name;?>";
    if (!email) {
        alert("Select Email");
        return;
    }

    $.post("../controllers/send_otp_for_late_submission.php", {
        email: email,
        page: page_name,
        store_id: store_id,
        store_name:store_name
    }, function(response) {


      var data = JSON.parse(response);

    if(data.type === "otp_sent") {
        $("#approver_email").prop("disabled", true);
        $("#sendOtpBtn").hide();
        $("#otpSection").show();
    } else if (data.type === "otp_already_sent") {
        alert("OTP already sent recently to " + data.email);

          $("#approver_email").val(data.email);
        $("#approver_email").prop("disabled", true);
        $("#sendOtpBtn").hide();
        $("#otpSection").show();

    } else if (data.type === "invalid_email") {
        alert("Invalid email address.");
    } else {
        alert("Failed to send OTP.");
    }

    });
});



$("#verifyOtpBtn").click(function() {
    var otp = $("#otpCode").val();
    var store_id = <?= $store_id;?>;

    $.post("../controllers/verify_otp_for_late_submission.php",{
      otp: otp, store_id: store_id
    }, function(response) {

    response = response.trim();  // 👈 sanitize response
    console.log(response); // debugging
    
    if (response === "otp_verified") {
      alert("OTP Verified");
         $('#backdateApprovalModal').modal('hide');
        $('#add_alterations_btn').show();
    } else {
        alert("Invalid or expired OTP.");
         $('#backdateApprovalModal').modal('hide');
    }

    });
});


</script>
