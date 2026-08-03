<?php 
	ob_start();
	include("../inc/db_connect.php");

	$employee_id = mysqli_real_escape_string($db_connect, trim($_POST['employee_id'])); // State code
	$idnumber = mysqli_real_escape_string($db_connect, trim($_POST['idnumber'])); // Call-up number
	$firstname = mysqli_real_escape_string($db_connect, trim($_POST['firstname']));
	$middlename = mysqli_real_escape_string($db_connect, trim($_POST['middlename']));
	$lastname = mysqli_real_escape_string($db_connect, trim($_POST['lastname']));
	$phone = mysqli_real_escape_string($db_connect, trim($_POST['phone']));
	$origin = mysqli_real_escape_string($db_connect, trim($_POST['kinresaddress'])); // State of origin
	$institution = mysqli_real_escape_string($db_connect, trim($_POST['reslocation'])); // Institution
	$course = mysqli_real_escape_string($db_connect, trim($_POST['resdirection'])); // Course
	$platoon_number = intval($_POST['gpsreslocation']); // Platoon number
	$jobtype = mysqli_real_escape_string($db_connect, trim($_POST['jobtype'])); // Posted PPA
	$clearance_status = mysqli_real_escape_string($db_connect, trim($_POST['kinresdirection'])); // Clearance
	$dateemployed = mysqli_real_escape_string($db_connect, trim($_POST['dateemployed']));
	$empstatus = mysqli_real_escape_string($db_connect, trim($_POST['empstatus'])); // Service status
	$resaddress = mysqli_real_escape_string($db_connect, trim($_POST['resaddress']));
	$fullname = mysqli_real_escape_string($db_connect, trim($_POST['fullname'])); // NOK name
	$relationship = mysqli_real_escape_string($db_connect, trim($_POST['relationship']));
	$kinphone = mysqli_real_escape_string($db_connect, trim($_POST['kinphone']));

	// Default images and verifications
	$passport_image = "default_avatar.png";
	$medical_image = "default_med.png";
	$callup_verified = ($clearance_status === 'Cleared') ? 1 : 0;
	$medicals_verified = ($clearance_status === 'Cleared') ? 1 : 0;
	$biometrics_verified = ($clearance_status === 'Cleared') ? 1 : 0;
	$saed_skill_id = 1;

	// Check if user already exists
	$id_check = mysqli_query($db_connect, "SELECT id FROM corps_members WHERE state_code = '$employee_id' OR call_up_number = '$idnumber'");
	$check_id = mysqli_num_rows($id_check);
	ob_end_clean();	
	if ($check_id == 0) {
		$sql = "INSERT INTO `corps_members` (
			`state_code`, `call_up_number`, `first_name`, `middle_name`, `last_name`, `gender`, `phone`,
			`state_of_origin`, `institution_attended`, `course_of_study`, `platoon_number`, `saed_skill_id`,
			`clearance_status`, `callup_verified`, `medicals_verified`, `biometrics_verified`, `ppa_posted`,
			`passport_image`, `medical_cert_image`, `residence_address`, `next_of_kin`, `relationship`,
			`phone_of_kin`, `date_arrived`, `service_status`
		) VALUES (
			'$employee_id', '$idnumber', '$firstname', '$middlename', '$lastname', 'Male', '$phone',
			'$origin', '$institution', '$course', '$platoon_number', '$saed_skill_id',
			'$clearance_status', '$callup_verified', '$medicals_verified', '$biometrics_verified', '$jobtype',
			'$passport_image', '$medical_image', '$resaddress', '$fullname', '$relationship',
			'$kinphone', '$dateemployed', '$empstatus'
		)";

		$query = mysqli_query($db_connect, $sql);
		if($query){
			echo json_encode(array("status" => "Success"));
			exit();			
		} else {
			echo json_encode(array("status" => "failed"));
			exit();
		}
	} else {
		echo json_encode(array("status" => "exists"));
		exit();
	}
?>
