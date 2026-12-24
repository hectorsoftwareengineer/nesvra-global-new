<?php $ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper($params['ref'] ?? '')); $t = db()->record('tickets', $ref); ?>
<?= page_hero('Ticket ' . $ref, 'Your conversation with the NESVRA support team.', [['Support', url('/support')], [$ref]]) ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:28px">
<?php if ($t): ?>
  <div class="card card-pad-lg"><h2 style="font-size:1.2rem"><?= e($t['subject']) ?></h2><div class="flex gap-8 mb-16"><?= badge($t['status']) ?><span class="badge badge-neutral">Priority: <?= e($t['priority']) ?></span></div>
    <div class="grid gap-12"><div class="r-msg me" style="max-width:100%;align-self:stretch">I placed an order and have not received my code yet.</div><div class="r-msg bot" style="max-width:100%">Thanks for getting in touch. We checked with the supplier and your code was delivered at 14:05. Please check your spam folder.</div></div>
    <form class="mt-16" data-validate data-reset data-endpoint="support.tickets.create.reply" data-success="Reply sent."><div data-fail-panel hidden class="mb-16"></div><?= field('reply', 'Reply', 'textarea', ['required' => true]) ?><button class="btn btn-primary mt-8" type="submit">Send reply</button></form></div>
  <div class="card card-pad"><dl class="kv"><dt>Reference</dt><dd class="mono"><?= e($ref) ?></dd><dt>Topic</dt><dd><?= e($t['topic']) ?></dd><dt>Updated</dt><dd><?= e($t['updated']) ?></dd></dl></div>
<?php else: ?>
  <div class="card"><?= empty_state('Ticket not found', 'Check the reference in your confirmation email. Signed-in customers can see every ticket in their account.', 'ticket-2-line', '<a class="btn btn-primary" href="' . url('/app/support') . '">My support tickets</a>') ?></div>
<?php endif; ?>
</div></section>
