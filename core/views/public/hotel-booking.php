<?= page_hero('Guest details', 'Who is staying? The lead guest must be 18 or older.', [['Hotels', url('/hotels')], ['Guest details']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px;grid-template-columns:1.3fr .7fr">
  <form class="card card-pad-lg" data-validate data-travel-confirm="hotels"><div class="form-grid">
    <?= field('first', 'Lead guest first name', 'text', ['required' => true, 'autocomplete' => 'given-name']) ?><?= field('last', 'Lead guest last name', 'text', ['required' => true, 'autocomplete' => 'family-name']) ?>
    <?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email']) ?><?= field('phone', 'Phone', 'tel', ['required' => true, 'autocomplete' => 'tel']) ?>
    <?= field('requests', 'Special requests (not guaranteed)', 'textarea', ['full' => true, 'maxlength' => 300]) ?></div>
    <div class="field mt-16"><label class="check" for="ht"><input type="checkbox" id="ht" required>I accept the room cancellation policy and <a href="<?= url('/legal/travel') ?>">travel terms</a>.</label></div>
    <?= notice('info', '<p>We confirm the rate and availability with the property before you pay. Your voucher is issued once the property confirms.</p>', 'information-line') ?><div data-fail-panel hidden class="mt-16"></div>
    <button class="btn btn-primary btn-lg mt-16" type="submit">Continue to payment</button></form>
  <aside class="card card-pad sticky-side"><h2 style="font-size:1.1rem">Your stay</h2><div data-hotel-summary></div></aside>
</div></section>
