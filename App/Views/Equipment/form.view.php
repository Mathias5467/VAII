<?php
/** @var \App\Models\Equipment|null $equipment */
/** @var array $values */
/** @var array $errors */
/** @var \App\Models\Category[] $categories */
/** @var \App\Models\Box[] $boxes */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\EquipmentPhoto[] $photos */

$equipment = $equipment ?? null;
$readonly = $user->hasRole('admin') ? '' : 'disabled';
$statuses = \App\Models\Equipment::STATUSES;
$error = fn (string $field): string => isset($errors[$field])
    ? '<p class="field-error">' . htmlspecialchars($errors[$field]) . '</p>'
    : '';
?>

<div class="page-head">
    <h1 class="page-title"><?= $equipment ? 'Upraviť zariadenie' : 'Nové zariadenie' ?></h1>
</div>

<div class="card max-w-xl">
    <form action="?c=equipment&a=store" method="post">
        <?php if ($equipment) : ?>
            <input type="hidden" name="id" value="<?= $equipment->getId() ?>">
        <?php endif; ?>

        <div class="field">
            <label for="serial_number">Sériové číslo</label>
            <input id="serial_number" type="text" name="serial_number" required maxlength="50" <?= $readonly ?>
                   value="<?= htmlspecialchars($values['serial_number']) ?>">
            <?= $error('serial_number') ?>
        </div>

        <div class="field">
            <label for="name">Názov zariadenia</label>
            <input id="name" type="text" name="name" required maxlength="100" <?= $readonly ?>
                   value="<?= htmlspecialchars($values['name']) ?>">
            <?= $error('name') ?>
        </div>

        <div class="field">
            <label for="category_id">Kategória</label>
            <select id="category_id" name="category_id" required <?= $readonly ?>>
                <option value="">Vyberte kategóriu</option>
                <?php foreach ($categories as $category) : ?>
                    <option value="<?= $category->getId() ?>" <?= $values['category_id'] === (string)$category->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('category_id') ?>
        </div>

        <div class="field">
            <label for="box_id">Umiestnenie</label>
            <select id="box_id" name="box_id" <?= $readonly ?>>
                <option value="">Sklad (bez boxu)</option>
                <?php foreach ($boxes as $box) : ?>
                    <option value="<?= $box->getId() ?>" <?= $values['box_id'] === (string)$box->getId() ? 'selected' : '' ?>>
                        <?= htmlspecialchars($box->getCode() . ' - ' . $box->getDescription()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('box_id') ?>
        </div>

        <div class="field">
            <label for="status">Stav</label>
            <select id="status" name="status" required>
                <?php foreach ($statuses as $status) : ?>
                    <option value="<?= $status ?>" <?= $values['status'] === $status ? 'selected' : '' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $error('status') ?>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Uložiť zariadenie</button>
            <a href="?c=equipment" class="btn">Zrušiť</a>
        </div>
    </form>
</div>


<?php if ($equipment) : ?>
    <div class="card mt-6 max-w-3xl">
        <h2 class="mb-4 text-lg font-bold">Fotografie</h2>

        <?php if (empty($photos)) : ?>
            <p class="mb-4 text-muted">Zatiaľ žiadne fotografie.</p>
        <?php else : ?>
            <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                <?php foreach ($photos as $photo) : ?>
                    <figure>
                        <a href="?c=equipment&a=photo&id=<?= $photo->getId() ?>" target="_blank" rel="noopener">
                            <img src="?c=equipment&a=photo&id=<?= $photo->getId() ?>" loading="lazy"
                                 alt="<?= htmlspecialchars($photo->getCaption() ?? 'Fotografia zariadenia') ?>"
                                 class="h-32 w-full rounded-md border border-line object-cover">
                        </a>
                        <figcaption class="mt-1 flex items-center justify-between gap-2 text-xs text-muted">
                            <span><?= htmlspecialchars($photo->getCaption() ?? '') ?></span>
                            <?php if ($user->hasRole('admin')) : ?>
                                <form action="?c=equipment&a=deletePhoto" method="post"
                                      onsubmit="return confirm('Naozaj chcete zmazať túto fotografiu?')">
                                    <input type="hidden" name="id" value="<?= $photo->getId() ?>">
                                    <button type="submit" class="link-danger cursor-pointer">Zmazať</button>
                                </form>
                            <?php endif; ?>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="?c=equipment&a=uploadPhoto&id=<?= $equipment->getId() ?>" method="post" enctype="multipart/form-data">
            <div class="field">
                <label for="photo">Nahrať fotografiu (JPG, PNG alebo WEBP, najviac 2 MB)</label>
                <input id="photo" type="file" name="photo" required accept="image/jpeg,image/png,image/webp">
                <?= $error('photo') ?>
            </div>

            <div class="field">
                <label for="caption">Popis (nepovinný)</label>
                <input id="caption" type="text" name="caption" maxlength="255">
            </div>

            <button type="submit" class="btn btn-primary">Nahrať fotografiu</button>
        </form>
    </div>
<?php endif; ?>