<?php include('includes/loader.php'); ?>
<?php include('includes/functions.php'); ?>
  <?php include('tpl/head.php'); ?>

  <body>

    <?php include('tpl/header.php'); ?>
	
    <div class="container" style="margin-top: 80px;">
	  
		<?php
		if(isset($_GET['id']) && isset($_GET['username']))
		{
		} else {
			echo '<div class="alert alert-info">Unable to edit user</div>';
			exit();
		}
		$formAction = 'user-edit.php?id='.$_GET['id'].'&username='.$_GET['username'];
		if(isset($_POST['new-password']))
		{
			if(strlen($_POST['new-password']) > 6)
			{
				$new_password = $_POST['new-password'];
				$user_id = $_GET['id'];
				$username = $_GET['username'];
				$upd = update_user_password($user_id, $username, $new_password);
				if($upd)
				{
					echo '<div class="alert alert-info">Password updated</div>';
				} else {
					echo '<div class="alert alert-info">Unable to update password</div>';
				}
			} else {
				echo '<div class="alert alert-info">Weak password. It must have more than 6 chars</div>';
			}
		} 
		?>
	  
      <a href="dashboard.php" style="margin-bottom: 30px; text-decoration: none; display: block;">&larr; View Events</a>
		
      <div class="clearfix"></div>
        
      <div class="box">
        <div class="header"><h4>Edit User</h4></div>
        <div class="content pad"> 
		
            <form id="edit_user" method="post" action="<?php echo $formAction; ?>">
                <label>Username:</label>
                <input type="text" class="form-control" name="username" value="<?php echo $_GET['username']; ?>">
                <br />
                <label>Password:</label>
                <input type="password" class="form-control" name="new-password" placeholder="Password">
                <br />
                <button type="submit" name="editUser" class="btn btn-primary pull-right">Update User</button>
            </form>
            
        </div> 
    </div>
    
    </div> <!-- /container -->
    
    <?php include('tpl/scripts.php'); ?>

  </body>
</html>