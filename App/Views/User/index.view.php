<?php
/** @var \App\Models\User[] $users */
/** @var \Framework\Auth\AppUser $user */
?>

<div class="page-head">
    <h1 class="page-title">Používatelia</h1>
    <a href="?c=user&a=create" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Nové konto
    </a>
</div>

<div class="card overflow-x-auto p-0">
    <table class="data-table">
        <thead>
            <tr>
                <th>Meno</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th>Stav</th>
                <th>Akcie</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $account) : ?>
                <?php $isSelf = $account->getId() === $user->getId(); ?>
                <tr>
                    <td data-label="Meno">
                        <span class="font-semibold"><?= htmlspecialchars($account->getName()) ?></span><br>
                        <span class="mono"><?= htmlspecialchars($account->getUsername()) ?></span>
                    </td>
                    <td data-label="E-mail"><?= htmlspecialchars($account->getEmail()) ?></td>
                    <td data-label="Rola"><?= htmlspecialchars(\App\Models\User::ROLES[$account->getRole()] ?? $account->getRole()) ?></td>
                    <td data-label="Stav">
                        <span class="badge <?= $account->isActive() ? 'badge-ok' : 'badge-danger' ?>">
                            <?= $account->isActive() ? 'Aktívny' : 'Deaktivovaný' ?>
                        </span>
                    </td>
                    <td data-label="Akcie">
                        <div class="flex gap-3">
                            <a href="?c=user&a=edit&id=<?= $account->getId() ?>" class="link-action">Upraviť</a>
                            <?php if ($isSelf) : ?>
                                <span class="text-muted">to si ty</span>
                            <?php else : ?>
                                <form action="?c=user&a=toggleActive" method="post"
                                      onsubmit="return confirm('<?= $account->isActive() ? 'Deaktivovať' : 'Aktivovať' ?> toto konto?')">
                                    <input type="hidden" name="id" value="<?= $account->getId() ?>">
                                    <button type="submit" class="<?= $account->isActive() ? 'link-danger' : 'link-action' ?> cursor-pointer">
                                        <?= $account->isActive() ? 'Deaktivovať' : 'Aktivovať' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>