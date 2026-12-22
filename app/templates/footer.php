</main>
<footer><small>&copy; <?= date('Y') ?> Task Manager &middot; UFAZ — Web Programming II</small></footer>
</div>
<?php if (in_array($page ?? '', ['dashboard', 'statistics'], true)): ?>
    <script src="assets/js/chart.umd.min.js" defer></script>
    <script src="assets/js/statistics.js" defer></script>
<?php endif ?>
</body>
</html>
