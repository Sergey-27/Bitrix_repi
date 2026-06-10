<?php if (!empty($arResult['ITEMS'])): ?>
    <?php foreach ($arResult['ITEMS'] as $iblockId => $items): ?>
        <div style="border-bottom: 1px solid #e0e0e0; padding-bottom: 20px; margin-bottom: 30px; font-size: 30px">
            <h3>Новости из блока с ID: <?= $iblockId ?></h3>
            <ul>
                <?php foreach ($items as $item): ?>
                    <li>
                        <!-- Выводим название новости -->
                        <a href="<?= $item['DETAIL_PAGE_URL'] ?>">
                            <?= htmlspecialcharsbx($item['NAME']) ?>
                        </a>
                        
                        <!-- Проверяем, заполнена ли дата перед выводом -->
                        <?php if ($item['ACTIVE_FROM']): ?>
                            <br>
                            <small style="color:green; font-size: 20px;">Дата: <?= $item['ACTIVE_FROM'] ?></small>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Новостей не найдено.</p>
<?php endif; ?>