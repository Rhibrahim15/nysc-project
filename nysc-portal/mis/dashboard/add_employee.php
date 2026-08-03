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
				<div class="section_title">Register Prospective Corps Member (PCM)</div>
				<form id="addemployee" class="clearfix" method="post" action="">
					<div class="input-box input-small left">
						<label for="employee_id">State Code (e.g., NYSC/FC/2026/00106)</label><br>
						<input type="text" class="inputField emp_id" placeholder="NYSC/FC/2026/00106" name="employee_id" required>
						<div class="error empiderror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="idnumber">Call-Up Number (e.g., NYSC/2026/894106)</label><br>
						<input type="text" class="inputField idnumber" placeholder="NYSC/2026/894106" name="idnumber" required>
						<div class="error idnumbererror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="firstname">First Name</label><br>
						<input type="text" class="inputField firstname" name="firstname" required>
						<div class="error firstnameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="middlename">Middle Name (Optional)</label><br>
						<input type="text" class="inputField middlename" placeholder="Optional" name="middlename">
						<div class="error middlenameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="lastname">Last Name</label><br>
						<input type="text" class="inputField lastname" name="lastname" required>
						<div class="error lastnameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="phone">Phone Number</label><br>
						<input type="text" class="inputField phone" name="phone" required>
						<div class="error phoneerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="kinresaddress">State of Origin</label><br>
						<input type="text" class="inputField kinresaddress" placeholder="e.g., Kano State" name="kinresaddress" required>
						<div class="error kinresaddresserror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="reslocation">Institution Attended</label><br>
						<input type="text" class="inputField reslocation" placeholder="e.g., Ahmadu Bello University, Zaria" name="reslocation" required>
						<div class="error reslocationerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="resdirection">Course of Study</label><br>
						<input type="text" class="inputField resdirection" placeholder="e.g., Computer Science" name="resdirection" required>
						<div class="error resdirectionerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="gpsreslocation">Assigned Platoon (1 - 10)</label><br>
						<select class="inputField gpsreslocation" name="gpsreslocation">
							<?php for($p=1; $p<=10; $p++): ?>
								<option value="<?php echo $p; ?>">Platoon <?php echo $p; ?></option>
							<?php endfor; ?>
						</select>
					</div>
					<div class="input-box input-small left">
						<label for="jobtype">Posted PPA (Place of Primary Assignment)</label><br>
						<input type="text" class="inputField jobtype" value="Camp Secretariat" name="jobtype" required>
						<div class="error jobtypeerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="kinresdirection">Camp Clearance Status</label><br>
						<select class="inputField kinresdirection" name="kinresdirection">
							<option value="Pending">Pending</option>
							<option value="Cleared">Cleared</option>
							<option value="In Progress">In Progress</option>
						</select>
					</div>
					<div class="input-box input-small left">
						<label for="dateemployed">Camp Arrival Date</label><br>
						<input type="date" class="inputField dateemployed" value="<?php echo date('Y-m-d'); ?>" name="dateemployed" required>
						<div class="error dateemployederror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="empstatus">Service Status</label><br>
						<select class="inputField empstatus" name="empstatus">
							<option value="Active PCM">Active PCM</option>
							<option value="Ex-Corper">Ex-Corper</option>
						</select>
					</div>
					<div class="input-box input-textarea left clearfix">
						<label for="resaddress">Residential Address</label><br>
						<textarea class="inputField resaddress" name="resaddress" required></textarea>
						<div class="error resaddresserror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="fullname">Next of Kin Full Name</label><br>
						<input type="text" class="inputField fullname" name="fullname" required>
						<div class="error fullnameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="relationship">Relationship with Next of Kin</label><br>
						<input type="text" class="inputField relationship" placeholder="e.g., Father / Mother" name="relationship" required>
						<div class="error relationshiperror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="kinphone">Next of Kin Phone Number</label><br>
						<input type="text" class="inputField kinphone" name="kinphone" required>
						<div class="error kinphoneerror"></div>
					</div>
					<div class="input-box input-upload-box left" style="display:none;">
						<input type="hidden" name="passport_photo_name" value="default_avatar.png">
						<input type="hidden" name="idtype" value="NYSC ID">
						<input type="hidden" name="nationalID_name" value="default_med.png">
					</div>
					<div class="input-box">
						<button type="submit" class="submitField">Register Corps Member</button>
					</div>
				</form>
			</div>
		</div>
	</section>
</body>
</html>
