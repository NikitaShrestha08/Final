</main>
</div>

<script>
    const WEB_ROOT = '<?= WEB_ROOT ?>';
</script>
<script src="<?= WEB_ROOT ?>/assets/js/main.js"></script>
<script>



    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (btn.hasAttribute('data-skip-confirm')) return;

            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });


    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', async function () {
            const orderId = this.dataset.orderId;
            const newStatus = this.value;

            try {
                const formData = new FormData();
                formData.append('action', 'update_status');
                formData.append('order_id', orderId);
                formData.append('status', newStatus);
                formData.append('csrf_token', document.querySelector('[name="csrf_token"]').value);

                const response = await fetch('<?= WEB_ROOT ?>/admin/orders.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    this.className = 'status-select ' + newStatus;
                    showToast('Order status updated', 'success');
                } else {
                    showToast(data.message || 'Failed to update status', 'error');
                    location.reload();
                }
            } catch (error) {
                showToast('An error occurred', 'error');
            }
        });
    });


    document.querySelectorAll('.file-upload').forEach(upload => {
        const input = upload.querySelector('input[type="file"]');
        const preview = upload.querySelector('.file-preview');

        upload.addEventListener('click', () => input.click());

        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (preview) {
                        preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>
</body>

</html>