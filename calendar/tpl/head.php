<?php
	if(isset($_GET['action']) && $_GET['action'] == 'logout')
	{
		$_SESSION = array();
		header('Location: index.php');
		exit();
	}
?>
<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Ajax Full Featured Calendar 5</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Ajax Full Featured Calendar 5">
    <meta name="author" content="Paulo Regina">

    <!-- core styles -->
    <link href="lib/bootstrap/bootstrap.css" rel="stylesheet">
    <link href="lib/fullcalendar/fullcalendar.css" rel="stylesheet">
    <link href="lib/spectrum/spectrum.css" rel="stylesheet">
    <link href="lib/flatpickr/flatpickr.min.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	
	<!-- admin panel styles -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
	<link href="css/admin.css" rel="stylesheet">
  </head>
