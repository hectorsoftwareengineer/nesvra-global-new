<?php $ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper($params['ref'] ?? '')); ?>
<?= page_hero('Change or cancel flight ' . $ref, 'Tell us what you want to change. We check the fare rules and show any cost before anything happens.', [['Flights', url('/flights')], ['Manage', url('/flights/manage/' . $ref)], ['Change']], 'travel') ?>
<section class="section-sm"><div class="container-narrow"><form class="card card-pad-lg" data-validate data-endpoint="travel.flights.book.change" data-success="Change request sent. We will confirm any fee before anything changes.">
  <?= field('type', 'What do you need?', 'select', ['required' => true, 'options' => ['' => 'Choose one', 'date' => 'Change date', 'route' => 'Change route', 'cancel' => 'Cancel and request refund', 'name' => 'Correct a name']]) ?>
  <div class="mt-16"><?= field('new_date', 'New date (if changing date)', 'date', []) ?></div>
  <div class="mt-16"><?= field('details', 'Details', 'textarea', ['required' => true, 'minlength' => 10]) ?></div>
  <button class="btn btn-primary mt-16" type="submit">Send request</button></form></div></section>
