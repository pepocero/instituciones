<?php
require_once $abs_us_root.$us_url_root.'usersc/templates/'.$settings->template.'/container_close.php'; //custom template container

require_once $abs_us_root.$us_url_root.'users/includes/page_footer.php';

?>


<!----------------------------------- TABULATOR------------------------------------------------------- -->
<link href="https://unpkg.com/tabulator-tables@5.0.7/dist/css/tabulator.min.css" rel="stylesheet">
<!-- ------------------------------------------------------------------------------------------------- -->


<!-- CUSTOM CSS ---------------------------------------------------------------------------------------------- -->
<link rel="stylesheet" type="text/css" href="<?=$us_url_root?>css/custom.css">


<!-- Bootstrap css -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">






    <!-- Bootstrap core JavaScript--> 
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <!-- Core plugin JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js" integrity="sha512-0QbL0ph8Tc8g5bLhfVzSqxe9GERORsKhIn1IrpxDAgUsbBGz/V7iSav2zzW325XGd1OMLdL4UiqRJj702IeqnQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Con esto no funcionan los menúes -->
    <script src="<?=$us_url_root?>usersc/templates/<?=$settings->template?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script> 


    <!-- Custom scripts for all pages-->
    <!-- <script src="<?//=$us_url_root?>usersc/templates/<?//=$settings->template?>/assets/js/sb-admin-2.min.js"></script> -->

      
    <!-- SCRIPT TABULATOR --------------------------------------------------------------------------------------------------->
    <script type="text/javascript" src="https://unpkg.com/tabulator-tables@5.0.7/dist/js/tabulator.min.js"></script>
    <!-- ----------------------------------------------------------------------------------------------------------------- -->

    

    <!-- LUXON DATE FOR TABULATOR -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/luxon/2.2.0/luxon.js"></script>

    <!-- MOMENT FOR TABULATOR -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>
</html>
