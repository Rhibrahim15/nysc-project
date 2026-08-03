<?php 
	ob_start();
	include("../inc/db_connect.php");

	$record_id = intval($_POST['record_id']);
	$employee_id = mysqli_real_escape_string($db_connect, trim($_POST['employee_id']));
	$idnumber = mysqli_real_escape_string($db_connect, trim($_POST['idnumber']));
	$firstname = mysqli_real_escape_string($db_connect, trim($_POST['firstname']));
	$middlename = mysqli_real_escape_string($db_connect, trim($_POST['middlename']));
	$lastname = mysqli_real_escape_string($db_connect, trim($_POST['lastname']));
	$phone = mysqli_real_escape_string($db_connect, trim($_POST['phone']));
	$origin = mysqli_real_escape_string($db_connect, trim($_POST['kinresaddress']));
	$institution = mysqli_real_escape_string($db_connect, trim($_POST['reslocation']));
	$course = mysqli_real_escape_string($db_connect, trim($_POST['resdirection']));
	$platoon_number = intval($_POST['gpsreslocation']);
	$jobtype = mysqli_real_escape_string($db_connect, trim($_POST['jobtype']));
	$clearance_status = mysqli_real_escape_string($db_connect, trim($_POST['kinresdirection']));
	$dateemployed = mysqli_real_escape_string($db_connect, trim($_POST['dateemployed']));
	$empstatus = mysqli_real_escape_string($db_connect, trim($_POST['empstatus']));
	$resaddress = mysqli_real_escape_string($db_connect, trim($_POST['resaddress']));
	$fullname = mysqli_real_escape_string($db_connect, trim($_POST['fullname']));
	$relationship = mysqli_real_escape_string($db_connect, trim($_POST['relationship']));
	$kinphone = mysqli_real_escape_string($db_connect, trim($_POST['kinphone']));

	$callup_verified = ($clearance_status === 'Cleared') ? 1 : 0;
	$medicals_verified = ($clearance_status === 'Cleared') ? 1 : 0;
	$biometrics_verified = ($clearance_status === 'Cleared') ? 1 : 0;

	$sql = "UPDATE corps_members SET 
		state_code = '$employee_id',
		call_up_number = '$idnumber',
		first_name = '$firstname',
		middle_name = '$middlename',
		last_name = '$lastname',
		phone = '$phone',
		state_of_origin = '$origin',
		institution_attended = '$institution',
		course_of_study = '$course',
		platoon_number = '$platoon_number',
		clearance_status = '$clearance_status',
		callup_verified = '$callup_verified',
		medicals_verified = '$medicals_verified',
		biometrics_verified = '$biometrics_verified',
		ppa_posted = '$jobtype',
		residence_address = '$resaddress',
		next_of_kin = '$fullname',
		relationship = '$relationship',
		phone_of_kin = '$kinphone',
		date_arrived = '$dateemployed',
		service_status = '$empstatus'
		WHERE id = '$record_id'";

	$query = mysqli_query($db_connect, $sql);
	ob_end_clean();			
	if($query){
		echo json_encode(array("status" => "Success"));
		exit();			
	} else {
		echo json_encode(array("status" => "failed"));
		exit();
	}
?>
