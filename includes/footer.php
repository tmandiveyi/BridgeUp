<?php
/**
 * Shared page footer.
 * Set $include_tasks_js = true before including this file on pages that need tasks.js.
 */
?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <span>&copy; <?= e(date('Y')) ?> BridgeUp &mdash; Ashesi University Web Technologies Project</span>
        <span class="footer-tagline">Student skills. Community impact.</span>
    </div>
</footer>
<?php if (!empty($include_tasks_js)): ?>
    <script src="<?= e(base_url('assets/js/tasks.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
