<?php
if (!isset($offers, $submit, $nonce)) return;
$attr = static function ($value) { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); };
?>
<form class="wpt" method="post" data-offers="<?= $attr($offers) ?>" data-submit="<?= $attr($submit) ?>" data-nonce="<?= $attr($nonce) ?>">
  <header><strong><b aria-hidden="true">↗</b> WP Transfers</strong><span>Berlin &nbsp; / &nbsp; DE &nbsp; · &nbsp; <?= $submit ? 'Booking' : 'Demo mode' ?></span></header>
  <div class="wpt-layout">
    <div class="wpt-fields">
      <small data-stage>01 &nbsp; / &nbsp; JOURNEY</small>
      <h2>Plan your ride</h2>
      <fieldset data-trip>
        <div class="wpt-switch">
          <label><input type="radio" name="booking_type" value="airport" checked>Airport transfer</label>
          <label><input type="radio" name="booking_type" value="long-distance">Long distance</label>
        </div>
        <div class="wpt-route">
          <label>Pick-up<input required name="pickup_location" maxlength="160" value="Berlin Brandenburg Airport (BER)"></label>
          <button type="button" data-swap aria-label="Swap locations">⇅</button>
          <label>Destination<input required name="dropoff_location" maxlength="160" placeholder="Street, hotel or station" <?= !$submit ? 'value="Berlin Hauptbahnhof"' : '' ?>></label>
        </div>
        <div class="wpt-pair">
          <label>Pick-up date<input required type="date" name="booking_date"></label>
          <label>Time in Berlin<input required type="time" name="booking_time" value="10:30"></label>
        </div>
        <div class="wpt-pair">
        <?php foreach (['passengers'=>'Passengers','luggage'=>'Bags','baby_seats'=>'Child seats'] as $key=>$label): ?>
          <label><?= $label ?><input required name="<?= $key ?>" type="number" min="<?= $key==='passengers'?1:0 ?>" max="127" value="<?= $key==='passengers'?2:0 ?>"></label>
        <?php endforeach; ?>
        </div>
        <div class="wpt-note">Count children as passengers. Child seats cost €5 each.</div>
      </fieldset>
      <fieldset data-contact hidden disabled>
        <button data-back type="button">← Edit journey</button>
        <p data-itinerary></p>
        <?php if ($submit): ?>
        <div class="wpt-pair">
          <label>First name<input name="first_name" autocomplete="given-name" required maxlength="50"></label>
          <label>Last name<input name="last_name" autocomplete="family-name" required maxlength="50"></label>
        </div>
        <label>Email<input type="email" name="email" autocomplete="email" required maxlength="100"></label>
        <label>Phone<input type="tel" name="phone" autocomplete="tel" required maxlength="20"></label>
        <?php else: ?>
        <p>Preview only. No personal details are collected and no payment will be taken.</p>
        <?php endif; ?>
      </fieldset>
      <p data-result role="status" hidden></p>
    </div>
    <aside>
      <div class="wpt-banner">
        <svg viewBox="0 0 340 76" aria-hidden="true" fill="none">
          <path d="M12 60 Q110 -24 232 40 T330 26" stroke="#d6ff71" stroke-width="1.5" stroke-dasharray="4 5"/>
          <g fill="#d6ff71"><circle cx="12" cy="60" r="5"/><circle cx="330" cy="26" r="5"/>
          <path transform="translate(149 15) rotate(10)" d="M19 0Q18 -3 13 -3H5L-6 -18H-10L-5 -3H-15L-20 -8H-22L-20 0L-22 8H-20L-15 3H-5L-10 18H-6L5 3H13Q18 3 19 0"/></g>
        </svg>
        <small>BERLIN &nbsp; / &nbsp; PRIVATE TRANSFER</small>
      </div>
      <h3>Choose a vehicle</h3>
      <div data-options aria-live="polite"></div>
      <button data-retry hidden type="button">Retry quote</button>
      <div data-summary aria-live="polite"></div>
      <p data-error role="alert"></p>
      <button data-next disabled>Continue →</button>
      <noscript>Enable JavaScript to compare fares.</noscript>
    </aside>
  </div>
</form>
