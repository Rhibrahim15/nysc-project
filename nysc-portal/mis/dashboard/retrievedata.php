<?php
    ob_start();
    include('../inc/header.php');

    $action = "";
    if (isset($_POST['action'])) {
        $action = mysqli_real_escape_string($db_connect, $_POST['action']);
    }

    if($action == "retrieve"){    
        $record_id = mysqli_real_escape_string($db_connect, $_POST['record_id']);
        
        $getinfo = mysqli_query($db_connect, "SELECT c.*, p.platoon_name, p.platoon_officer, s.skill_name, s.instructor_name 
                                              FROM corps_members c 
                                              LEFT JOIN platoons p ON c.platoon_number = p.platoon_number 
                                              LEFT JOIN saed_skills s ON c.saed_skill_id = s.skill_id 
                                              WHERE c.id = '$record_id' LIMIT 1");
        $getinfocount = mysqli_num_rows($getinfo);

        if($getinfocount == 1){
            if($fetch = mysqli_fetch_assoc($getinfo)){
                $state_code = $fetch['state_code'];
                $call_up = $fetch['call_up_number'];
                $firstname = $fetch['first_name'];
                $middlename = $fetch['middle_name'];
                $lastname = $fetch['last_name'];
                $phone = $fetch['phone'];
                $gender = $fetch['gender'];
                $origin = $fetch['state_of_origin'];
                $institution = $fetch['institution_attended'];
                $course = $fetch['course_of_study'];
                $platoon_name = $fetch['platoon_name'] ? $fetch['platoon_name'] : 'Platoon ' . $fetch['platoon_number'];
                $platoon_off = $fetch['platoon_officer'];
                $saed = $fetch['skill_name'];
                $saed_inst = $fetch['instructor_name'];
                $clearance = $fetch['clearance_status'];
                $ppa = $fetch['ppa_posted'];
                $address = $fetch['residence_address'];
                $kin = $fetch['next_of_kin'];
                $rel = $fetch['relationship'];
                $kin_phone = $fetch['phone_of_kin'];
                $date_arrived = $fetch['date_arrived'];
                $status = $fetch['service_status'];

                $fullname = trim($lastname." ".$firstname." ".$middlename);

                echo '<table class="table" style="width: 100%; border-collapse: collapse;">
                        <tr class="table_row logo">
                            <td colspan="2" style="text-align: center; padding: 10px; background: #008751; color: #fff;">
                                <h3 style="margin: 0; color: #fff;">NATIONAL YOUTH SERVICE CORPS (NYSC)</h3>
                                <p style="margin: 3px 0;">Orientation Camp Management Information System (MIS)</p>
                            </td>
                        </tr>
                        <tr class="table_row table_part">
                            <td colspan="2" style="background: #e9ecef; font-weight: bold; padding: 8px;">
                                <i class="fa fa-user"></i> CORPS MEMBER BIO-DATA &amp; CAMP DEPLOYMENT
                            </td>
                        </tr>
                        <tr class="table_row">
                            <td style="width: 40%; font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">State Code:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><b style="color: #008751;">'.$state_code.'</b></td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Full Name:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><b>'.$fullname.'</b></td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Call-up Number:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><code>'.$call_up.'</code></td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Gender / State of Origin:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$gender.' &bull; '.$origin.'</td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Institution Attended:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$institution.'</td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Course of Study:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$course.'</td>
                        </tr>
                        <tr class="table_row table_part">
                            <td colspan="2" style="background: #e9ecef; font-weight: bold; padding: 8px;">
                                <i class="fa fa-flag"></i> ORIENTATION CAMP &amp; CLEARANCE DETAILS
                            </td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Assigned Platoon:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><b style="color: #008751;">'.$platoon_name.'</b> (Officer: '.$platoon_off.')</td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">SAED Vocation Track:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><b>'.$saed.'</b> <small style="color: #666;">(Instructor: '.$saed_inst.')</small></td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Camp Clearance Status:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                                <span style="background: '.($clearance == 'Cleared' ? '#008751' : '#e67e22').'; color: #fff; padding: 4px 10px; border-radius: 4px; font-weight: bold;">'.$clearance.'</span>
                            </td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Place of Primary Assignment (PPA):</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;"><b>'.$ppa.'</b></td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Camp Arrival Date:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$date_arrived.' (Service Status: '.$status.')</td>
                        </tr>
                        <tr class="table_row table_part">
                            <td colspan="2" style="background: #e9ecef; font-weight: bold; padding: 8px;">
                                <i class="fa fa-phone"></i> CONTACT &amp; NEXT OF KIN INFORMATION
                            </td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Phone Number:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$phone.'</td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Residential Address:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$address.'</td>
                        </tr>
                        <tr class="table_row">
                            <td style="font-weight: bold; padding: 8px; border-bottom: 1px solid #ddd;">Next of Kin / Relationship:</td>
                            <td style="padding: 8px; border-bottom: 1px solid #ddd;">'.$kin.' ('.$rel.') &mdash; Phone: '.$kin_phone.'</td>
                        </tr>
                      </table>';
            }
        } else {
            echo '<div style="padding: 20px; text-align: center;">Record not found.</div>';
        }
        exit;
    }

    if($action == "delete"){
        $record_id = mysqli_real_escape_string($db_connect, $_POST['record_id']);
        $del = mysqli_query($db_connect, "DELETE FROM `corps_members` WHERE id = '$record_id'");
        if($del){
            echo "success";
        } else {
            echo "error";
        }
        exit;
    }
?>
