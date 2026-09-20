<section class="ftco-section">
	<div class="container-xl">
		<div class="row g-lg-5">
			<div class="mt-0 my-lg-5 py-5">
				<h1 class="mb-4" id="pettitle" style="margin-top:-85px; float:left;">Login to your Profile</h1>
				<p id="justify" style="text-align:justify;">
					<form method="post" action="pdaml_db.php" name="loginpdaml" enctype="multipart/form-data"> 
						<div class="title">Make sure you have entered the correct username and password in your login details.</div>
						<div class="form-label" style="margin:-20px 0px 25px 0px; margin-top:2.5em; color:#6B7CD2">
							Ensure that your information is correctly filled, or If you have not registered, please click on 
							<a href="./createaccount.php">Create Account</a> or If you have forgotten your password, please click on 
							<a href="./forgottenpassword.php">Forgot Password</a>. 
							<font style="color:#FE0505">
								Note: 
							</font>
							All fields with 
							<font style="color:#FE0505">
								*
							</font> 
							are required. 
							<font style="color:#FE0505"> 
								<?php 
									if(isset($_GET['pass_error'])){ echo $_GET['pass_error']; }
								?> 
							</font> 
							<br claer="all" />
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Username <font style="color:#FE0505">*</font></label>
							<i class="fa fa-user"></i>
							<input type="text" name="user_name" class="form-control" required>
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Password <font style="color:#FE0505">*</font></label>
							<i class="fa fa fa-lock"></i>
							<input type="password" name="user_password" class="form-control" required>
						</div>   
						<div class="mb-3"><br /></div>
						<p style="text-align:center; padding:5px 0px;"> <button class="btn-submit" name="action" value="LOGIN" style="width:120px !important;">  Login </button> &nbsp; <input type="reset" style="width:120px !important;" class="btn-submit" value="Cancel" /></p> <br />            
					</form> 
				</p>
			</div>
		</div>
	</div>
</section>