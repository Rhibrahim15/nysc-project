<?php 
include('header.php'); 
include('hover.php'); 
include('inc/db_connect.php'); 

// Fetch dynamic camp statistics from database
$pcm_count = 0; $cleared_count = 0; $platoon_count = 0; $saed_count = 0;
if (isset($conn) && $conn) {
    $res1 = @mysqli_query($conn, "SELECT COUNT(*) as c FROM corps_members");
    if ($res1 && $r = mysqli_fetch_assoc($res1)) { $pcm_count = $r['c']; }
    $res2 = @mysqli_query($conn, "SELECT COUNT(*) as c FROM corps_members WHERE clearance_status = 'Cleared'");
    if ($res2 && $r = mysqli_fetch_assoc($res2)) { $cleared_count = $r['c']; }
    $res3 = @mysqli_query($conn, "SELECT COUNT(*) as c FROM platoons");
    if ($res3 && $r = mysqli_fetch_assoc($res3)) { $platoon_count = $r['c']; }
    $res4 = @mysqli_query($conn, "SELECT COUNT(*) as c FROM saed_skills");
    if ($res4 && $r = mysqli_fetch_assoc($res4)) { $saed_count = $r['c']; }
}
?>

<script type="text/javascript">
	$(document).ready(function() {
		$('.more').hide();
		$("#click").click(function () {
			$(".more").toggle("slow");
			$("#click").hide("slow");
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$('.more1').hide();
		$("#click1").click(function () {
			$(".more1").toggle("slow");
			$("#click1").hide("slow");
		});
	});
</script>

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
        <a class="brand" href="#">
          <font color="white">Yakubu Gowon NYSC Camp MIS</font>
        </a>
        <li class="active">
          <a href="index.php"><i class="icon-home icon-large"></i>Home</a>
        </li>
        <li class="divider-vertical"></li>
        <li>
          <a href="clearance_check.php" class="clearance-btn" style="color: #00FF66; font-weight: bold;"><i class="icon-check icon-large"></i>Check Camp Clearance &amp; Platoon</a>
        </li>
        <li class="divider-vertical"></li>
        <li><a href="mis/index.php" class="admin"><i class="icon-user icon-large"></i>Camp MIS / Officer Login</a></li>
      </ul>
    </div>
    </div>
  </div>
</div>
</div>

<div class="hero-unit">
<div id="myCarousel" class="carousel slide">
  <!-- Carousel items -->
  <div class="carousel-inner">
    <div class="active item"><img src="img/1.png" width="1090" height="250"></div>
    <div class="item"><img src="img/2.jpg" width="1090" height="250"></div>
    <div class="item"><img src="img/3.jpg" width="1090" height="250"></div>
    <div class="item"><img src="img/4.jpg" width="1090" height="250"></div>
  </div>
  <!-- Carousel nav -->
  <a class="carousel-control left" href="#myCarousel" data-slide="prev">&lsaquo;</a>
  <a class="carousel-control right" href="#myCarousel" data-slide="next">&rsaquo;</a>
</div>
</div>

<div class="hero-unit-bud">
<div class="jkl">
<a href="http://www.facebook.com/" class="facebook"><img src="img/facebook.png"/></a>&nbsp;&nbsp;<img src="img/email_32.png"/>&nbsp;&nbsp;<img src="img/rss_32.png"/>&nbsp;&nbsp;<img src="img/twitter_32.png"/>
&nbsp;&nbsp;<img src="img/blogger.png"/>
</div>
<ul class="nav nav-tabs"> 
  <li><a class="about" href="#profile" data-toggle="tab"><font color="white"><i class="icon-info-sign icon-large"></i></font><font color="orange">About NYSC</font></a></li>
  <li><a class="calendar" href="#calendar" data-toggle="tab"><font color="white"><i class="icon-calendar icon-large"></i></font><font color="orange">Camp Mobilization Timetable</font></a></li>
</ul>

<div class="tab-content">
  <div class="tab-pane active" id="home">
  <div class="hero-unit-y">

  <!-- LIVE CAMP STATISTICS BAR -->
  <div class="row-fluid" style="margin-bottom: 25px;">
    <h3 style="color: #008751; border-bottom: 2px solid #008751; padding-bottom: 5px;">
      <i class="icon-bar-chart"></i> Live Orientation Camp Statistics (2026 Batch 'B')
    </h3>
    <div class="span3">
      <div class="stat-box">
        <h2><?php echo $pcm_count; ?></h2>
        <p>Registered PCMs</p>
      </div>
    </div>
    <div class="span3">
      <div class="stat-box" style="background: #006699;">
        <h2><?php echo $cleared_count; ?></h2>
        <p>Cleared PCMs</p>
      </div>
    </div>
    <div class="span3">
      <div class="stat-box" style="background: #e67e22;">
        <h2><?php echo $platoon_count; ?></h2>
        <p>Active Platoons</p>
      </div>
    </div>
    <div class="span3">
      <div class="stat-box" style="background: #8e44ad;">
        <h2><?php echo $saed_count; ?></h2>
        <p>SAED Vocations</p>
      </div>
    </div>
  </div>
  <!-- END LIVE STATISTICS -->

  <p><h3>Administrative Structure of the NYSC</h3></p>
  <hr width="700">
  <div class="index-text">
    The National Youth Service Corps is administratively structured within the framework of the NYSC Act aimed at achieving its set objectives. The Structure is as follows:
    <p><b>NATIONAL GOVERNING BOARD (Source: NYSC Website)</b></p>
    <div class="more1">
      <p>
      The National Governing Board also known as the Directorate is at the apex and the highest policy-making organ of the Scheme. The Board comprises of the following members, appointed by the President, Commander-in-Chief of the Armed Forces:
      <br>&bull; A Chairman
      <br>&bull; One representative of the Committee of Vice-Chancellors
      <br>&bull; One representative of the Committee of Rectors of Polytechnics
      <br>&bull; One representative of the Chief of Army Staff
      <br>&bull; One representative of the Inspector-General of Police
      <br>&bull; One representative of the Nigerian Employers Consultative Association
      <br>&bull; The Director-General
      </p>
    </div>
    <button class="btn btn-info" id="click1"><i class="icon-share icon-large"></i>&nbsp;Read More</button>
  </div>
  <div class="turn-over">
    <a class="pic2" data-toggle="modal" href="#pic"><img src="img/turnover.jpg" width="300" height="250"/></a>
  </div>
  </div>
  <br>
  <div class="hero-unit-y">
    <p><h3>FUNCTIONS OF THE DIRECTORATE (NATIONAL GOVERNING BOARD)</h3></p>
    <hr>
    <p>The Directorate shall:</p>
    &bull; Draw up detailed programmes of training and schedules which shall be designed for achieving the objective of the service corps.<br>
    &bull; Ensure that such programmes and schedules are strictly adhered to.<br>
    &bull; Maintain regular contacts with all universities, polytechnics and colleges in Nigeria and abroad where applicable.<br>
    &bull; Assign members of the service corps to the programmed in the states as provided by the Directorate.<br>
    &bull; Co-ordinate the work of the State Governing Boards in furtherance of the objectives of the Decree.<br>
    &bull; Assess and review, from time to time, the progress of the service corps.<br>
    &bull; Make and submit all statutory and other reports as may be required of it to the presidency.<br>
    &bull; Have the power to appoint, advance, terminate and discipline employees holding or acting in any office in the Directorate.<br><br>
    <div class="more">
      <p>
      <b>STATE / FCT SECRETARIATS</b><br>
      There are NYSC offices in all the States and the Federal Capital Territory. Just like it exists at the national level, each state and the Federal Capital Territory has a Governing Board which consists of the following members:
      <br>&bull; A Chairman who shall be appointed by the State Governor / Minister of the Federal Capital Territory
      <br>&bull; A member of the Armed Forces of the Federation
      <br>&bull; A member of the Nigeria Police Force
      <br>&bull; Five other persons appointed from commerce, agriculture, education, and local government sectors
      <br>&bull; The State Coordinator of the service corps
      </p>
    </div>
    <button class="btn btn-info" id="click"><i class="icon-share icon-large"></i>&nbsp;Read More</button>
  </div>
  </div>
  
  <div class="tab-pane" id="profile">
    <div class="hero-unit-y">
      <div class="about_nav">
        <ul class="nav nav-tabs nav-stacked">
          <li class="active"><a href="#"><font color="white"><i class="icon-book icon-large"></i></font><font color="orange">History</font></a></li>
          <li><a data-toggle="modal" href="#mission"><font color="white"><i class="icon-list-alt icon-large"></i></font><font color="orange">Mission</font></a></li>
          <li><a data-toggle="modal" href="#vision"><font color="white"><i class="icon-list-alt icon-large"></i></font><font color="orange">Vision</font></a></li>
          <li><a data-toggle="modal" href="#mandate"><font color="white"><i class="icon-list-alt icon-large"></i></font><font color="orange">Mandate</font></a></li>
          <li><a data-toggle="modal" href="#hymm"><font color="white"><i class="icon-music icon-large"></i></font><font color="orange">NYSC Anthem</font></a></li>
        </ul>
      </div>
      <div class="history_chmsc">
        <p><h2>NYSC History &amp; Background</h2></p>
        <hr>
        <p>
          The NYSC scheme was created in a bid to reconstruct, reconcile and rebuild the country after the Nigerian Civil war. The unfortunate antecedents in our national history gave impetus to the establishment of the National Youth Service Corps by decree No.24 of 22nd May 1973 which stated that the NYSC is being established "with a view to the proper encouragement and development of common ties among the youths of Nigeria and the promotion of national unity". As a developing country, Nigeria is further plagued by the problems attendant upon a condition of underdevelopment, namely; poverty, mass illiteracy, acute shortage of high skilled manpower (coupled with uneven distribution of available skilled personnel), and inadequate socioeconomic infrastructural facilities.<br><br>
          Faced with these challenges, which were further compounded by the burden of post-war reconstruction, the government and people of Nigeria set fresh goals and objectives aimed at establishing Nigeria as:
          <br>1. A united, strong and self-reliant nation
          <br>2. A great and dynamic economy
          <br>3. A land of bright and full opportunities for all citizens
        </p>
      </div>
    </div>
  </div>

  <div class="tab-pane" id="calendar">
    <div class="hero-unit-y">
      <p><h3><i class="icon-calendar icon-large"></i>&nbsp;&nbsp;NYSC Mobilization Time-Table For 2026 Batch 'B'</h3></p>
      <hr>
      <div class="cal">
        <p><b>1. 2026 Batch 'B' Pre-Mobilisation Workshop:</b> 4th &ndash; 8th June 2026</p>
        <p><b>2. Uploading of Senate/Academic Board Approved Results by CPIs:</b> 10th &ndash; 18th June 2026</p>
        <p><b>3. Online Registration by Nigerian &amp; Foreign Trained Graduates:</b> 20th &ndash; 28th June 2026</p>
        <p><b>4. Pre-camp Physical Verification of Foreign Credentials:</b> 1st &ndash; 4th July 2026</p>
        <p><b>5. Notification &amp; Printing of Call-up Letters by PCMs:</b> 12th &ndash; 16th July 2026</p>
        <p><b>6. 2026 Batch 'B' Orientation Course &amp; Camp Clearance:</b> 20th July &ndash; 10th August 2026</p>
        <p><b>7. Inter-Platoon Competitions &amp; SAED Exhibition:</b> 1st &ndash; 5th August 2026</p>
        <p><b>8. Terminal Parade &amp; Posting to PPAs:</b> 10th August 2026</p>
      </div>
      <hr>
      <p><i>(All dates are officially scheduled for the Orientation Camp MIS)</i></p>
    </div>
  </div>
</div>

<div class="hero-unit-bud">
  <div class="hero-unit-yy">
    <p><font color="white"><b>Related Official NYSC Sites</b></font></p>
    <a href="https://portal.nysc.org.ng" target="_blank"><font color="white">NYSC Official Portal</font></a> &nbsp;&nbsp;&nbsp;
    <a href="https://www.nysc.gov.ng/" target="_blank"><font color="white">NYSC National Directorate</font></a>&nbsp;&nbsp;&nbsp;
    <a href="mis/index.php"><font color="orange">Camp Officer Login (MIS)</font></a>
  </div>
</div>
<?php include('footer.php'); ?>
</div>
</div>

<!-- MODAL DIALOGS -->
<div class="modal hide fade" id="pic">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3>NYSC Camp Overview</h3>
  </div>
  <div class="modal-body">
    <div class="turn">
      <img src="img/turnover.jpg" width="500" height="350"/>
    </div>
  </div>
  <div class="modal-footer">
    <a href="#" class="btn" data-dismiss="modal">Close</a>
  </div>
</div>

<div class="modal hide fade" id="mission">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3>NYSC Mission</h3>
  </div>
  <div class="modal-body">
    <p><b>Mission Statement</b></p>
    <p>To build a pragmatic organization that is committed to its set objectives with the ultimate goal of producing future leadership with positive national ethos &mdash; leadership that is vibrant, proud and committed to the unity and even development of the Nigerian State.</p>
    <p>To be at the forefront of national development efforts, as well as serve as a profitable platform for imparting in our youths values of nationalism, patriotism, loyalty and accountable leadership.</p>
    <p>To ensure Nigerian youths acquire the spirit of self-reliance, a reliable source of economic empowerment and effective participation in nation-building.</p>
  </div>
  <div class="modal-footer">
    <a href="#" class="btn" data-dismiss="modal">Close</a>
  </div>
</div>
		
<div class="modal hide fade" id="vision">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3>NYSC Vision</h3>
  </div>
  <div class="modal-body">
    <p><b>Vision Statement</b></p>
    <p>To develop a sound and result-oriented organization that is strongly committed to its set objectives particularly those of national unity and even development. An organization that is well motivated and capable of bringing out the best qualities in our youths and imparting in them the right attitude and values for nation-building.</p>
  </div>
  <div class="modal-footer">
    <a href="#" class="btn" data-dismiss="modal">Close</a>
  </div>
</div>

<div class="modal hide fade" id="mandate">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3>NYSC Mandate</h3>
  </div>
  <div class="modal-body">
    <p><b>Office of the Director-General</b></p>
    <p>The Director-General is appointed by the President, Commander-in-Chief of the Armed Forces. He is the Chief Executive and is charged with general responsibility for matters affecting the day-to-day running of the service corps. In accordance with Section 5(3) of the NYSC Act, the Director-General is assisted by Directors at the National Directorate Headquarters and State Coordinators at the State Headquarters.</p>
  </div>
  <div class="modal-footer">
    <a href="#" class="btn" data-dismiss="modal">Close</a>
  </div>
</div>
		
<div class="modal hide fade" id="hymm">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">&times;</button>
    <h3>NYSC Anthem</h3>
  </div>
  <div class="modal-body">
    <p><b>Stanza 1:</b><br>
    Youths obey the clarion call<br>
    Let us lift our nation high<br>
    Under the sun or in the rain<br>
    With dedication and selflessness<br>
    Nigeria is ours, Nigeria we serve.</p>

    <p><b>Stanza 2:</b><br>
    Members, take the great resolve<br>
    Which will fire the burning flame<br>
    To make our country great and free<br>
    With brotherhood and loyalty<br>
    Nigeria is ours, Nigeria we serve.</p>
  </div>
  <div class="modal-footer">
    <a href="#" class="btn" data-dismiss="modal">Close</a>
  </div>
</div>

</body>
</html>
