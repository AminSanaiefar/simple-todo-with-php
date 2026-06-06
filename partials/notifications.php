<?php if (isset($_SESSION['message'])): ?>
<div class="notification-container">
    <div class="notification <?php echo $_SESSION['message_type'] == 'success' ? 'success' : 'error'; ?>">
        <?php
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        ?>
    </div>
</div>
<?php endif; ?>