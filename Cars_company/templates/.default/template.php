<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
?>





<div class="car-page-container">

   
    <form method="GET" action="" style="margin:0; background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; display:flex; gap:15px; align-items:center; flex-wrap: wrap; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        
        <input type="hidden" name="cat" value="<?=htmlspecialchars($_GET['cat'] ?? '')?>">

        <div style="flex-grow: 1; min-width: 200px;">
            <label><strong>Категория:</strong></label><br>
            <select name="cat" onchange="this.form.submit()" style="padding:6px; margin-top:5px; width: 100%;">
                <option value="">-- Выбрать --</option>
                <option value="1" <?=($arResult['SELECTED_CAT'] == 1 ? 'selected' : '');?>>1 (VIP)</option>
                <option value="2" <?=($arResult['SELECTED_CAT'] == 2 ? 'selected' : '');?>>2 (Custom)</option>
                <option value="3" <?=($arResult['SELECTED_CAT'] == 3 ? 'selected' : '');?>>3 (Econom)</option>
            </select>
        </div>

        <div style="flex-grow: 1; min-width: 220px;">
            <label><strong>Начало поездки:</strong></label><br>
            <input 
                type="datetime-local" 
                name="start" 
                value="<?=htmlspecialchars($_GET['start'] ?? '')?>" 
                style="margin-top:5px; padding:6px; width: 100%;"
                required
            >
        </div>

        <div style="flex-grow: 1; min-width: 220px;">
            <label><strong>Конец поездки:</strong></label><br>
            <input 
                type="datetime-local" 
                name="end" 
                value="<?=htmlspecialchars($_GET['end'] ?? '')?>" 
                style="margin-top:5px; padding:6px; width: 100%;"
                required
            >
        </div>

        <button type="submit" style="
            height: 37px; 
            background-color: #007cba;
            color: white;
            border: none;
            padding: 0 20px;
            border-radius: 4px;
            cursor: pointer;
            align-self: flex-end;
        ">Показать авто</button>

    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var startInput = document.querySelector('input[name="start"]');
        var endInput = document.querySelector('input[name="end"]');
        
        if (!startInput.value) {
            const now = new Date();
            now.setHours(now.getHours() + 1); 
            
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            
            const defaultTime = `${year}-${month}-${day}T${hours}:${minutes}`;
            startInput.value = defaultTime;
            
            now.setHours(now.getHours() + 2);
            const endHours = String(now.getHours()).padStart(2, '0');
            const endMinutes = String(now.getMinutes()).padStart(2, '0');
            endInput.value = `${year}-${month}-${day}T${endHours}:${endMinutes}`;
        }
    });
    </script>


    <!-- СПИСОК МАШИН -->
    <h4 style="color: #333; padding-left: 15px;">Доступные автомобили:</h4>

    <?php if (empty($arResult['CARS'])): ?>
        <p style="color: #666; font-style: italic; padding: 0 15px;">Для выбранных условий автомобилей не найдено.</p>
    <?php else: ?>
        <!-- Контейнер сетки Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; padding: 15px;">
            
            <?php foreach ($arResult['CARS'] as $car): ?>
                <!-- КАРТОЧКА ОДНОЙ МАШИНЫ -->
                <div style="
                    border: 1px solid #e0e0e0; 
                    border-radius: 12px; 
                    overflow: hidden; 
                    background: white; 
                    transition: box-shadow 0.2s, transform 0.2s;
                    display: flex;
                    flex-direction: column; 
                    text-decoration: none;
                    color: inherit;
                " onmouseover="this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'; this.style.transform='translateY(-5px)'" 
                   onmouseout="this.style.boxShadow='0 2px 6px rgba(0,0,0,0.05)'; this.style.transform='none'">

                    <!-- БЛОК С ФОТОГРАФИЕЙ -->
                    <div style="position: relative; height: 160px; background-color: #f7f9fa;">
                        <?php if ($car['PICTURE']['src']): ?>
                            <img src="<?=$car['PICTURE']['src'];?>" 
                                 alt="<?=htmlspecialcharsbx($car['NAME']);?>"
                                 style="object-fit: cover; width: 100%; height: 100%;">
                        <?php else: ?>
                            <svg style="width: 60px; height: 60px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); opacity: 0.5;" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2">
                                <polygon points="5 18 5 12 9 12"></polygon>
                                <path d="M19 6.5a7.5 7.5 0 0 1-7.5 7.5c-1.74 0-3.37-.7-4.6-1.87l-1.4 1.4A9.5 9.5 0 0 0 12.5 21a9.5 9.5 0 0 0 7.9-4.1l-1.4-1.4c1.1-1.2 1.8-2.9 1.8-4.7a7.5 7.5 0 0 1-7.5-7.5V8"></path>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <!-- ИНФОРМАЦИЯ -->
                    <div style="padding: 15px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                        
                        <!-- НАЗВАНИЕ МОДЕЛИ -->
                        <div>
                            <h5 style="margin: 0 0 8px 0; font-size: 18px; color: #2c3e50; text-align: center;">
                                <?=htmlspecialcharsbx($car['NAME']);?>
                            </h5>
                        </div>

                        <!-- ВОДИТЕЛЬ И КАТЕГОРИЯ -->
                        <div style="margin-top: 10px; text-align: center;">
                            <span style="
                                display: inline-block; 
                                background: #e6f3ff; 
                                color: #007cba; 
                                padding: 4px 10px; 
                                border-radius: 20px; 
                                font-size: 12px; 
                                font-weight: bold;
                            ">
                                Категория: <?=(int)$_GET['cat'] == 1 ? 'VIP' : ((int)$_GET['cat'] == 2 ? 'Custom' : 'Econom')?>
                            </span>
                            
                            <p style="margin: 10px 0 0 0; color: #555; font-size: 14px; min-height: 40px;">
                                <strong>Водитель:</strong> <?=$car['DRIVER'];?>
                            </p>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>