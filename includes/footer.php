  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="brand-logo brand-logo--light">
            <?= brand_logo_svg(true) ?>
            <span class="brand-text">22<strong>COFFEE</strong></span>
          </a>
          <p class="footer-desc">
            Không gian cà phê rang mộc 3 tầng tại Yên Bái — nơi mỗi tách cà phê là một khoảng lặng dễ chịu để trò chuyện, làm việc và tái tạo năng lượng.
          </p>
          <div class="footer-socials">
            <a href="https://www.facebook.com/khanhvu.2912/" target="_blank" rel="noopener" aria-label="Facebook">
              <img src="coffeeshopdestop-master/assets/img/f.svg" alt="Facebook" />
            </a>
            <a href="https://www.instagram.com/___khanhvu/" target="_blank" rel="noopener" aria-label="Instagram">
              <img src="coffeeshopdestop-master/assets/img/instagram.svg" alt="Instagram" />
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Khám phá</h4>
          <ul>
            <li><a href="index.php">Trang chủ</a></li>
            <li><a href="menu.php">Thực đơn hôm nay</a></li>
            <li><a href="combo.php">Combo &amp; Đặt nhóm</a></li>
            <li><a href="about.php">Câu chuyện 22COFFEE</a></li>
            <li><a href="contact.php">Liên hệ &amp; Bản đồ</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Tài khoản</h4>
          <ul>
            <li><a href="sign.php">Đăng nhập / Đăng ký</a></li>
            <li><a href="cart.php">Giỏ hàng của bạn</a></li>
            <li><a href="orders.php">Lịch sử đơn hàng</a></li>
            <li><a href="profile.php">Thông tin cá nhân</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Liên hệ</h4>
          <ul class="footer-contact">
            <li><i class="fa-solid fa-location-dot"></i> <a href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener"><?= e(STORE_ADDRESS) ?></a></li>
            <li><i class="fa-solid fa-envelope"></i> <a href="mailto:vukhanh12345@gmail.com">vukhanh12345@gmail.com</a></li>
            <li><i class="fa-solid fa-phone"></i> <a href="tel:0395367117">0395 367 117</a></li>
            <li><i class="fa-regular fa-clock"></i> <span>07:00 – 22:30 (Mỗi ngày)</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>© 2026 22COFFEE — Thiết kế &amp; phát triển bởi Vũ Trọng Khánh.</p>
        <p class="footer-note">Cà phê nguyên chất rang mộc • <?= e(STORE_ADDRESS) ?></p>
      </div>
    </div>
  </footer>

  <script src="assets/js/app.js?v=4.3"></script>
</body>
</html>
