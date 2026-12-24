<?php $problem = !empty($problem); ?>
<?= page_hero($GLOBALS['NV_PAGE']['title'], $problem ? 'Tell us about a bug, a security concern or something that does not work.' : 'Give us the details and we will get back to you.', [['Support', url('/support')], [$problem ? 'Report a problem' : 'New request']]) ?>
<section class="section-sm"><div class="container-narrow"><form class="card card-pad-lg" data-validate data-draft="<?= $problem ? 'problem' : 'ticket' ?>" data-endpoint="support.tickets.create" data-success="Request sent. Your ticket reference is on its way to your inbox.">
  <div class="form-grid">
    <?= field('name', 'Name', 'text', ['required' => true, 'autocomplete' => 'name']) ?><?= field('email', 'Email', 'email', ['required' => true, 'autocomplete' => 'email']) ?>
    <?= field('topic', 'Topic', 'select', ['required' => true, 'options' => $problem ? ['' => 'Choose', 'bug' => 'Something is broken', 'security' => 'Security concern', 'fraud' => 'Suspected fraud', 'accessibility' => 'Accessibility barrier', 'content' => 'Wrong information'] : ['' => 'Choose', 'order' => 'Order or delivery', 'payment' => 'Payment or refund', 'account' => 'Account access', 'esim' => 'eSIM', 'recharge' => 'Airtime or data', 'other' => 'Something else']]) ?>
    <?= field('ref', 'Order or transaction reference', 'text', ['placeholder' => 'Optional', 'maxlength' => 30]) ?>
    <?= field('subject', 'Subject', 'text', ['required' => true, 'maxlength' => 120, 'full' => true]) ?>
    <?= field('details', 'What happened?', 'textarea', ['required' => true, 'minlength' => 20, 'full' => true, 'hint' => 'Do not include passwords, PINs, full card numbers or gift card codes.']) ?>
  </div>
  <div class="field mt-16"><span class="label">Attachments</span><label class="dropzone mt-8" for="sn-file"><?= icon('attachment-2') ?> Choose screenshots or files (PNG, JPG, PDF, up to 5 MB each)<input class="sr-only" type="file" id="sn-file" accept=".png,.jpg,.jpeg,.pdf" multiple data-file-preview="sn-files"></label><div id="sn-files" class="mt-8"></div></div>
  <button class="btn btn-primary mt-16" type="submit">Send request</button></form></div></section>
