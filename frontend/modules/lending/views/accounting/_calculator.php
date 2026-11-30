<!-- ─────────────── 6. CALCULATOR ─────────────── -->
<section class="calc-section" id="calculator">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">🧮 Калькулятор вартості</span>
            <h2>Дізнайтеся орієнтовну вартість за 30 секунд</h2>
            <p>Дайте відповіді на 5 коротких питань — і побачите рекомендований пакет із ціною. Точну вартість назвемо на безкоштовній консультації.</p>
        </div>

        <div class="calc-wrap reveal">
            <div class="calc-form">
                <div class="calc-q">
                    <h3><span class="calc-num">1</span> Тип бізнесу</h3>
                    <div class="calc-options calc-options-2">
                        <label class="calc-opt"><input type="radio" name="business" value="fop" checked><span>ФОП</span></label>
                        <label class="calc-opt"><input type="radio" name="business" value="too"><span>ТОВ</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">2</span> Система оподаткування</h3>
                    <div class="calc-options calc-options-2">
                        <label class="calc-opt"><input type="radio" name="tax" value="single" checked><span>Єдиний податок</span></label>
                        <label class="calc-opt"><input type="radio" name="tax" value="vat"><span>Загальна / з ПДВ</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">3</span> Кількість операцій на місяць</h3>
                    <div class="calc-options calc-options-3">
                        <label class="calc-opt"><input type="radio" name="ops" value="10" checked><span>до 10</span></label>
                        <label class="calc-opt"><input type="radio" name="ops" value="30"><span>до 30</span></label>
                        <label class="calc-opt"><input type="radio" name="ops" value="more"><span>більше 30</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">4</span> Кількість співробітників</h3>
                    <div class="calc-options calc-options-4">
                        <label class="calc-opt"><input type="radio" name="emp" value="0" checked><span>немає</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="2"><span>1-2</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="5"><span>3-5</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="10"><span>6+</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">5</span> Додатково <small>(опціонально)</small></h3>
                    <div class="calc-options calc-checks">
                        <label class="calc-opt calc-check"><input type="checkbox" name="hr"><span>Кадровий облік</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="prro"><span>Підключення ПРРО</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="military"><span>Військовий облік</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="land"><span>Податок на землю</span></label>
                    </div>
                </div>
            </div>

            <aside class="calc-result" aria-live="polite">
                <span class="calc-result-badge">Рекомендовано вам</span>
                <h3 id="calcPackageName">Пакет Мінімальний</h3>
                <p class="calc-result-desc" id="calcPackageDesc">Для невеликого ФОП на старті</p>

                <div class="calc-price">
                    <span id="calcPrice">5 000</span><span class="calc-price-unit">грн</span>
                </div>
                <div class="calc-price-from">на місяць, від</div>

                <ul class="calc-includes" id="calcIncludes">
                    <li>Ведення обліку до 10 операцій/міс</li>
                    <li>Усі звіти у податкову</li>
                    <li>Кадровий облік до 2 співробітників</li>
                    <li>Консультації в робочий час</li>
                </ul>

                <button type="button" class="btn btn-primary" id="calcCta">Отримати точний розрахунок</button>
                <p class="calc-note">* Орієнтовна ціна. Точну вартість назвемо після безкоштовної консультації.</p>
            </aside>
        </div>
    </div>
</section>
