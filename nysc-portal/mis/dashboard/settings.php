<?php
	include("../inc/header.php");
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper add_employee clearfix">
				<div class="section_title">Camp MIS Account Settings</div>
				
                <div style="background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 25px;">
                    <h4 style="margin-top: 0; color: #008751;"><i class="fa fa-user"></i> Active Officer Profile</h4>
                    <p><b>Name:</b> <?php echo htmlspecialchars($firstname . " " . $lastname); ?></p>
                    <p><b>Username:</b> <code><?php echo htmlspecialchars($username); ?></code></p>
                    <p><b>Role:</b> <?php echo htmlspecialchars($usertype); ?></p>
                </div>

				<form id="changesettings" class="clearfix" method="post" action="">
					<div class="input-box input-small left">
						<label for="username">Current Username</label><br>
						<input type="text" class="inputField username" value="<?php echo htmlspecialchars($username); ?>" name="username" readonly>
						<div class="error usernameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="newusername">New Username (Optional)</label><br>
						<input type="text" class="inputField newusername" placeholder="Leave blank if unchanged" name="newusername">
						<div class="error newusernameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="Oldpassword">Current Password</label><br>
						<input type="password" class="inputField Oldpassword" placeholder="Enter current password" name="Oldpassword">
						<div class="error oldpassworderror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="newpassword">New Password</label><br>
						<input type="password" class="inputField newpassword" placeholder="Enter new password" name="newpassword">
						<div class="error newpassworderror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="confirmnewpassword">Confirm New Password</label><br>
						<input type="password" class="inputField confirmnewpassword" placeholder="Confirm new password" name="confirmnewpassword">
						<div class="error confirmnewpassworderror"></div>
					</div>
					<div class="input-box">
						<button type="submit" class="submitField">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</section>
</body>
</html>
