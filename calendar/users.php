<?php include('includes/loader.php'); ?>
<?php include('includes/functions.php'); ?>

  <?php include('tpl/head.php'); ?>

  <body>

    <?php include('tpl/header.php'); ?>
	
    <div class="container" style="margin-top: 80px;">
	  
      <a href="dashboard.php" style="margin-bottom: 30px; text-decoration: none; display: block;">&larr; View Events</a>
		
      <div class="clearfix"></div>
      
      <?php
		if(isset($_GET['action'])) 
		{
			if(isset($_GET['id']) && isset($_GET['username']))
			{
				$user_id = $_GET['id'];
				$username = $_GET['username'];
				$d = delete_user($user_id, $username);
				if($d)
				{
					echo '<div class="alert alert-info">User removed</div>';
				} else {
					echo '<div class="alert alert-info">Unable to remove user. You must have at least 1 user</div>';
				}
			} else {
				echo '<div class="alert alert-info">Error. Something went wrong!</div>';
			}
		}
	  ?>
		
      <div class="box">
        <div class="header"><h4>Users</h4></div>
        <div class="content pad"> 
            
            <div id="users-list">
            
                <div class="btn-toolbar">
					<a href="user.php" class="btn btn-primary">New User</a>
				</div>
				<div class="users-tbl">
					<table class="table">
					  <thead>
						<tr>
						  <th>#</th>
						  <th>Username</th>
						</tr>
					  </thead>
					  <tbody>
					  <?php
						$users = list_users();
						$demos = array('demo', 'testuser', 'demouser');
						if($users):
							foreach($users as $user)
							{
								$deleteQuery = '?action=delete&id='.$user['id'].'&username='.$user['username'];
								$editQuery = '?id='.$user['id'].'&username='.$user['username'];
								?>
								<tr>
								  <td><?php echo $user['id']; ?></td>
								  <td><?php echo $user['username']; ?></td>
								  <td>
									  <?php if(!in_array($user['username'], $demos)): ?>
									  <a href="user-edit.php<?php echo $editQuery; ?>"><i class="bi bi-pencil"></i></a>
									  <?php endif; ?>
									  <a href="users.php<?php echo $deleteQuery; ?>" role="button" data-toggle="modal"><i class="bi bi-trash"></i></a>
								  </td>
								</tr>
								<?php
							}
						else:
							?>
							<tr>
								<td>Database connection issue! Check your database credentials.</td>
							</tr>
							<?php
						endif;
					  ?>
					  </tbody>
					</table>
				</div>
                
            </div>
            
        </div> 
    </div>
    
    </div> <!-- /container -->
    
    <?php include('tpl/scripts.php'); ?>

  </body>
</html>