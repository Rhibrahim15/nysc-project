<?php
	include("../inc/header.php");

    // Handle Quick Assignment / Rebalance if posted
    $message = "";
    if (isset($_POST['assign_platoon'])) {
        $pcm_id = intval($_POST['pcm_id']);
        $new_platoon = intval($_POST['new_platoon']);
        if ($pcm_id > 0 && $new_platoon >= 1 && $new_platoon <= 10) {
            mysqli_query($db_connect, "UPDATE corps_members SET platoon_number = $new_platoon WHERE id = $pcm_id");
            $message = "PCM Platoon assignment updated successfully!";
        }
    }
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper clearfix">
				<div class="section_title">Platoon &amp; Community Development Service (CDA) Management</div>

                <?php if (!empty($message)): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                        <i class="fa fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- Platoon Assignment Box -->
                <div style="background: #fff; padding: 15px 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
                    <h4 style="margin: 0 0 10px 0; color: #008751;"><i class="fa fa-exchange"></i> Quick Platoon Reassignment</h4>
                    <form method="post" action="platoon_manage.php" style="display: flex; gap: 10px; align-items: center; margin: 0;">
                        <select name="pcm_id" style="flex: 2; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">-- Select Prospective Corps Member --</option>
                            <?php
                            $pcms = mysqli_query($db_connect, "SELECT id, state_code, last_name, first_name, platoon_number FROM corps_members ORDER BY state_code ASC");
                            while ($p = mysqli_fetch_assoc($pcms)) {
                                echo '<option value="'.$p['id'].'">'.$p['state_code'].' - '.$p['last_name'].' '.$p['first_name'].' (Current: Platoon '.$p['platoon_number'].')</option>';
                            }
                            ?>
                        </select>
                        <select name="new_platoon" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">-- New Platoon --</option>
                            <?php for($i=1; $i<=10; $i++): ?>
                                <option value="<?php echo $i; ?>">Platoon <?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" name="assign_platoon" style="background: #008751; color: #fff; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                            <i class="fa fa-save"></i> Update Platoon
                        </button>
                    </form>
                </div>

                <!-- Platoons Table -->
                <div style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd; text-align: left;">
                                <th style="padding: 12px;">#</th>
                                <th style="padding: 12px;">Platoon Name</th>
                                <th style="padding: 12px;">Platoon Officer</th>
                                <th style="padding: 12px;">CDA Group</th>
                                <th style="padding: 12px;">Meeting / Parade Location</th>
                                <th style="padding: 12px; text-align: center;">Assigned PCMs</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($db_connect, "SELECT * FROM platoons ORDER BY platoon_number ASC");
                            if ($q && mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $pno = $row['platoon_number'];
                                    $cnt = 0;
                                    $cq = mysqli_query($db_connect, "SELECT COUNT(*) as c FROM corps_members WHERE platoon_number = $pno");
                                    if ($cr = mysqli_fetch_assoc($cq)) $cnt = $cr['c'];
                                    ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px; font-weight: bold; color: #008751;">Platoon <?php echo $pno; ?></td>
                                        <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($row['platoon_name']); ?></td>
                                        <td style="padding: 12px;"><?php echo htmlspecialchars($row['platoon_officer']); ?></td>
                                        <td style="padding: 12px;"><span style="background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 12px;"><?php echo htmlspecialchars($row['cda_group']); ?></span></td>
                                        <td style="padding: 12px;"><?php echo htmlspecialchars($row['meeting_location']); ?></td>
                                        <td style="padding: 12px; text-align: center;">
                                            <span style="background: #008751; color: #fff; padding: 5px 12px; border-radius: 20px; font-weight: bold;"><?php echo $cnt; ?> PCMs</span>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" style="padding: 20px; text-align: center;">No Platoon data found.</td></tr>';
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
