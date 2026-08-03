<?php
	include("../inc/header.php");

    // Handle Quick SAED Enrollment if posted
    $message = "";
    if (isset($_POST['enroll_saed'])) {
        $pcm_id = intval($_POST['pcm_id']);
        $new_skill = intval($_POST['new_skill']);
        if ($pcm_id > 0 && $new_skill > 0) {
            mysqli_query($db_connect, "UPDATE corps_members SET saed_skill_id = $new_skill WHERE id = $pcm_id");
            $message = "PCM SAED Skill track updated successfully!";
        }
    }
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper clearfix">
				<div class="section_title">Skill Acquisition and Entrepreneurship Development (SAED) Module</div>

                <?php if (!empty($message)): ?>
                    <div style="background: #d4edda; color: #155724; padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                        <i class="fa fa-check-circle"></i> <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <!-- SAED Enrollment Box -->
                <div style="background: #fff; padding: 15px 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 20px;">
                    <h4 style="margin: 0 0 10px 0; color: #008751;"><i class="fa fa-wrench"></i> Quick SAED Enrollment / Reassignment</h4>
                    <form method="post" action="saed_module.php" style="display: flex; gap: 10px; align-items: center; margin: 0;">
                        <select name="pcm_id" style="flex: 2; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">-- Select Prospective Corps Member --</option>
                            <?php
                            $pcms = mysqli_query($db_connect, "SELECT c.id, c.state_code, c.last_name, c.first_name, s.skill_name FROM corps_members c LEFT JOIN saed_skills s ON c.saed_skill_id = s.skill_id ORDER BY c.state_code ASC");
                            while ($p = mysqli_fetch_assoc($pcms)) {
                                echo '<option value="'.$p['id'].'">'.$p['state_code'].' - '.$p['last_name'].' '.$p['first_name'].' (Current: '.$p['skill_name'].')</option>';
                            }
                            ?>
                        </select>
                        <select name="new_skill" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px;" required>
                            <option value="">-- Select SAED Vocation --</option>
                            <?php
                            $skills = mysqli_query($db_connect, "SELECT * FROM saed_skills ORDER BY skill_name ASC");
                            while ($s = mysqli_fetch_assoc($skills)) {
                                echo '<option value="'.$s['skill_id'].'">'.htmlspecialchars($s['skill_name']).'</option>';
                            }
                            ?>
                        </select>
                        <button type="submit" name="enroll_saed" style="background: #008751; color: #fff; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                            <i class="fa fa-save"></i> Enroll PCM
                        </button>
                    </form>
                </div>

                <!-- SAED Vocations Table -->
                <div style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd; text-align: left;">
                                <th style="padding: 12px;">Skill ID</th>
                                <th style="padding: 12px;">Vocation Track</th>
                                <th style="padding: 12px;">Lead Instructor</th>
                                <th style="padding: 12px;">Training Venue</th>
                                <th style="padding: 12px;">Duration</th>
                                <th style="padding: 12px; text-align: center;">Enrolled PCMs</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($db_connect, "SELECT * FROM saed_skills ORDER BY skill_id ASC");
                            if ($q && mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $sid = $row['skill_id'];
                                    $cnt = 0;
                                    $cq = mysqli_query($db_connect, "SELECT COUNT(*) as c FROM corps_members WHERE saed_skill_id = $sid");
                                    if ($cr = mysqli_fetch_assoc($cq)) $cnt = $cr['c'];
                                    ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 12px; font-weight: bold; color: #008751;">SAED-0<?php echo $sid; ?></td>
                                        <td style="padding: 12px;">
                                            <b><?php echo htmlspecialchars($row['skill_name']); ?></b><br>
                                            <small style="color: #666;"><?php echo htmlspecialchars($row['description']); ?></small>
                                        </td>
                                        <td style="padding: 12px;"><?php echo htmlspecialchars($row['instructor_name']); ?></td>
                                        <td style="padding: 12px;"><span style="background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-size: 12px;"><?php echo htmlspecialchars($row['training_venue']); ?></span></td>
                                        <td style="padding: 12px;"><?php echo htmlspecialchars($row['duration_hours']); ?> Hours</td>
                                        <td style="padding: 12px; text-align: center;">
                                            <span style="background: #8e44ad; color: #fff; padding: 5px 12px; border-radius: 20px; font-weight: bold;"><?php echo $cnt; ?> Enrolled</span>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="6" style="padding: 20px; text-align: center;">No SAED Vocations found.</td></tr>';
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
