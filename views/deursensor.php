<div class="flex min-w-0 flex-col items-center justify-center rounded-xl border-2 overflow-hidden p-5 h-full" style="border-color: <?= htmlspecialchars($borderColor, ENT_QUOTES, 'UTF-8') ?>" data-door-card data-device-id="<?= htmlspecialchars((string) $card->device_id, ENT_QUOTES, 'UTF-8') ?>" data-door-state="<?= htmlspecialchars((string) $doorState, ENT_QUOTES, 'UTF-8') ?>">
    <p class="mb-3 text-lg font-semibold text-center"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="flex min-w-0 w-full flex-1 items-center justify-center gap-5">
        <div class="w-32 shrink-0"><?= $iconHtml ?></div>
        <ul class="flex min-w-0 flex-col gap-2">
            <?php foreach ($card as $key => $value): if (!in_array($key, $visibleFields, true)) continue;
                $displayValue = $key === 'DOOR_OPEN_STATUS' ? $definer->door_state_label($value) : (string) $value;
                ?>
                <li>
                    <span class="block text-gray-300 text-xs break-words"><?= htmlspecialchars($definer->getLabels($key), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block text-lg font-bold leading-tight [overflow-wrap:anywhere]" <?= $key === 'DOOR_OPEN_STATUS' ? 'data-door-state-val' : '' ?>>= <?= htmlspecialchars($displayValue, ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
