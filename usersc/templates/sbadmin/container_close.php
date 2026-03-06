<!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <div style="height: 8vh;"> </div><!-- ESPACIO VERTICAL -->
            <!-- Footer -->
            <footer class="fixed-bottom bg-white d-print-none"> <!-- ESTABA ESTO: <footer class="sticky-footer bg-white"> -->
                <div class="container my-auto">
                    <div class="copyright d-print-none text-center my-auto text-muted">
                        <span class="d-print-none">Copyright &copy;<?php echo date('Y'); ?> <a href="mailto:pepocero@gmail.com" style="text-decoration: none; color:inherit;"> Pepocero Web Design </a> <!-- <?php //echo $settings->site_name; ?> --></span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">¿Deseas salir?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Selecciona "salir" si quieres terminar la sesión actual.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                <a class="btn btn-primary" href="<?= $us_url_root ?>users/logout.php">Salir</a>
            </div>
        </div>
    </div>
</div>