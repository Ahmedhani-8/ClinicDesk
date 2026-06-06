<?php if (!isset($paginator) || !($paginator instanceof Paginator) || $paginator->totalPages() <= 1): ?>
    <?php return; ?>
<?php endif; ?>
<?php
$query = $_GET;
unset($query['p']);
$base = 'index.php?' . http_build_query($query);
$sep = str_contains($base, '?') && !str_ends_with($base, '?') ? '&' : '';
?>
<nav aria-label="Page navigation" class="mt-3">
    <ul class="pagination justify-content-center mb-0">
        <li class="page-item<?php echo $paginator->hasPrev() ? '' : ' disabled'; ?>">
            <a class="page-link" href="<?php echo htmlspecialchars($base . $sep . 'p=' . ($paginator->current() - 1)); ?>">Previous</a>
        </li>
        <?php for ($i = 1; $i <= $paginator->totalPages(); $i++): ?>
            <li class="page-item<?php echo $i === $paginator->current() ? ' active' : ''; ?>">
                <a class="page-link" href="<?php echo htmlspecialchars($base . $sep . 'p=' . $i); ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item<?php echo $paginator->hasNext() ? '' : ' disabled'; ?>">
            <a class="page-link" href="<?php echo htmlspecialchars($base . $sep . 'p=' . ($paginator->current() + 1)); ?>">Next</a>
        </li>
    </ul>
</nav>
