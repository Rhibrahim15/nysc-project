<?php
	include("../inc/header.php");
	if($usertype != "Admin"){
        header("Location: ../dashboard");
        exit;
    }
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper add_employee clearfix">
				<div class="section_title">Add New Admin / Camp Officer Account</div>
				<form id="adduser" class="clearfix" method="post" action="">
					<div class="input-box input-small left">
						<label for="firstname">First Name</label><br>
						<input type="text" class="inputField firstname" name="firstname" required>
						<div class="error firstnameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="lastname">Last Name</label><br>
						<input type="text" class="inputField lastname" name="lastname" required>
						<div class="error lastnameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="username">Username</label><br>
						<input type="text" class="inputField username" name="username" required>
						<div class="error usernameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="password">Password</label><br>
						<input type="password" class="inputField password" name="password" required>
						<div class="error passworderror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="password">Confirm Password</label><br>
						<input type="password" class="inputField confirm_password" name="confirm_password" required>
						<div class="error confirmpassworderror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="usertype">Account Role / Access Level</label><br>
						<select class="inputField usertype" name="usertype">
							<option value="Admin">Camp Admin / Directorate</option>
							<option value="Officer">Platoon / Camp Officer</option>
						</select>
					</div>
					<div class="input-box">
						<button type="submit" class="submitField">Create Account</button>
					</div>
				</form>
			</div>
		</div>
	</section>
</body>
</html>
