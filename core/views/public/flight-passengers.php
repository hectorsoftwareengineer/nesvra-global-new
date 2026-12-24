<?= page_hero('Passenger details', 'Enter names exactly as they appear on each passport.', [['Flights', url('/flights')], ['Passengers']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px;grid-template-columns:1.3fr .7fr">
  <form data-validate data-next="<?= e(url('/flights/review')) ?>"><div data-pax-forms></div>
    <fieldset class="card card-pad"><legend class="bold">Contact for this booking</legend><div class="form-grid mt-8"><?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email']) ?><?= field('phone', 'Mobile number', 'tel', ['required' => true, 'autocomplete' => 'tel']) ?></div></fieldset>
    <button class="btn btn-primary btn-lg mt-16" type="submit">Review booking</button></form>
  <aside class="card card-pad sticky-side"><h2 style="font-size:1.1rem">Your flight</h2><div data-flight-summary></div></aside>
</div></section>
