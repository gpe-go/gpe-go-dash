    </div><!-- end .main-content -->
</div><!-- end .dashboard-layout -->

<div id="toast-container" class="toast-container"></div>

<script src="assets/js/api.js"></script>
<script src="assets/js/app.js"></script>
<?php if (isset($pageScripts)): ?>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?php echo $script; ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
