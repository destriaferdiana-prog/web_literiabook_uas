<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (! empty($errors) && is_array($errors)): ?>
    <div class="alert-error">
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>