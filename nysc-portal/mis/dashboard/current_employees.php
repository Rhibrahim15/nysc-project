<?php
	include("../inc/header.php");
    include('../phpclasses/pagination.php');

    $limit = 10;
	$queryNum = $db_connect->query("SELECT COUNT(*) as postNum FROM corps_members WHERE service_status = 'Active PCM'");
	$resultNum = $queryNum->fetch_assoc();
	$rowCount = $resultNum['postNum'];
										    
	$pagConfig = array(
		'totalRows' => $rowCount,
		'perPage' => $limit,
		'link_func' => 'searchFilter'
	);
	$pagination = new Pagination($pagConfig);
?>
	<?php include("../inc/sidebar.php"); ?>
	<section class="contentSection right clearfix">
		<div class="container">
			<div class="wrapper employee_list clearfix">
				<div class="section_title">Active Prospective Corps Members (2026 Batch 'B')</div>
				<div class="top-bar">
					<div class="top-item">
						<form id="empFilter" method="post" action="">
							<input class="filterField filterVal" type="text" placeholder="Search by Name or State Code..." onkeyup="searchFilter()">
						</form>
					</div>
					<div class="top-item">
						<form id="empFilter" method="post" action="">
							<select class="sortField sortVal" onchange="searchFilter()">
								<option value="ASC">Newest First</option>
								<option value="DESC">Oldest First</option>
							</select>
						</form>
					</div>
				</div>
				<?php
					$getemp = mysqli_query($db_connect, "SELECT * FROM corps_members WHERE service_status = 'Active PCM' ORDER BY id ASC LIMIT $limit");
					$getempcount = mysqli_num_rows($getemp);
				?>
				<ul class="emp_list">
					<li class="emp_list_head">
						<div class="emp_item_head emp_id" style="width: 18%;">State Code</div>
						<div class="emp_item_head emp_name" style="width: 25%;">Corps Member Name</div>
						<div class="emp_item_head" style="width: 15%;">Platoon</div>
						<div class="emp_item_head" style="width: 20%;">Posted PPA</div>
						<div class="emp_item_head emp_status" style="width: 12%;">Clearance</div>
						<div class="emp_item_head" style="width: 10%;">Action</div>
					</li>
					<div id="displayempList">
						<?php
							if($getempcount >= 1 ){
								while($fetch = mysqli_fetch_assoc($getemp)){
									$id = $fetch['id'];
									$emp_id = $fetch['state_code'];
									$first_name = $fetch['first_name'];
									$middle_name = $fetch['middle_name'];
									$last_name = $fetch['last_name'];
									$platoon_number = $fetch['platoon_number'];
									$ppa_posted = $fetch['ppa_posted'];
									$clearance_status = $fetch['clearance_status'];

									$fullname = trim($first_name." ".$middle_name." ".$last_name);
									$badge_color = ($clearance_status == 'Cleared') ? '#008751' : '#e67e22';

									if($usertype == "Admin"){
										echo '										
											<li class="emp_item">
												<div class="emp_column emp_id" style="width: 18%; font-weight: bold;">'.$emp_id.'</div>
												<div class="emp_column emp_name" style="width: 25%;">'.$fullname.'</div>
												<div class="emp_column" style="width: 15%;">Platoon '.$platoon_number.'</div>
												<div class="emp_column" style="width: 20%;">'.$ppa_posted.'</div>
												<div class="emp_column emp_status" style="width: 12%;">
													<span style="background: '.$badge_color.'; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 11px;">'.$clearance_status.'</span>
												</div>
												<div class="emp_column" style="width: 10%;">
													<ul class="action_list">
														<li class="action_item action_view" data-id="'.$id.'" title="View PCM Sheet"><i class="fa fa-eye"></i></li>
														<li class="action_item action_edit" data-id="'.$id.'" title="Edit PCM / Clearance"><i class="fa fa-pencil-square-o"></i></li>
														<li class="action_item action_delete" data-id="'.$id.'" title="Delete"><i class="fa fa-trash-o"></i></li>
													</ul>
												</div>
											</li>
										';
									} else {
										echo '										
											<li class="emp_item">
												<div class="emp_column emp_id" style="width: 18%; font-weight: bold;">'.$emp_id.'</div>
												<div class="emp_column emp_name" style="width: 25%;">'.$fullname.'</div>
												<div class="emp_column" style="width: 15%;">Platoon '.$platoon_number.'</div>
												<div class="emp_column" style="width: 20%;">'.$ppa_posted.'</div>
												<div class="emp_column emp_status" style="width: 12%;">
													<span style="background: '.$badge_color.'; color: #fff; padding: 3px 8px; border-radius: 3px; font-size: 11px;">'.$clearance_status.'</span>
												</div>
												<div class="emp_column" style="width: 10%;">
													<ul class="action_list">
														<li class="action_item action_view" data-id="'.$id.'" title="View PCM Sheet"><i class="fa fa-eye"></i></li>
													</ul>
												</div>
											</li>
										';											
									}
								}
							} else {
								echo '<div class="no_res"><p>No Active Corps Members Found in Database</p></div>';
							}
						?>
					</div>
				</ul>
			</div>
			<div class="pagination">
				<?php echo $pagination->createLinks(); ?>
			</div>
		</div>
		<div class="modal">
			<span class="close-modal"><img src="../images/times.png"></span>
			<div class="inner_section">
				<div id="record_container" class="record_container">
					<span class="loading_content"><i class="fa fa-spinner fa-spin fa-2x fa-fw"></i><br>Loading PCM Clearance Record...</span>
					<div id="table"></div>
				</div>
				<div class="print_box">
					<span class="print_button" onclick="Clickheretoprint()"><img src="../images/print.png"> Print Clearance Sheet</span>
				</div>
			</div>
		</div>
		<div class="del_modal">
			<div class="inner_section">
				<div class="del_container">
					<div class="del_warning"></div>
					<div class="btn_box">
						<span class="del_btn cancel_btn">Cancel</span>
						<span class="del_btn proceed_btn">Yes, Delete</span>
					</div>
				</div>
			</div>
		</div>
	</section>
</body>
</html>
