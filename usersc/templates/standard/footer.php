<?php
require_once $abs_us_root.$us_url_root.'usersc/templates/'.$settings->template.'/container_close.php'; //custom template container

require_once $abs_us_root.$us_url_root.'users/includes/page_footer.php';

?>






<!-- Footer -->
<footer class="fixed-bottom bg-white d-print-none"> <!-- ESTABA ESTO: <footer class="sticky-footer bg-white"> -->
  <div class="container my-auto">
    <div class="copyright d-print-none text-center my-auto text-muted">
      <span class="d-print-none">Copyright &copy;<?php echo date('Y'); ?> <a href="mailto:pepocero@gmail.com" style="text-decoration: none; color:inherit;"> Pepocero Web Design </a> <!-- <?php //echo $settings->site_name; ?> --></span>
    </div>
  </div>
</footer>
<!-- End of Footer -->

<?php require_once $abs_us_root.$us_url_root.'users/includes/html_footer.php'; ?>
