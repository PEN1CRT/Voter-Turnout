<section class="ftco-section">
	<div class="container-xl">
		<div class="row g-lg-5">
			<div class="mt-0 my-lg-5 py-5">
				<h1 class="mb-4" id="pettitle" style="margin-top:-85px; float:left;">Create Account</h1>
				<p id="justify" style="text-align:justify;">
					<form method="post" action="pdaml_db.php" name="newpdaml" enctype="multipart/form-data"> 
						<div class="title">Create a new login profile by filling in all the required fields accurately.</div>
						<div class="form-label" style="margin:-20px 0px 25px 0px; margin-top:2.5em; color:#6B7CD2">
							Ensure that your information is correctly filled, or If you have already registered, please click on 
							<a href="./newpridective.php">Login</a>. 
							If you have already registered and forgotten your password, please click on 
							<a href="./forgottenpassword.php">Reset Password</a>. 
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
							<label for="full_name" class="form-label">Full Name <font style="color:#FE0505">*</font></label>
							<i class="fa fa-user"></i>
							<input type="text" name="full_name" class="form-control" required>
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Username <font style="color:#FE0505">*</font></label>
							<i class="fa fa-user"></i>
							<input type="text" name="user_name" class="form-control" required>
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Email<font style="color:#FE0505">*</font></label>
						    <i class="fa fa-envelope"></i>
							<input type="text" name="user_email" class="form-control" required pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Please enter a valid email address.">
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Password <font style="color:#FE0505">*</font></label>
							<i class="fa fa fa-lock"></i>
							<input type="text" name="user_password" class="form-control" required>
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Confirm <font style="color:#FE0505">*</font></label>
							<i class="fa fa fa-lock"></i>
							<input type="text" name="user_confirm" class="form-control" required>
						</div>
						<div class="mb-3"><br /></div>
						<p style="text-align:center; padding:5px 0px;"> <button class="btn-submit" name="action" value="NEW_PDAML" style="width:120px !important;">  Create </button> &nbsp; <input type="reset" style="width:120px !important;" class="btn-submit" value="Cancel" /></p> <br />            
					</form> 
				</p>
			</div>
		</div>
	</div>
</section>