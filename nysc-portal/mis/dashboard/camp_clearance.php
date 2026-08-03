<?php
	include("../inc/header.php");

    // Handle Quick Clearance Action if submitted via GET/POST
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $pcm_id = intval($_GET['id']);
        $act = trim($_GET['action']);
        if ($act === 'verify_all') {
            mysqli_query($db_connect, "UPDATE corps_members SET callup_verified=1, medicals_verified=1, biometrics_verified=1, clearance_status='Cleared' WHERE id=$pcm_id");
        } elseif ($act === 'toggle_callup') {
            mysqli_query($db_connect, "UPDATE corps_members SET callup_verified = 1 - callup_verified WHERE id=$pcm_id");
        } elseif ($act === 'toggle_med') {
            mysqli_query($db_connect, "UPDATE corps_members SET medicals_verified = 1 - medicals_verified WHERE id=$pcm_id");
        } elseif ($act === 'toggle_bio') {
            mysqli_query($db_connect, "UPDATE corps_members SET biometrics_verified = 1 - biometrics_verified WHERE id=$pcm_id");
        }
        // Auto update status
        mysqli_query($db_connect, "UPDATE corps_members SET clearance_status='Cleared' WHERE callup_verified=1 AND medicals_verified=1 AND biometrics_verified=1");
        mysqli_query($db_connect, "UPDATE corps_members SET clearance_status='In Progress' WHERE (callup_verified=1 OR medicals_verified=1 OR biometrics_verified=1) AND (callup_verified=0 OR medicals_verified=0 OR biometrics_verified=0)");
        mysqli_query($db_connect, "UPDATE corps_members SET clearance_status='Pending' WHERE callup_verified=0 AND medicals_verified=0 AND biometrics_verified=0");
        header("Location: camp_clearance.php");
        exit;
    }

    // Stats
    $total = 0; $cleared = 0; $pending = 0;
    $res1 = mysqli_query($db_connect, "SELECT COUNT(*) as c FROM corps_members");
    if ($r = mysqli_fetch_assoc($res1)) $total = $r['c'];
    $res2 = mysqli_query($db_connect, "SELECT COUNT(*) as c FROM corps_members WHERE clearance_status='Cleared'");
    if ($r = mysqli_fetch_assoc($res2)) $cleared = $r['c'];
    $pending = $total - $cleared;
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper clearfix">
				<div class="section_title">Camp Clearance &amp; Verification Portal (3-Point Check)</div>
				
                <div style="display: flex; gap: 15px; margin: 15px 0;">
                    <div style="flex: 1; background: #fff; padding: 15px; border-left: 4px solid #008751; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0; color: #555;">Total Registered PCMs</h4>
                        <h2 style="margin: 5px 0; color: #008751;"><?php echo $total; ?></h2>
                    </div>
                    <div style="flex: 1; background: #fff; padding: 15px; border-left: 4px solid #27ae60; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0; color: #555;">Fully Cleared</h4>
                        <h2 style="margin: 5px 0; color: #27ae60;"><?php echo $cleared; ?></h2>
                    </div>
                    <div style="flex: 1; background: #fff; padding: 15px; border-left: 4px solid #e67e22; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                        <h4 style="margin: 0; color: #555;">Pending Clearance</h4>
                        <h2 style="margin: 5px 0; color: #e67e22;"><?php echo $pending; ?></h2>
                    </div>
                </div>

                <div style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                    <table class="table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd; text-align: left;">
                                <th style="padding: 12px;">State Code</th>
                                <th style="padding: 12px;">PCM Name</th>
                                <th style="padding: 12px; text-align: center;">1. Call-Up / Result</th>
                                <th style="padding: 12px; text-align: center;">2. Medical Cert</th>
                                <th style="padding: 12px; text-align: center;">3. Biometrics / Kit</th>
                                <th style="padding: 12px;">Status</th>
                                <th style="padding: 12px; text-align: right;">Quick Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q = mysqli_query($db_connect, "SELECT * FROM corps_members ORDER BY id ASC");
                            if ($q && mysqli_num_rows($q) > 0) {
                                while ($row = mysqli_fetch_assoc($q)) {
                                    $c_color = $row['callup_verified'] ? '#008751' : '#ccc';
                                    $m_color = $row['medicals_verified'] ? '#008751' : '#ccc';
                                    $b_color = $row['biometrics_verified'] ? '#008751' : '#ccc';
                                    $status_bg = ($row['clearance_status'] == 'Cleared') ? '#008751' : (($row['clearance_status'] == 'In Progress') ? '#2980b9' : '#e67e22');
                                    ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 10px; font-weight: bold;"><?php echo htmlspecialchars($row['state_code']); ?></td>
                                        <td style="padding: 10px;"><?php echo htmlspecialchars($row['last_name']." ".$row['first_name']); ?></td>
                                        <td style="padding: 10px; text-align: center;">
                                            <a href="camp_clearance.php?action=toggle_callup&id=<?php echo $row['id']; ?>" style="color: <?php echo $c_color; ?>; font-size: 18px;" title="Click to Toggle">
                                                <i class="fa <?php echo $row['callup_verified'] ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                                            </a>
                                        </td>
                                        <td style="padding: 10px; text-align: center;">
                                            <a href="camp_clearance.php?action=toggle_med&id=<?php echo $row['id']; ?>" style="color: <?php echo $m_color; ?>; font-size: 18px;" title="Click to Toggle">
                                                <i class="fa <?php echo $row['medicals_verified'] ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                                            </a>
                                        </td>
                                        <td style="padding: 10px; text-align: center;">
                                            <a href="camp_clearance.php?action=toggle_bio&id=<?php echo $row['id']; ?>" style="color: <?php echo $b_color; ?>; font-size: 18px;" title="Click to Toggle">
                                                <i class="fa <?php echo $row['biometrics_verified'] ? 'fa-check-circle' : 'fa-circle-o'; ?>"></i>
                                            </a>
                                        </td>
                                        <td style="padding: 10px;">
                                            <span style="background: <?php echo $status_bg; ?>; color: #fff; padding: 4px 8px; border-radius: 3px; font-size: 11px;"><?php echo $row['clearance_status']; ?></span>
                                        </td>
                                        <td style="padding: 10px; text-align: right;">
                                            <?php if ($row['clearance_status'] !== 'Cleared'): ?>
                                                <a href="camp_clearance.php?action=verify_all&id=<?php echo $row['id']; ?>" class="btn" style="background: #008751; color: #fff; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 11px;">
                                                    <i class="fa fa-check"></i> Verify All
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #008751; font-weight: bold; font-size: 12px;"><i class="fa fa-check-square"></i> Cleared</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo '<tr><td colspan="7" style="padding: 20px; text-align: center;">No Corps Members found.</td></tr>';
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
