<?php 
include('header.php'); 
include('hover.php'); 
include('inc/db_connect.php'); 

$search_query = "";
$pcm = null;
$error_msg = "";

if (isset($_GET['code']) && !empty(trim($_GET['code']))) {
    $search_query = trim($_GET['code']);
    if ($conn) {
        $stmt = mysqli_prepare($conn, "SELECT c.*, p.platoon_name, p.platoon_officer, p.cda_group, s.skill_name, s.instructor_name 
                                       FROM corps_members c 
                                       LEFT JOIN platoons p ON c.platoon_number = p.platoon_number 
                                       LEFT JOIN saed_skills s ON c.saed_skill_id = s.skill_id 
                                       WHERE c.state_code = ? OR c.call_up_number = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ss", $search_query, $search_query);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if ($result && mysqli_num_rows($result) > 0) {
                $pcm = mysqli_fetch_assoc($result);
            } else {
                $error_msg = "No Corps Member found with State Code or Call-up Number: '" . htmlspecialchars($search_query) . "'. Please check and try again.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

</head> 
<body>
<div class="coat">
<div class="wrapper_home">
<div class="navbar navbar-fixed-top">
  <div class="navbar">
    <div class="navbar-inner1">
      <div class="nav_jkl">
        <div class="container">
          <ul class="nav">
            <a class="brand" href="index.php">
              <font color="white">Yakubu Gowon NYSC Camp MIS</font>
            </a>
            <li><a href="index.php"><i class="icon-home icon-large"></i>Home</a></li>
            <li class="divider-vertical"></li>
            <li class="active"><a href="clearance_check.php"><i class="icon-check icon-large"></i>Check Camp Clearance &amp; Platoon</a></li>
            <li class="divider-vertical"></li>
            <li><a href="mis/index.php" class="admin"><i class="icon-user icon-large"></i>Camp MIS / Officer Login</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="hero-unit-y" style="margin-top: 80px; padding: 30px;">
  <h2 style="color: #008751;"><i class="icon-search"></i> NYSC Camp Clearance &amp; Platoon Verification Portal</h2>
  <hr>
  <p>Enter your <b>State Code</b> (e.g., <code>NYSC/FC/2026/00101</code>) or <b>Call-Up Number</b> (e.g., <code>NYSC/2026/894101</code>) to check your digital Camp Clearance Status and Platoon assignment.</p>
  
  <form method="get" action="clearance_check.php" class="form-search" style="margin: 20px 0;">
    <input type="text" name="code" class="input-xxlarge search-query" placeholder="Enter State Code or Call-up Number..." value="<?php echo htmlspecialchars($search_query); ?>" required>
    <button type="submit" class="btn btn-success"><i class="icon-search"></i> Check Clearance Status</button>
  </form>

  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-error">
      <button type="button" class="close" data-dismiss="alert">&times;</button>
      <strong>Not Found!</strong> <?php echo $error_msg; ?>
    </div>
  <?php endif; ?>

  <?php if ($pcm): ?>
    <div class="well" id="print-area" style="background: #fff; border: 2px solid #008751; border-radius: 8px; padding: 25px;">
      <div class="row-fluid">
        <div class="span2" style="text-align: center;">
          <img src="mis/images/nysc.png" width="100" alt="NYSC Logo">
        </div>
        <div class="span10">
          <h3 style="margin: 0; color: #008751;">NATIONAL YOUTH SERVICE CORPS (NYSC)</h3>
          <h4 style="margin: 5px 0;">Yakubu Gowon Orientation Camp, Dutse / FCT Abuja</h4>
          <h5 style="margin: 0; color: #555;">PROSPECTIVE CORPS MEMBER (PCM) CLEARANCE &amp; PLATOON SLIP</h5>
        </div>
      </div>
      <hr style="border-top: 1px solid #008751;">

      <div class="row-fluid">
        <div class="span6">
          <table class="table table-bordered">
            <tr>
              <th style="width: 40%; background: #f9f9f9;">Full Name</th>
              <td><b><?php echo htmlspecialchars($pcm['last_name'] . " " . $pcm['first_name'] . " " . $pcm['middle_name']); ?></b></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">State Code</th>
              <td><span class="label label-success" style="font-size: 14px;"><?php echo htmlspecialchars($pcm['state_code']); ?></span></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Call-Up Number</th>
              <td><code><?php echo htmlspecialchars($pcm['call_up_number']); ?></code></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Gender / Origin</th>
              <td><?php echo htmlspecialchars($pcm['gender'] . " (" . $pcm['state_of_origin'] . ")"); ?></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Institution Attended</th>
              <td><?php echo htmlspecialchars($pcm['institution_attended']); ?></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Course of Study</th>
              <td><?php echo htmlspecialchars($pcm['course_of_study']); ?></td>
            </tr>
          </table>
        </div>

        <div class="span6">
          <table class="table table-bordered">
            <tr>
              <th style="width: 40%; background: #f9f9f9;">Assigned Platoon</th>
              <td><b style="color: #008751; font-size: 16px;"><?php echo htmlspecialchars($pcm['platoon_name'] ? $pcm['platoon_name'] : 'Platoon ' . $pcm['platoon_number']); ?></b></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Platoon Officer</th>
              <td><?php echo htmlspecialchars($pcm['platoon_officer']); ?></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">SAED Vocation Track</th>
              <td><b><?php echo htmlspecialchars($pcm['skill_name']); ?></b> <br><small class="muted">Instructor: <?php echo htmlspecialchars($pcm['instructor_name']); ?></small></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">PPA Posted</th>
              <td><?php echo htmlspecialchars($pcm['ppa_posted']); ?></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Camp Arrival Date</th>
              <td><?php echo htmlspecialchars($pcm['date_arrived']); ?></td>
            </tr>
            <tr>
              <th style="background: #f9f9f9;">Clearance Status</th>
              <td>
                <?php if ($pcm['clearance_status'] === 'Cleared'): ?>
                  <span class="label label-success" style="padding: 6px 12px; font-size: 14px;">CLEARED FOR CAMP DRILLS</span>
                <?php else: ?>
                  <span class="label label-warning" style="padding: 6px 12px; font-size: 14px;">PENDING CLEARANCE</span>
                <?php endif; ?>
              </td>
            </tr>
          </table>
        </div>
      </div>

      <h5 style="color: #008751; margin-top: 15px;"><i class="icon-ok-sign"></i> Digital Verification Checklist</h5>
      <div class="row-fluid">
        <div class="span4">
          <div class="alert <?php echo $pcm['callup_verified'] ? 'alert-success' : 'alert-info'; ?>" style="margin-bottom: 0;">
            <b><i class="<?php echo $pcm['callup_verified'] ? 'icon-check' : 'icon-time'; ?>"></i> Call-Up &amp; Results:</b>
            <?php echo $pcm['callup_verified'] ? 'VERIFIED' : 'PENDING'; ?>
          </div>
        </div>
        <div class="span4">
          <div class="alert <?php echo $pcm['medicals_verified'] ? 'alert-success' : 'alert-info'; ?>" style="margin-bottom: 0;">
            <b><i class="<?php echo $pcm['medicals_verified'] ? 'icon-check' : 'icon-time'; ?>"></i> Medical Fitness Cert:</b>
            <?php echo $pcm['medicals_verified'] ? 'VERIFIED' : 'PENDING'; ?>
          </div>
        </div>
        <div class="span4">
          <div class="alert <?php echo $pcm['biometrics_verified'] ? 'alert-success' : 'alert-info'; ?>" style="margin-bottom: 0;">
            <b><i class="<?php echo $pcm['biometrics_verified'] ? 'icon-check' : 'icon-time'; ?>"></i> Biometrics &amp; Kit:</b>
            <?php echo $pcm['biometrics_verified'] ? 'VERIFIED' : 'PENDING'; ?>
          </div>
        </div>
      </div>

      <div style="text-align: right; margin-top: 20px;">
        <button onclick="window.print();" class="btn btn-primary"><i class="icon-print"></i> Print Clearance Slip</button>
      </div>
    </div>
  <?php endif; ?>

  <hr>
  <p class="muted"><i>Sample Demo Codes for Evaluation: <code>NYSC/FC/2026/00101</code> (Cleared), <code>NYSC/FC/2026/00102</code> (Cleared), <code>NYSC/FC/2026/00103</code> (Pending).</i></p>
</div>

<?php include('footer.php'); ?>
</div>
</div>
</body>
</html>
