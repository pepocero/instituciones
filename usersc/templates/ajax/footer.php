<?php
require_once $abs_us_root . $us_url_root . 'usersc/templates/' . $settings->template . '/container_close.php'; //custom template container

require_once $abs_us_root . $us_url_root . 'users/includes/page_footer.php';

?>


<footer>
<p align="center">&copy; <?php echo date("Y"); ?> <?=$settings->copyright; ?></p>
</footer>
<?php require_once($abs_us_root.$us_url_root.'users/includes/html_footer.php');?>
