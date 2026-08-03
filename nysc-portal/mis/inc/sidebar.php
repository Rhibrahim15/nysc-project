<?php
// Shared Sidebar Navigation for NYSC Camp MIS
$current_page = basename($_SERVER['PHP_SELF']);
?>
	<section class="side-menu fixed left">
		<div class="top-sec">
			<div class="dash_logo">
				<img src="../images/nysc.png" alt="NYSC Logo">
			</div>			
			<p>NYSC Camp MIS</p>
		</div>
		<ul class="nav">
			<li class="nav-item <?php if($current_page == 'index.php') echo 'current'; ?>"><a href="../dashboard/index.php"><span class="nav-icon"><i class="fa fa-users"></i></span>All Corps Members</a></li>
			<li class="nav-item <?php if($current_page == 'camp_clearance.php') echo 'current'; ?>"><a href="../dashboard/camp_clearance.php"><span class="nav-icon"><i class="fa fa-check-square-o"></i></span>Camp Clearance</a></li>
			<li class="nav-item <?php if($current_page == 'platoon_manage.php') echo 'current'; ?>"><a href="../dashboard/platoon_manage.php"><span class="nav-icon"><i class="fa fa-flag"></i></span>Platoons &amp; CDAs</a></li>
			<li class="nav-item <?php if($current_page == 'saed_module.php') echo 'current'; ?>"><a href="../dashboard/saed_module.php"><span class="nav-icon"><i class="fa fa-wrench"></i></span>SAED Vocations</a></li>
			<li class="nav-item <?php if($current_page == 'relocation_req.php') echo 'current'; ?>"><a href="../dashboard/relocation_req.php"><span class="nav-icon"><i class="fa fa-exchange"></i></span>Relocation Requests</a></li>
			<li class="nav-item <?php if($current_page == 'current_employees.php') echo 'current'; ?>"><a href="../dashboard/current_employees.php"><span class="nav-icon"><i class="fa fa-check"></i></span>Active PCM's</a></li>
			<li class="nav-item <?php if($current_page == 'past_employees.php') echo 'current'; ?>"><a href="../dashboard/past_employees.php"><span class="nav-icon"><i class="fa fa-history"></i></span>Ex Corps Members</a></li>
			<?php if(isset($usertype) && $usertype == "Admin"){ ?>
				<li class="nav-item <?php if($current_page == 'add_employee.php' || $current_page == 'add_pcm.php') echo 'current'; ?>"><a href="../dashboard/add_employee.php"><span class="nav-icon"><i class="fa fa-user-plus"></i></span>Add PCM</a></li>
				<li class="nav-item <?php if($current_page == 'add_user.php') echo 'current'; ?>"><a href="../dashboard/add_user.php"><span class="nav-icon"><i class="fa fa-user-secret"></i></span>Add Admin User</a></li>
			<?php } ?>
			<li class="nav-item <?php if($current_page == 'settings.php') echo 'current'; ?>"><a href="../dashboard/settings.php"><span class="nav-icon"><i class="fa fa-cog"></i></span>Settings</a></li>
			<li class="nav-item"><a href="../../index.php"><span class="nav-icon"><i class="fa fa-home"></i></span>Public Portal</a></li>
			<li class="nav-item"><a href="../dashboard/logout.php"><span class="nav-icon"><i class="fa fa-sign-out"></i></span>Sign out</a></li>
		</ul>
	</section>
