<?php
	include("../inc/header.php");

    // Handle Quick Approve / Reject action
    $message = "";
    if (isset($_GET['action']) && isset($_GET['req_id'])) {
        $req_id = intval($_GET['req_id']);
        $act = trim($_GET['action']);
        if ($act === 'approve') {
            mysqli_query($db_connect, "UPDATE relocation_requests SET status = 'Approved', admin_remarks = 'Request verified and approved by Camp Directorate.' WHERE request_id = $req_id");
            $message = "Relocation Request #" . $req_id . " marked as APPROVED.";
        } elseif ($act === 'reject') {
            mysqli_query($db_connect, "UPDATE relocation_requests SET status = 'Rejected', admin_remarks = 'Request declined due to insufficient supporting documents.' WHERE request_id = $req_id");
            $message = "Relocation Request #" . $req_id . " marked as REJECTED.";
        }
    }

    // Handle new request submission
    if (isset($_POST['submit_relocation'])) {
        $pcm_id = intval($_POST['pcm_id']);
        $target_state = mysqli_real_escape_string($db_connect, trim($_POST['target_state']));
        $reason_cat = mysqli_real_escape_string($db_connect, trim($_POST['reason_category']));
        $details = mysqli_real_escape_string($db_connect, trim($_POST['details']));
        $req_date = date('Y-m-d');

        if ($pcm_id > 0 && !empty($target_state)) {
            $pq = mysqli_query($db_connect, "SELECT state_code FROM corps_members WHERE id = $pcm_id LIMIT 1");
            if ($pr = mysqli_fetch_assoc($pq)) {
                $scode = $pr['state_code'];
                mysqli_query($db_connect, "INSERT INTO relocation_requests (corps_member_id, state_code, current_state, target_state, reason_category, details, status, request_date, admin_remarks) VALUES ($pcm_id, '$scode', 'FCT Abuja', '$target_state', '$reason_cat', '$details', 'Pending', '$req_date', 'Under administrative review')");
                $message = "New relocation request logged for " . $scode . "!";
            }
        }
    }
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper clearfix">
				<div class="section_title">Redeployment &amp; Relocation Request Management</div>

                <?php if (!empty($message)): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                        <i class="fa fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Log New Relocation Request -->
                <div style="background: #fff; padding: 15px 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
                    <h4 style="margin: 0 0 10px 0; color: #008751;"><i class="fa fa-plus-circle"></i> Log New Relocation / Redeployment Request</h4>
                    <form method="post" action="relocation_req.php" style="display: flex; gap: 10px; flex-wrap: wrap; margin: 0;">
                        <select name="pcm_id" style="flex: 2; min-width: 200px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">-- Select Prospective Corps Member --</option>
                            <?php
                            $pcms = mysqli_query($db_connect, "SELECT id, state_code, last_name, first_name FROM corps_members ORDER BY state_code ASC");
                            while ($p = mysqli_fetch_assoc($pcms)) {
                                echo '<option value="'.$p['id'].'">'.$p['state_code'].' - '.$p['last_name'].' '.$p['first_name'].'</option>';
                            }
                            ?>
                        </select>
                        <select name="reason_category" style="flex: 1; min-width: 150px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="Medical Grounds">Medical Grounds</option>
                            <option value="Marital Grounds">Marital Grounds</option>
                            <option value="Security Grounds">Security Grounds</option>
                        </select>
                        <input type="text" name="target_state" placeholder="Target State (e.g., Lagos State)" style="flex: 1; min-width: 150px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <input type="text" name="details" placeholder="Supporting Details / Reason..." style="flex: 2; min-width: 250px; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <button type="submit" name="submit_relocation" style="background: #008751; color: #fff; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                            <i class="fa fa-paper-plane"></i> Log Request
                        </button>
                    </form>
                </div>

                <!-- Relocation Requests Table -->
                <div style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd; text-align: left;">
                                <th style="padding: 12px;">Req ID</th>
                                <th style="padding: 12px;">PCM &amp; State Code</th>
                                <th style="padding: 12px;">Category / Target</th>
                                <th style="padding: 12px;">Supporting Details</th>
                                <th style="padding: 12px;">Date</th>
                                <th style="padding: 12px;">Status</th>
                                <th style="padding: 12px; text-align: right;">Review Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($db_connect, "SELECT r.*, c.first_name, c.last_name, c.platoon_number FROM relocation_requests r LEFT JOIN corps_members c ON r.corps_member_id = c.id ORDER BY r.request_id DESC");
                            if ($q && mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $st = $row['status'];
                                    $bg = ($st == 'Approved') ? '#27ae60' : (($st == 'Rejected') ? '#c0392b' : '#e67e22');
                                    ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px; font-weight: bold;">#00<?php echo $row['request_id']; ?></td>
                                        <td style="padding: 12px;">
                                            <b style="color: #008751;"><?php echo htmlspecialchars($row['state_code']); ?></b><br>
                                            <?php echo htmlspecialchars($row['last_name']." ".$row['first_name']); ?>
                                        </td>
                                        <td style="padding: 12px;">
                                            <b><?php echo htmlspecialchars($row['reason_category']); ?></b><br>
                                            <small style="color: #666;">To: <?php echo htmlspecialchars($row['target_state']); ?></small>
                                        </td>
                                        <td style="padding: 12px;">
                                            <?php echo htmlspecialchars($row['details']); ?><br>
                                            <small style="color: #888;"><i>Remark: <?php echo htmlspecialchars($row['admin_remarks']); ?></i></small>
                                        </td>
                                        <td style="padding: 12px;"><?php echo $row['request_date']; ?></td>
                                        <td style="padding: 12px;">
                                            <span style="background: <?php echo $bg; ?>; color: #fff; padding: 4px 8px; border-radius: 3px; font-size: 11px;"><?php echo $st; ?></span>
                                        </td>
                                        <td style="padding: 12px; text-align: right;">
                                            <?php if ($st === 'Pending'): ?>
                                                <a href="relocation_req.php?action=approve&req_id=<?php echo $row['request_id']; ?>" class="btn" style="background: #27ae60; color: #fff; padding: 4px 8px; text-decoration: none; border-radius: 3px; font-size: 11px; margin-right: 5px;">
                                                    <i class="fa fa-check"></i> Approve
                                                </a>
                                                <a href="relocation_req.php?action=reject&req_id=<?php echo $row['request_id']; ?>" class="btn" style="background: #c0392b; color: #fff; padding: 4px 8px; text-decoration: none; border-radius: 3px; font-size: 11px;">
                                                    <i class="fa fa-times"></i> Reject
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #666; font-size: 12px;">Reviewed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" style="padding: 20px; text-align: center;">No Relocation Requests found.</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</section>
</body>
</html>
