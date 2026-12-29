</main>
<footer>
  <div class="wrap foot-cols">
    <div class="foot-col">
      <div class="foot-brand"><span class="brand-mark" aria-hidden="true">O</span> OGamei</div>
      <p class="foot-note">Game codes, sensitivity settings and free gaming tools — checked daily, with honest notes on what is verified.</p>
    </div>
    <div class="foot-col">
      <h3>Explore</h3>
      <div class="foot-links"><?php dp_main_nav(); ?></div>
    </div>
    <div class="foot-col">
      <h3>Popular codes</h3>
      <div class="foot-links">
      <?php
      foreach (array('free-fire-redeem-codes' => 'Free Fire codes', 'roblox-codes' => 'Roblox codes', 'genshin-impact-codes' => 'Genshin Impact codes', 'honkai-star-rail-codes' => 'Honkai: Star Rail codes') as $path => $label) {
          $page = get_page_by_path($path);
          if ($page) echo '<a href="' . esc_url(get_permalink($page)) . '">' . esc_html($label) . '</a>';
      }
      ?>
      </div>
    </div>
  </div>
  <div class="wrap foot-base">
    &copy; <?php echo esc_html(wp_date('Y')); ?> OGamei. Not affiliated with Garena, Krafton, Roblox Corporation, HoYoverse or Kuro Games. All game names and trademarks belong to their owners.
    <?php $pp = get_page_by_path('privacy-policy'); if ($pp) : ?> <a href="<?php echo esc_url(get_permalink($pp)); ?>">Privacy Policy</a><?php endif; ?>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
