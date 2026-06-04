<!-- Global Backdate OTP Modal -->

<div class="modal fade" id="backdateApprovalModal" tabindex="-1" role="dialog" aria-labelledby="backdateApprovalModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="backdateApprovalModalLabel">Backdate Approval Required</h5></div>
      <div class="modal-body">
            <div class="form-group">
          <label for="approvalEmail">Approval For </label>
<input type="text" id="page_name" class="form-control">
<input type="text" id="store_name" class="form-control" value="<?php echo $store_name; ?>">
<input type="text" id="store_mail_id" class="form-control" value="<?php echo $store_mail_id; ?>">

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

        <button type="button" class="btn btn-primary btn-block" id="sendOtpBtn">Send OTP</button>

        <div id="otpSection" style="display:none; margin-top: 15px;">
          <label for="otpCode">Enter OTP</label>
          <input type="text" class="form-control" id="otpCode" maxlength="6" required>
          <button type="button" class="btn btn-success btn-block mt-2" id="verifyOtpBtn">Verify OTP</button>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
 
$(document).ready(function() {
  $("#approvalEmail").on('change', function() {
    // $("#sendOtpBtn").prop("disabled", !$(this).val());

       $('#approver_email').select2({
            placeholder: "Select Approver",
            allowClear: true
        });


  });

  $("#sendOtpBtn").click(function() {
    alert("Hello");
    const page_name = $("#page_name").val();
    const selectedEmail = $("#approvalEmail").val();
    const emailSendBy = $("#store_mail_id").val();
    $.post('../controllers/send_otp_for_late_submission.php', { 
        email: selectedEmail,
        page: page_name,  // add page name dynamically 
        sendBy:emailSendBy
        }, function(response) {
      if (response === 'success') {
        alert("OTP sent to " + selectedEmail);
        $("#approvalEmail").prop('disabled', true);
        $("#sendOtpBtn").prop('disabled', true);
        $("#otpSection").show();
      } else {
        alert("Failed to send OTP.");
      }
    });
  });

  $("#verifyOtpBtn").click(function() {
    const otp = $("#otpCode").val().trim();
    $.post('../controllers/verify_otp_for_late_submission.php', { otp: otp }, function(response) {
      if (response === 'success') {
        alert("OTP Verified");
        $('#backdateApprovalModal').modal('hide');
        window.allowBackdateSubmit = true;
        $('#add_alterations_btn').prop('disabled', false);
      } else {
        alert("Invalid OTP");
      }
    });
  });
});
</script>
