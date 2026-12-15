<?php
$cardIconWidthClass = $cardIconWidthClass ?? 'sensor-card__icon--small';
$cardMinHeightClass = $cardMinHeightClass ?? '';
?>
<article class="sensor-card <?= htmlspecialchars($cardMinHeightClass, ENT_QUOTES, 'UTF-8') ?>" style="border-color: <?= htmlspecialchars($borderColor, ENT_QUOTES, 'UTF-8') ?>">
    <h2 class="sensor-card__title"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="sensor-card__body">
        <div class="sensor-card__icon <?= htmlspecialchars($cardIconWidthClass, ENT_QUOTES, 'UTF-8') ?>"><?= $iconHtml ?></div>
        <ul class="sensor-card__values">
            <?php foreach ($card as $key => $value): if (!in_array($key, $visibleFields, true)) continue; ?>
                <li class="sensor-card__item">
                    <span class="sensor-card__label"><?= htmlspecialchars($definer->getLabels($key), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="sensor-card__value"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</article>
