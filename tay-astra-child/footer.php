<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Security from direct access
}
?>
</div> <!-- ast-container -->
</div><!-- #content -->
<footer id="custom-footer" class="site-footer" role="contentinfo">
	<div class="footer-top">
		<div class="footer-column tweets-feed">
			<!-- Twitter embed -->
			<a class="twitter-timeline" data-height="300" href="https://twitter.com/AirportTransferBerlin" target="_blank">
                <h4 class="tweets-feed">X by AirportTransferBerlin</h4>
            </a>
		</div>
		<div class="footer-column quick-links">
			<div class="footer-quick-links">
				<h4 data-i18n="quick_links"></h4>
				<ul>
					<li><a href="<?php echo esc_url(home_url('/')); ?>" data-i18n="home"></a></li>
					<hr class="footer-divider-small" />
					<li><a href="<?php echo esc_url(home_url('/book-online')); ?>" data-i18n="book"></a></li>
					<hr class="footer-divider-small" />
					<li><a href="<?php echo esc_url(home_url('/areas-covered')); ?>" data-i18n="areas"></a></li>
					<hr class="footer-divider-small" />
					<li><a href="<?php echo esc_url(home_url('/contact')); ?>" data-i18n="contact_link"></a></li>
					<hr class="footer-divider-small" />
					<li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" data-i18n="privacy"></a></li>
				</ul>
			</div>
		</div>
		<div class="footer-column contact-info">
			<h4 data-i18n="contact"></h4>
			<p>📞 <a href="tel:+4917662948160">+49 176 62948160</a></p>
			<p>✉️ <a href="mailto:info@airporttransferberlin.com">info@airporttransferberlin.com</a></p>
			<p>Arvernus GmbH<br>Tübinger Straße 2<br>10715 Berlin</p>
			<?php 
            $cards_image = get_stylesheet_directory() . '/assets/img/cards.webp';
            if (file_exists($cards_image)) {
                echo '<img src="' . get_stylesheet_directory_uri() . '/assets/img/cards.webp" alt="Accepted Cards" style="width:250px; height:auto;" />';
            } else {
                echo '<div style="width:250px; height:27px; background:#f5f5f5; border:1px solid #ddd; margin:10px 0; text-align:center; color:#666; font-size:12px;">Cards image not found</div>';
            }
            ?>
			<p data-i18n="cards_note">All major cards accepted.</p>
		</div>
	</div>
	<hr class="footer-divider" />
	<div class="footer-bottom">
		<div class="footer-social">
			<a href="https://www.facebook.com/AirportTransferBerlin" target="_blank" rel="noopener noreferrer">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
					<path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
				</svg>
			</a>
			<a href="https://x.com/AirportTransferBerlin" target="_blank" rel="noopener noreferrer">
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-twitter" viewBox="0 0 16 16">
					<path d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334q.002-.211-.006-.422A6.7 6.7 0 0 0 16 3.542a6.7 6.7 0 0 1-1.889.518 3.3 3.3 0 0 0 1.447-1.817 6.5 6.5 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.32 9.32 0 0 1-6.767-3.429 3.29 3.29 0 0 0 1.018 4.382A3.3 3.3 0 0 1 .64 6.575v.045a3.29 3.29 0 0 0 2.632 3.218 3.2 3.2 0 0 1-.865.115 3 3 0 0 1-.614-.057 3.28 3.28 0 0 0 3.067 2.277A6.6 6.6 0 0 1 .78 13.58a6 6 0 0 1-.78-.045A9.34 9.34 0 0 0 5.026 15"/>
				</svg>
			</a>
		</div>
		<div class="footer-description">
			<p>&copy; <?php echo date('Y'); ?> <?php echo get_bloginfo('name'); ?> | All rights reserved | Arvernus GmbH, Tübinger Straße 2, 10715 Berlin. Site by Taylon.</p>
			<p><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>" data-i18n="privacy">Privacy Policy</a></p>
		</div>
	</div>
</footer>
</div><!-- #page -->
<?php
	wp_footer(); // Mandatory call
?>
</body>
</html>