<?php
	include("../inc/header.php");
	if($usertype != "Admin"){
        header("Location: ../dashboard");
        exit;
    }

    $record_id = 0;
    if(isset($_GET['id'])){
        $record_id = intval($_GET['id']);
    }

    $getinfo = mysqli_query($db_connect, "SELECT * FROM corps_members WHERE id = '$record_id' LIMIT 1");
    $getinfocount = mysqli_num_rows($getinfo);
    if($getinfocount != 1){
        header("Location: ../dashboard");
        exit;
    }
    $fetch = mysqli_fetch_assoc($getinfo);
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper add_employee clearfix">
				<div class="section_title">Edit Prospective Corps Member (PCM) Profile</div>
				<form id="editemployee" class="clearfix" method="post" action="">
					<input type="hidden" name="record_id" value="<?php echo $fetch['id']; ?>">
					<div class="input-box input-small left">
						<label for="employee_id">State Code</label><br>
						<input type="text" class="inputField emp_id" value="<?php echo htmlspecialchars($fetch['state_code']); ?>" name="employee_id" required>
						<div class="error empiderror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="idnumber">Call-Up Number</label><br>
						<input type="text" class="inputField idnumber" value="<?php echo htmlspecialchars($fetch['call_up_number']); ?>" name="idnumber" required>
						<div class="error idnumbererror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="firstname">First Name</label><br>
						<input type="text" class="inputField firstname" value="<?php echo htmlspecialchars($fetch['first_name']); ?>" name="firstname" required>
						<div class="error firstnameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="middlename">Middle Name</label><br>
						<input type="text" class="inputField middlename" value="<?php echo htmlspecialchars($fetch['middle_name']); ?>" name="middlename">
						<div class="error middlenameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="lastname">Last Name</label><br>
						<input type="text" class="inputField lastname" value="<?php echo htmlspecialchars($fetch['last_name']); ?>" name="lastname" required>
						<div class="error lastnameerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="phone">Phone Number</label><br>
						<input type="text" class="inputField phone" value="<?php echo htmlspecialchars($fetch['phone']); ?>" name="phone" required>
						<div class="error phoneerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="kinresaddress">State of Origin</label><br>
						<input type="text" class="inputField kinresaddress" value="<?php echo htmlspecialchars($fetch['state_of_origin']); ?>" name="kinresaddress" required>
						<div class="error kinresaddresserror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="reslocation">Institution Attended</label><br>
						<input type="text" class="inputField reslocation" value="<?php echo htmlspecialchars($fetch['institution_attended']); ?>" name="reslocation" required>
						<div class="error reslocationerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="resdirection">Course of Study</label><br>
						<input type="text" class="inputField resdirection" value="<?php echo htmlspecialchars($fetch['course_of_study']); ?>" name="resdirection" required>
						<div class="error resdirectionerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="gpsreslocation">Assigned Platoon (1 - 10)</label><br>
						<select class="inputField gpsreslocation" name="gpsreslocation">
							<?php for($p=1; $p<=10; $p++): ?>
								<option value="<?php echo $p; ?>" <?php if($fetch['platoon_number'] == $p) echo 'selected'; ?>>Platoon <?php echo $p; ?></option>
							<?php endfor; ?>
						</select>
					</div>
					<div class="input-box input-small left">
						<label for="jobtype">Posted PPA (Place of Primary Assignment)</label><br>
						<input type="text" class="inputField jobtype" value="<?php echo htmlspecialchars($fetch['ppa_posted']); ?>" name="jobtype" required>
						<div class="error jobtypeerror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="kinresdirection">Camp Clearance Status</label><br>
						<select class="inputField kinresdirection" name="kinresdirection">
							<option value="Pending" <?php if($fetch['clearance_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
							<option value="Cleared" <?php if($fetch['clearance_status'] == 'Cleared') echo 'selected'; ?>>Cleared</option>
							<option value="In Progress" <?php if($fetch['clearance_status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
						</select>
					</div>
					<div class="input-box input-small left">
						<label for="dateemployed">Camp Arrival Date</label><br>
						<input type="date" class="inputField dateemployed" value="<?php echo $fetch['date_arrived']; ?>" name="dateemployed" required>
						<div class="error dateemployederror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="empstatus">Service Status</label><br>
						<select class="inputField empstatus" name="empstatus">
							<option value="Active PCM" <?php if($fetch['service_status'] == 'Active PCM') echo 'selected'; ?>>Active PCM</option>
							<option value="Ex-Corper" <?php if($fetch['service_status'] == 'Ex-Corper') echo 'selected'; ?>>Ex-Corper</option>
						</select>
					</div>
					<div class="input-box input-textarea left clearfix">
						<label for="resaddress">Residential Address</label><br>
						<textarea class="inputField resaddress" name="resaddress" required><?php echo htmlspecialchars($fetch['residence_address']); ?></textarea>
						<div class="error resaddresserror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="fullname">Next of Kin Full Name</label><br>
						<input type="text" class="inputField fullname" value="<?php echo htmlspecialchars($fetch['next_of_kin']); ?>" name="fullname" required>
						<div class="error fullnameerror"></div>
					</div>
					<div class="input-box input-small left">
						<label for="relationship">Relationship with Next of Kin</label><br>
						<input type="text" class="inputField relationship" value="<?php echo htmlspecialchars($fetch['relationship']); ?>" name="relationship" required>
						<div class="error relationshiperror"></div>
					</div>
					<div class="input-box input-small right">
						<label for="kinphone">Next of Kin Phone Number</label><br>
						<input type="text" class="inputField kinphone" value="<?php echo htmlspecialchars($fetch['phone_of_kin']); ?>" name="kinphone" required>
						<div class="error kinphoneerror"></div>
					</div>
					<div class="input-box">
						<button type="submit" class="submitField">Update PCM Profile</button>
					</div>
				</form>
			</div>
		</div>
	</section>
</body>
</html>
