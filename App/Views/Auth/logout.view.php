<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5">
            Boli ste odhlásený. <br>
            Môžete sa znova <a href="<?= App\Configuration::LOGIN_URL ?>">prihlásiť</a> alebo sa vrátiť
            <a href="<?= $link->url("home.index") ?>">na úvodnú stránku</a>.
        </div>
    </div>
</div>
