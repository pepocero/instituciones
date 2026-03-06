<?php 
	include('includes/loader.php'); 
	include('tpl/head.php'); 
?>
  
  <body>
  
  <?php include('tpl/header.php'); ?>
  
  <!-- MAIN -->
    <div id="main" class="container-fluid">
        
        <!-- container content -->
        <div class="container-fluid">
        	
            <div class="row-fluid"><!-- row-fluid -->
                <div id="main-content"><!-- main content -->
                    
					<form class="form-signin" action="dashboard.php" method="post">
					
                      <h1 class="text-center mb-3">AFFC5</h1>
					  
					  <?php
						if(isset($_SESSION['c_username']))
						{
							die('<p class="text-center">You are already logged in. Go to <a href="dashboard.php">Dashboard</a></p>');
						}
						?>
						
					  <?php if(isset($_SESSION['c_loginMessage'])) { ?>
						<div class="alert alert-info">
							<?php echo $_SESSION['c_loginMessage']; unset($_SESSION['c_loginMessage']); ?>
						</div>
					 <?php } ?>
						
					  <div class="form-floating">
						<input type="text" name="username" class="form-control" id="floatingInput" placeholder="Username">
						<label for="floatingInput">Username</label>
					  </div>
					  
					  <div class="form-floating">
						<input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password">
						<label for="floatingPassword">Password</label>
					   </div>
					  
					  <a href="<?php echo dirname($_SERVER['PHP_SELF']); ?>" class="mt10 pull-left">&larr; Back to site</a>
					  
					  <button type="submit" class="w-100 mt-4 btn btn-lg btn-primary">Log in</button>
					  
					</form>
					
                </div><!-- // main content -->
            </div> <!-- // row-fluid -->
        </div> <!-- // container content -->
            
	</div><!-- // container content -->
  
  <?php include('tpl/scripts.php'); ?>
  
  </body>
  
</html>