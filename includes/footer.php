            <div class="hk-footer-wrap container">
                <footer class="footer">
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
<p>Developed By<a href="https://phpscriptsonline.com/" class="text-dark">©2021 Phpscriptsonline.com</a></p>
                        </div>
                    </div>
                </footer>
            </div>
            <script>
            (function () {
                var token = <?php echo json_encode(csrf_token()); ?>;
                document.querySelectorAll('form[method="post"], form[method="POST"]').forEach(function (form) {
                    if (form.querySelector('input[name="csrf_token"]')) return;
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'csrf_token';
                    input.value = token;
                    form.appendChild(input);
                });
            }());
            </script>
