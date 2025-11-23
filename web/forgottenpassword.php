<section class="ftco-section">
	<div class="container-xl">
		<div class="row g-lg-5">
			<div class="mt-0 my-lg-5 py-5">
				<h1 class="mb-4" id="pettitle" style="margin-top:-85px; float:left;">Reset Password</h1>
				<p id="justify" style="text-align:justify;">
					<form method="post" action="pdaml_db.php" name="forgottenpdaml" enctype="multipart/form-data"> 
						<div class="title">Forgotten password?</div>
						<div class="form-label" style="margin:-20px 0px 25px 0px; margin-top:2.5em; color:#6B7CD2">
							Please enter your registered email and ensure that the email address is accessible so the user can receive the new password,
							or If you have not registered, please click on  
							<a href="./createaccount.php">Create Account</a>. 
							<font style="color:#FE0505">
								Note: 
							</font>
							The field marked with 
							<font style="color:#FE0505">
								*
							</font> 
							is mandatory. 
							<font style="color:#FE0505"> 
								<?php 
									if(isset($_GET['pass_error'])){ echo $_GET['pass_error']; }
								?> 
							</font> 
							<br claer="all" />
						</div>
						<div class="input-wrapper">
							<label for="full_name" class="form-label">Email<font style="color:#FE0505">*</font></label>
						    <i class="fa fa-envelope"></i>
							<input type="text" name="user_email" class="form-control" required>
						</div>
						<div class="mb-3"><br /></div>
						<p style="text-align:center; padding:5px 0px;"> 
							<button class="btn-submit" name="action" value="FORGOTTENPASS" style="width:120px !important;"> Reset </button> 
							&nbsp; 
							<input type="reset" style="width:120px !important;" class="btn-submit" value="Cancel" />
						</p> <br />            
					</form> 
				</p>
			</div>
		</div>
	</div>
</section>