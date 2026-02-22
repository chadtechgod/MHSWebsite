        </div><!-- /.container -->
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>Millersburg Historical Society</p>
                    <p>Millersburg, PA</p>
                    <p>Email: info@millersburghistory.org</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/index.php">Home</a></li>
                        <li><a href="/gallery.php">Photo Gallery</a></li>
                        <li><a href="/documents.php">Historical Documents</a></li>
                        <li><a href="/about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <p>Stay connected with Millersburg history</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Millersburg Historical Society. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="/static/js/main.js"></script>
    <?php if (!empty($extra_js)): ?>
        <script src="/static/js/<?= htmlspecialchars($extra_js) ?>"></script>
    <?php endif; ?>
</body>
</html>
