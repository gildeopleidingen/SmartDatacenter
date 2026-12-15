<article class="sensor-card sensor-card--door" style="border-color: <?= htmlspecialchars($borderColor, ENT_QUOTES, 'UTF-8') ?>" data-door-card data-device-id="<?= htmlspecialchars((string) $card->device_id, ENT_QUOTES, 'UTF-8') ?>" data-door-state="<?= htmlspecialchars((string) $doorState, ENT_QUOTES, 'UTF-8') ?>">
    <h2 class="sensor-card__title"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="sensor-card__body">
        <div class="sensor-card__icon sensor-card__icon--large"><?= $iconHtml ?></div>
        <ul class="sensor-card__values">
            <?php foreach ($card as $key => $value): if (!in_array($key, $visibleFields, true)) continue;
                $displayValue = $key === 'DOOR_OPEN_STATUS' ? $definer->door_state_label($value) : (string) $value;
                ?>
                <li class="sensor-card__item">
                    <span class="sensor-card__label"><?= htmlspecialchars($definer->getLabels($key), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php if ($key === 'LAST_DOOR_OPEN_DURATION'): ?>
                        <span class="sensor-card__value sensor-card__value--door" data-door-open-timer><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?> s</span>
                    <?php else: ?>
                        <span class="sensor-card__value sensor-card__value--door" <?= $key === 'DOOR_OPEN_STATUS' ? 'data-door-state-val' : '' ?>><?= htmlspecialchars($displayValue, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</article>
