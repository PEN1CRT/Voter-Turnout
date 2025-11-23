<style> 
	.top-wrap { 
		background-color: #f8f9fa;  
		padding: 5px 0; 
		font-size: 14px;
	}
	#secdash { 
		top:80px;
	}
	#top-wrap {
		width: 100%;
		background: #ffffff;

		/* Dropdown shadow */
		 box-shadow: 0 15px 20px -5px rgba(0, 0, 0, 0.80);

		/* Optional: make it smooth */
		border-radius: 6px;
	}
	.dropdown-content { 
		display: none;  
		position: absolute;  
		background-color: white;  
		min-width: 160px;  
		box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); 
		z-index: 1;
	} 
	.dropdown-content a {  
		float: none;  
		color: black;  
		padding:4px 12px 4px 12px;  
		text-decoration: none;  
		display: block;  
		text-align: left;
	} 
	.nav-item:hover .dropdown-content {  
		display: block;
	} .dropdown-content a:hover { 
		background-color:rgba(13, 110, 253, 0.25);
	} .menu-title{ 
		display:block;
	} 
	@media (max-width: 992px) {
		.minmum-title {
			display: none !important;
		}
		#secdash { 
			top:0px !important;
		}
	} 
</style>
<div class="top-wrap" id="top-wrap">
	<div class="container">
		<div class="row">
			<div class="col-md-3 d-flex align-items-center mb-2 mb-md-0">
				<div class="con minmum-title">
					<p class="mb-0" style="line-height:1" title="You can contact us on the working days starting from Monday to Friday excluding Saturday and Sunday during office working hours 8:00 to 16:00.">
						<span class="fa fa-phone"> </span> &nbsp;Call Us: +44-0740-5615-138
					</p>
				</div>
			</div>
			<div class="col-md-3 d-flex align-items-center mb-2 mb-md-0 minmum-title">
				<div class="con">
					<p class="mb-0" style="line-height:1" title="Formore information concerning the location of the University of Greater manchester, Deane Road, Bolton, United Kingdom, use google map and search through this postcode  BL35AB.">
						<span class="fa fa-map-marker"> </span>
						&nbsp;Location:&nbsp;UGM, Deane Road, Bolton, UK.
					</p>
				</div>
			</div>
			<div class="col-md d-flex justify-content-start justify-content-md-end align-items-center">
				<p class="ftco-social d-flex">
					<a style="background:transparent" placeholder="Location" href="#" title="Location University of Greater manchester, Deane Road, Bolton, BL3 5AB United Kingdom." class="d-flex align-items-center justify-content-center">
						<span class="icon fa fa-map-marker"></span>
					</a>
					<a style="background:transparent" placeholder="E-mail" href="#" title="E-mail us at pen1crt@bolton.ac.uk" class="d-flex align-items-center justify-content-center">
						<span class="fa fa-envelope-o"></span>
					</a>
					<a style="background:transparent;" placeholder="Linkedin" href="#" title="Search us at linkedin Using https://www.linkedin.com/in/paul-en85/" class="d-flex align-items-center justify-content-center">
						<span  class="fab fa-linkedin"></span>
					</a>
				</p>
			</div>
		</div>
		<nav class="navbar navbar-expand-lg  ftco-navbar-light">
			<div class="container-xl">
				<a class="navbar-brand" href="./index.php">
					<div class="user-profile">
                        <div class="user-avatar" style="font-size:12px !important;">User</div>
                        <span>
                            <?php 
                                if(isset($_SESSION['user_id'])){ 
                                    echo $_SESSION['fullname']; 
                                } 
                            ?>
                        </span>
                    </div>
					<span class="minmum-title" style="margin-top:8px !important;">
						<div class="user">
							<strong style="color:#FE0505">
								<?php 
									echo "Welcome to: A Predictive Analytics System for Modelling Sub-National Voter Behaviour in Nigeria Using Machine Learning. ";
									if(isset($_GET['reg_information'])){ 
										echo $_GET['reg_information']; 
									}
								?>
							</strong>
						</div>
					</span>
				</a>
				<button 
					class="navbar-toggler" 
					type="button" 
					data-bs-toggle="collapse" 
					data-bs-target="#navbarSupportedContent" 
					aria-controls="navbarSupportedContent" 
					aria-expanded="false" 
					aria-label="Toggle navigation">
					<span class="fa fa-bars"></span> Logout
				</button>
				<div class="collapse navbar-collapse" id="navbarSupportedContent">
					<ul class="navbar-nav ms-auto mb-2 mb-lg-0">
						<li class="nav-item">
							<a class="nav-link" href="./pdaml_db.php?action=LOGOUT" style="height:12px !important; margin:8px;">
							<i class="fas fa-sign-out-alt"></i>
								Logout
							</a>
						</li>
					</ul>
				</div>
			</div>
		</nav>
	</div>
</div>