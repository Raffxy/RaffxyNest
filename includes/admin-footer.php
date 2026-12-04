            </main>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!confirm(form.dataset.confirm || 'Yakin mau menghapus data ini?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
