<div class="flex min-w-0 flex-col items-center justify-center rounded-xl border-2 overflow-hidden p-5 h-full min-h-[300px]" style="border-color: <?= htmlspecialchars($borderColor, ENT_QUOTES, 'UTF-8') ?>">
    <p class="mb-3 text-lg font-semibold text-center"><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="flex min-w-0 w-full flex-1 items-center justify-center gap-5">
        <div class="w-32 shrink-0"><?= $iconHtml ?></div>
        <div class="min-w-0">
        <ul class="flex flex-col gap-2">
            <?php foreach ($card as $key => $value): if (!in_array($key, $visibleFields, true)) continue; ?>
                <li>
                    <span class="block text-gray-300 text-xs"><?= htmlspecialchars($definer->getLabels($key), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block text-2xl font-bold leading-tight break-all"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
    </div>
</div>
