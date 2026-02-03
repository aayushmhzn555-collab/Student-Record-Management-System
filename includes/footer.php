    </div> 
</main> 

<footer style="background: #2c3e50; color: white; padding: 12px 0;">
    <div style="width: 90%; max-width: 1200px; margin: 0 auto; padding: 8px 20px;">
        <div style="text-align: center;">
            <p style="margin: 0; font-size: 14px; font-weight: 500;">
                Student Management System
            </p>
            <p style="margin: 4px 0 0 0; font-size: 13px; color: #95a5a6;">
                &copy; <?php echo date('Y'); ?> All rights reserved
            </p>
        </div>
    </div>
</footer>

</div> 

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteLinks = document.querySelectorAll('a[onclick*="confirm"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    });

    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => alert.style.opacity = '0.9', 3000);
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 8000);
    });
});
</script>
</body>
</html>
