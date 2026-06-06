<?php $useDataTables = $useDataTables ?? false; ?>
<?php if (Auth::check()): ?>
            </div>
        </section>
    </div>
    <footer class="main-footer">
        <strong>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(APP_NAME); ?></strong>
    </footer>
</div>
<?php else: ?>
</div>
<?php endif; ?>
<script src="<?php echo assetUrl('plugins/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo assetUrl('plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?php echo assetUrl('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js'); ?>"></script>
<script src="<?php echo assetUrl('dist/js/adminlte.min.js'); ?>"></script>
<?php if ($useDataTables): ?>
<script src="<?php echo assetUrl('plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo assetUrl('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script>
$(function () {
    $('.datatable').each(function () {
        var $table = $(this);
        $table.DataTable({
            paging: false,
            searching: true,
            info: false,
            order: [],
            language: {
                emptyTable: $table.data('empty-text') || 'No records found.'
            }
        });
    });
});
</script>
<?php endif; ?>
</body>
</html>
