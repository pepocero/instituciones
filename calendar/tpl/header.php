<nav class="navbar fixed-top navbar-expand-lg navbar-light bg-light">
    <div class="container">
    
       <div id="header">  
            <div id="logo">
                <a class="navbar-brand" href="dashboard.php">Ajax Full Featured Calendar 5</a>
            </div>

            <div id="info">
                <ul id="userBox">
                    <?php if(basename($_SERVER['PHP_SELF']) !== 'index.php') { ?>
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-bs-toggle="dropdown" href="#"> <i class="bi bi-person-square"></i> <?php echo $_SESSION['c_username']; ?> <b class="caret"></b></a>
                        <ul class="dropdown-menu">
							<li class="dropdown-item"><a href="users.php">Users</a></li>
                            <li class="dropdown-item"><a href="user.php">Add User</a></li>
                            <li class="divider"></li>
                            <li class="dropdown-item"><a href="?action=logout"><span class="glyphicon glyphicon-off"></span><strong> Log out</strong></a></li>
                        </ul>
                    </li>
                    <?php } ?>
                </ul>
            </div>
            <div class="clear"></div>
        </div>
	  
      <?php if(basename($_SERVER['PHP_SELF']) !== 'index.php') { ?>	
      <!-- search -->
      <form id="search" class="d-flex">
		<input class="form-control me-2" type="text">
		<button class="btn btn-outline-success" type="button">Search</button>
	  </form>
      <?php } ?>
        
    </div>
</nav>