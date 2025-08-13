<style>
	.heading1 {}

	#sidebar-wrapper .sidebar-heading {
		padding: 0.875rem 1.25rem;
		font-size: 3.2rem;
		font-weight: 600;
	}

	.list-group-flush .list-group-item {
		border-right: 0;
		border-left: 0;
		border-radius: 0;
		width: 125%;
		/* -->width: 204%; */
	}

	.aa {
		/* < !--width: 16%; */
		/* -->width: 29%; */
	}

	@media (min-width: 768px) {
		#wrapper.toggled #sidebar-wrapper {
			margin-left: -15rem;
			display: none;
		}
	}

	li {
		list-style-type: none;
	}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<!-- Sidebar -->
<div class="bg-light border-right aa" id="sidebar-wrapper" style="width:234px">
	<div class="sidebar-heading heading1">Admin</div>
	<div class="list-group list-group-flush" style="width:100%">
		<a href="home.php" class="list-group-item list-group-item-action bg-light">Home</a>
		<!-- <li>
			<a href="#schreg" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Sch. Registered&nbsp;</a>
			<ul class="collapse list-unstyled" id="schreg">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_schreg.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add School</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_schreg.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View School</a></li>
			</ul>
		</li> -->
		<li>
			<a href="#subadmin" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Sub Admin&nbsp;</a>
			<ul class="collapse list-unstyled" id="subadmin">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_miniadmin.php?role=Accounts">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Account</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="add_miniadmin.php?role=Teacher">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Teacher</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="add_miniadmin.php?role=Website">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Website</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_miniadmin.php?role=Website">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Subadmin(s)</a></li>
			</ul>
		</li>
		<li>
			<a href="#course" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Class Master&nbsp;</a>
			<ul class="collapse list-unstyled" id="course">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_class.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Class</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_class.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Class</a></li>
			</ul>
		</li>
		<li>
			<a href="#subject" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Subject Master&nbsp;</a>
			<ul class="collapse list-unstyled" id="subject">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_subject.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Subject</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_subject.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Subject</a></li>
			</ul>
		</li>
		<li>
			<a href="#stureg" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light"> Stu. Registration&nbsp;</a>
			<ul class="collapse list-unstyled" id="stureg">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_stureg.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Student</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_stureg.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Student</a></li>
			</ul>
		</li>
		<li>
			<a href="#schreg" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">ID Card&nbsp;</a>
			<ul class="collapse list-unstyled" id="schreg">
				<li><a class="list-group-item list-group-item-action bg-light" href="view_idcard.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Id Card(s)</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="viewidcard_classwise.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Id Card(s) Classwise</a></li>
			</ul>
		</li>
		<li>
			<a href="#fees" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Fees Receipt&nbsp;</a>
			<ul class="collapse list-unstyled" id="fees">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_feesreceipt.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Receipt</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_feesreceipt.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Receipt</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_feereport.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Report</a></li>
			</ul>
		</li>
		<li>
			<a href="#admitcard" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Admit Card&nbsp;</a>
			<ul class="collapse list-unstyled" id="admitcard">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_admitcard.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Admit Card(s)</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_admitcard.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Admit Card(s)</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="viewadmitcard_classwise.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admit Card(s) Classwise</a></li>
			</ul>
		</li>
		<li>
			<a href="#marksheet" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Marksheet&nbsp;</a>
			<ul class="collapse list-unstyled" id="marksheet">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_marksheet.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Marksheet</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_marksheet.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Marksheet</a></li>
			</ul>
		</li>
		<li>
			<a href="#tc" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">T.C.&nbsp;</a>
			<ul class="collapse list-unstyled" id="tc">
				<li><a class="list-group-item list-group-item-action bg-light" href="add_tc.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add T.C.</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_tc.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View T.C.</a></li>
			</ul>
		</li>
		<a href="#" class="list-group-item list-group-item-action bg-light">Birth Certificate</a>
		<a href="#" class="list-group-item list-group-item-action bg-light">Income Certificate</a>
		<a href="#" class="list-group-item list-group-item-action bg-light">Cast Certificate</a>
		<li>
			<a href="#report" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Reports&nbsp;</a>
			<ul class="collapse list-unstyled" id="report">
				<li><a class="list-group-item list-group-item-action bg-light" href="view_stureg_report1.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Class Wise</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_stureg_report2.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Year Wise</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_recefee_report3.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Receiving Fees</a></li>
				<li><a class="list-group-item list-group-item-action bg-light" href="view_pendingfee_report4.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pending Fees</a></li>
			</ul>
		</li>

		<li>
		<li>
			<a href="#webm" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Website Management&nbsp;</a>
			<ul class="collapse list-unstyled" id="webm">
				<a href="#news" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">News&nbsp;</a>
				<ul class="collapse list-unstyled" id="news">
					<li><a class="list-group-item list-group-item-action bg-light" href="add_news.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add News</a></li>
					<li><a class="list-group-item list-group-item-action bg-light" href="view_news.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View News</a></li>
				</ul>
			</ul>
			<ul class="collapse list-unstyled" id="webm">
				<a href="#gallerycategory" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Gallery Category&nbsp;</a>
				<ul class="collapse list-unstyled" id="gallerycategory">
					<li><a class="list-group-item list-group-item-action bg-light" href="add_category.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Category</a></li>
					<li><a class="list-group-item list-group-item-action bg-light" href="view_category.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Category</a></li>
				</ul>
			</ul>
			<ul class="collapse list-unstyled" id="webm">
				<a href="#gallery" data-toggle="collapse" aria-expanded="false" class="list-group-item list-group-item-action bg-light">Gallery&nbsp;</a>
				<ul class="collapse list-unstyled" id="gallery">
					<li><a class="list-group-item list-group-item-action bg-light" href="add_category.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add Gallery</a></li>
					<li><a class="list-group-item list-group-item-action bg-light" href="view_category.php">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;View Gallery</a></li>
				</ul>
			</ul>




		</li>






















		<a href="change_password.php" class="list-group-item list-group-item-action bg-light">Change Password</a>
		<a href="logout.php" class="list-group-item list-group-item-action bg-light">Logout</a>
	</div>
</div>
<!-- /#sidebar-wrapper -->