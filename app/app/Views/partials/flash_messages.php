<?php $session = session(); ?>
<?php if ($session->getFlashdata('success')): ?>
    <div class="alert success">
        <?= esc($session->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if ($session->getFlashdata('error')): ?>
    <div class="alert error">
        <?= esc($session->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php if ($session->getFlashdata('errors') && is_array($session->getFlashdata('errors'))): ?>
    <div class="alert error">
        <ul style="margin: 0; padding-left: 18px;">
            <?php foreach ($session->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
