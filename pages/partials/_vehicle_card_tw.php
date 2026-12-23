<?php
/**
 * Vehicle Card — Tailwind variant
 *
 * Expects a $vehicle array with at minimum:
 *   id, make, model, year, price, available (bool)
 *
 * Optional: mileage, fuel_type, transmission, image_url, finance_note
 *
 * Usage:
 *   $vehicle = [...];
 *   include __DIR__ . '/partials/_vehicle_card_tw.php';
 */

$v_id           = (int)   ($vehicle['id']            ?? 0);
$v_make         = h($vehicle['make']          ?? 'Unknown');
$v_model        = h($vehicle['model']         ?? 'Model');
$v_year         = (int)   ($vehicle['year']           ?? date('Y'));
$v_price        = (float) ($vehicle['price']          ?? 0);
$v_available    = (bool)  ($vehicle['available']      ?? true);
$v_mileage      = isset($vehicle['mileage'])    ? number_format((int)$vehicle['mileage']) . ' km' : null;
$v_fuel         = h($vehicle['fuel_type']     ?? '');
$v_trans        = h($vehicle['transmission']  ?? '');
$v_image        = h($vehicle['image_url']     ?? '');
$v_finance      = h($vehicle['finance_note']  ?? '');

$v_detail_url   = url('vehicle/' . $v_id);
$v_inquire_url  = url('inquire?vehicle_id=' . $v_id);
$v_price_fmt    = 'KES ' . number_format($v_price);
$v_badge_class  = $v_available ? 'vc-badge--available' : 'vc-badge--sold';
$v_badge_label  = $v_available ? 'Available'           : 'Sold';

// Fallback image (plain SVG placeholder)
$v_placeholder  = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='640' height='360' viewBox='0 0 640 360'%3E%3Crect fill='%231c1c1c' width='640' height='360'/%3E%3Ctext x='50%25' y='50%25' fill='%23555' font-family='sans-serif' font-size='16' text-anchor='middle' dy='.35em'%3ENo Image%3C/text%3E%3C/svg%3E";
?>

<article class="vc-card" id="vc-<?php echo $v_id; ?>" data-vehicle-id="<?php echo $v_id; ?>">

  <!-- Image -->
  <div class="vc-image-wrap">
    <img
      src="<?php echo $v_image ?: $v_placeholder; ?>"
      alt="<?php echo "$v_year $v_make $v_model"; ?>"
      loading="lazy"
      width="640"
      height="360"
      onerror="this.src='<?php echo $v_placeholder; ?>'"
    >
    <!-- Availability badge -->
    <span class="vc-badge <?php echo $v_badge_class; ?>" aria-label="<?php echo $v_badge_label; ?>">
      <span class="vc-badge-dot" aria-hidden="true"></span>
      <?php echo $v_badge_label; ?>
    </span>
  </div>

  <!-- Body -->
  <div class="vc-body">

    <p class="vc-brand"><?php echo $v_make; ?></p>

    <h3 class="vc-title"><?php echo "$v_year $v_model"; ?></h3>

    <!-- Spec chips -->
    <?php if ($v_mileage || $v_fuel || $v_trans || $v_year): ?>
    <ul class="vc-specs" role="list">
      <?php if ($v_year): ?>
      <li class="vc-spec-chip">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <?php echo $v_year; ?>
      </li>
      <?php endif; ?>
      <?php if ($v_mileage): ?>
      <li class="vc-spec-chip">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2a10 10 0 1 0 10 10"/><path d="M12 6v6l4 2"/></svg>
        <?php echo $v_mileage; ?>
      </li>
      <?php endif; ?>
      <?php if ($v_fuel): ?>
      <li class="vc-spec-chip">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 22V8l9-6 9 6v14"/><path d="M9 22V12h6v10"/></svg>
        <?php echo $v_fuel; ?>
      </li>
      <?php endif; ?>
      <?php if ($v_trans): ?>
      <li class="vc-spec-chip">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="5" r="2"/><circle cx="5" cy="19" r="2"/><circle cx="19" cy="19" r="2"/><line x1="12" y1="7" x2="12" y2="13"/><line x1="12" y1="13" x2="5" y2="17"/><line x1="12" y1="13" x2="19" y2="17"/></svg>
        <?php echo $v_trans; ?>
      </li>
      <?php endif; ?>
    </ul>
    <?php endif; ?>

    <!-- Price -->
    <div class="vc-price-row">
      <div>
        <p class="vc-price-label">Asking Price</p>
        <p class="vc-price"><?php echo $v_price_fmt; ?></p>
        <?php if ($v_finance): ?>
        <p class="vc-finance"><?php echo $v_finance; ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Actions -->
    <div class="vc-actions">
      <a href="<?php echo $v_detail_url; ?>"
         class="vc-btn-primary"
         id="vc-view-<?php echo $v_id; ?>">
        View Details
      </a>
      <a href="<?php echo $v_inquire_url; ?>"
         class="vc-btn-secondary"
         id="vc-inquire-<?php echo $v_id; ?>">
        Inquire
      </a>
    </div>

  </div><!-- /.vc-body -->

</article>
