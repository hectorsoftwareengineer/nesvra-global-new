<?= page_hero('Contact NESVRA', 'Choose the team you need. Rihana can often answer straight away.', [['Contact']]) ?>
<section class="section-sm"><div class="container grid g-4">
  <?php foreach ([['customer-service-2-line', 'Customer support', 'Orders, payments, accounts.', '/support', 'ib-purple'], ['briefcase-4-line', 'Business and sales', 'Agents, merchants, corporate, API.', '/business/contact', 'ib-emerald'], ['mic-line', 'Media', 'Press and interview requests.', '/newsroom/media-enquiries', 'ib-pink'], ['shield-keyhole-line', 'Security', 'Report a vulnerability or fraud.', '/support/report-problem', 'ib-navy']] as $c): ?>
  <a class="card card-hover feature-card" href="<?= url($c[3]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble <?= $c[4] ?>"><?= icon($c[0]) ?></span><h3><?= e($c[1]) ?></h3><p><?= e($c[2]) ?></p></a>
  <?php endforeach; ?>
</div></section>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:28px">
  <form class="card card-pad-lg" data-validate data-reset data-endpoint="support.tickets.create.contact" data-success="Thank you. Your message has been sent and we will reply by email."><h2 style="font-size:1.2rem">Send us a message</h2>
    <div class="form-grid"><?= field('name', 'Name', 'text', ['required' => true, 'autocomplete' => 'name']) ?><?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email']) ?><?= field('topic', 'Topic', 'select', ['required' => true, 'options' => ['' => 'Choose', 'order' => 'An order', 'account' => 'My account', 'business' => 'Business', 'other' => 'Something else']]) ?><?= field('ref', 'Order reference (optional)', 'text', []) ?><?= field('message', 'Message', 'textarea', ['required' => true, 'minlength' => 10, 'full' => true]) ?></div>
    <button class="btn btn-primary mt-16" type="submit">Send message</button></form>
  <div class="card card-pad"><h2 style="font-size:1.2rem">Company details</h2><?= notice('info', '<p>Registered company name, address, phone number and verified social accounts will be published here once confirmed. We do not publish unverified contact details.</p>') ?><button class="btn btn-primary mt-16" data-rihana-launch="">Chat with Rihana</button></div>
</div></section>
