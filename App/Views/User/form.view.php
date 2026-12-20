<?php
/** @var \App\Models\User|null $account */
/** @var array $values */
/** @var array $errors */
/** @var bool $isSelf */

$account = $account ?? null;
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $account ? 'Upraviť konto' : 'Nové konto' ?></h1>
</div>

<div class="card max-w-xl">
    <form action="?c=user&a=store" method="post" autocomplete="off">
        <?php if ($account) : ?>
            <input type="hidden" name="id" value="<?= $account->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="username">Prihlasovacie meno</label>
            <input id="username" type="text" name="username" required maxlength="50" pattern="[A-Za-z0-9._\-]+"
                   title="Písmená bez diakritiky, čísla a znaky . _ -" <?= $account ? 'disabled' : '' ?>
                   value="<?= htmlspecialchars($values['username']) ?>">
            <?= $error('username') ?>
        </div>

        <div class="field">
            <label for="name">Meno a priezvisko</label>
            <input id="name" type="text" name="name" required maxlength="100"
                   value="<?= htmlspecialchars($values['name']) ?>">
            <?= $error('name') ?>
        </div>

        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" type="email" name="email" required maxlength="100"
                   value="<?= htmlspecialchars($values['email']) ?>">
            <?= $error('email') ?>
        </div>

        <div class="field">
            <label for="role">Rola</label>
            <select id="role" name="role" required <?= $isSelf ? 'disabled' : '' ?>>
                <?php foreach (\App\Models\User::ROLES as $role => $label) : ?>
                    <option value="<?= $role ?>" <?= $values['role'] === $role ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($isSelf) : ?>
                <p class="text-xs text-muted">Vlastnú rolu nemožno zmeniť.</p>
            <?php endif; ?>
            <?= $error('role') ?>
        </div>

        <div class="field">
            <label for="password"><?= $account ? 'Nové heslo (nechajte prázdne, ak sa nemení)' : 'Heslo' ?></label>
            <input id="password" type="password" name="password" autocomplete="new-password"
                   minlength="8" maxlength="72" <?= $account ? '' : 'required' ?>>
            <?= $error('password') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť konto</button>
            <a href="?c=user" class="btn">Zrušiť</a>
        </div>
    </form>
</div>