<?php get_header(); ?>
<section class="hero"><div class="wrap">
  <span class="kicker">Checked daily</span>
  <h1>Game codes, settings and tools that actually help</h1>
  <p class="summary">Working redeem codes for the games you play, sensitivity settings matched to your phone and grip, and free tools — every page date-stamped with honest notes on what we verified and what we could not.</p>
  <div class="hero-cta">
    <?php $ff = get_page_by_path('free-fire-redeem-codes'); if ($ff) : ?><a class="btn" href="<?php echo esc_url(get_permalink($ff)); ?>">Free Fire codes</a><?php endif; ?>
    <?php $rb = get_page_by_path('roblox-codes'); if ($rb) : ?><a class="btn btn-ghost" href="<?php echo esc_url(get_permalink($rb)); ?>">Roblox codes</a><?php endif; ?>
    <?php $sc = get_page_by_path('tools/sensitivity-calculator'); if ($sc) : ?><a class="btn btn-ghost" href="<?php echo esc_url(get_permalink($sc)); ?>">Sensitivity calculator</a><?php endif; ?>
  </div>
</div></section>

<div class="wrap">
  <section class="sec">
    <h2 class="sec-title"><span class="bar"></span>Redeem codes</h2>
    <div class="grid">
      <?php
      dp_page_card('free-fire-redeem-codes', 'Free Fire', 'Daily redeem codes with region and expiry caveats, plus how to claim them safely.');
      dp_page_card('roblox-codes', 'Roblox', 'Working codes for Blox Fruits, Grow a Garden, Fisch and more top games.');
      dp_page_card('genshin-impact-codes', 'Genshin Impact', 'Active codes for Primogems and Mora, with expiry dates and redemption steps.');
      dp_page_card('honkai-star-rail-codes', 'Honkai: Star Rail', 'Stellar Jade codes checked daily, including livestream batches.');
      dp_page_card('wuthering-waves-codes', 'Wuthering Waves', 'Astrite codes and exactly where to redeem them in game.');
      dp_page_card('zenless-zone-zero-codes', 'Zenless Zone Zero', 'Polychrome codes checked daily, including livestream batches.');
      dp_page_card('whiteout-survival-gift-codes', 'Whiteout Survival', 'Gift codes with working and disputed codes labelled honestly.');
      dp_page_card('codes', 'All codes', 'Every codes page on OGamei in one place.');
      ?>
    </div>
  </section>

  <section class="sec">
    <h2 class="sec-title"><span class="bar"></span>Guides and settings</h2>
    <div class="grid">
      <?php
      dp_page_card('pubg-mobile-sensitivity-settings', 'PUBG Mobile', 'Camera, ADS and gyro settings by phone class and finger style, with import codes.');
      dp_page_card('free-fire-sensitivity-settings', 'Free Fire', 'Headshot sensitivity settings by play style and phone class, with fine-tuning steps.');
      dp_page_card('guides', 'All guides', 'Settings and how-to guides for mobile games.');
      ?>
    </div>
  </section>

  <section class="sec">
    <h2 class="sec-title"><span class="bar"></span>Free tools</h2>
    <div class="grid">
      <?php
      dp_page_card('tools/sensitivity-calculator', 'Tool', 'Build a PUBG, Free Fire or COD Mobile sensitivity profile for your device and grip.');
      dp_page_card('tools/stylish-name-generator', 'Tool', 'Stylish gaming names with symbols, ready to copy into your game.');
      dp_page_card('tools', 'All tools', 'Every free OGamei tool in one place.');
      ?>
    </div>
  </section>

  <section class="sec trust">
    <h2 class="sec-title"><span class="bar"></span>How we check</h2>
    <p>Codes pages are cross-checked against reputable trackers and official announcements every day, and each page shows its last-checked date. We say plainly when a code has not been redeem-tested on a live account. We never publish diamond, Robux or Primogem "generators" — those are scams, and official codes are the only legitimate free route.</p>
  </section>
</div>
<?php get_footer(); ?>
