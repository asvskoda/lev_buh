<?php
use frontend\modules\main\forms\ContactForm;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var ContactForm $model */
?>

<div class='modal fade consulting-modal' id='myModal' tabindex='-1' role='dialog' aria-labelledby='myModalLabel'
     aria-hidden='true'>
    <div class='modal-dialog' role='document'>
        <div class='modal-content'>
            <div class='consulting-modal__header'>
                <button type='button' class='consulting-modal__close close-modal' data-dismiss='modal'
                        aria-label='<?= Html::encode(Yii::t('app', 'Закрити')) ?>'>&times;</button>
                <div class='consulting-modal__title' id='myModalLabel'>
                    <?= Yii::t('app', 'Запис на консультацію') ?>
                </div>
                <div class='consulting-modal__subtitle'>
                    <?= Yii::t('app', "Залиште контакти, і ми зв'яжемося з вами найближчим часом") ?>
                </div>
            </div>
            <div class='modal-body consulting-modal__body'>
                <?php $form = ActiveForm::begin(['id' => 'contact-form', 'action' => ['create-consulting'], 'options' => []]); ?>
                <?= $form->field($model, 'name')->textInput([
                    'autofocus' => true,
                    'autocomplete' => 'name',
                    'placeholder' => Yii::t('app', 'Як до вас звертатися'),
                ]) ?>
                <?= $form->field($model, 'phone')->textInput([
                    'type' => 'tel',
                    'autocomplete' => 'tel',
                    'placeholder' => '+38 (0__) ___-__-__',
                ]) ?>
                <?= $form->field($model, 'email')->textInput([
                    'type' => 'email',
                    'autocomplete' => 'email',
                    'placeholder' => 'name@example.com',
                ]) ?>
                <?= $form->field($model, 'question')->textarea([
                    'rows' => 3,
                    'placeholder' => Yii::t('app', 'Наприклад: потрібен супровід ФОП 3 групи'),
                ]) ?>
                <?= $this->render('@frontend/modules/main/views/_consulting_antispam', ['model' => $model]) ?>
                <div class="form-group consulting-submit-button">
                    <?= Html::submitButton(Yii::t('app', 'Надіслати'),
                        ['class' => 'btn consulting-modal__submit', 'name' => 'contact-button']) ?>
                </div>
                <?php ActiveForm::end(); ?>
                <div class='consulting-modal__phone'>
                    <?= Yii::t('app', 'Або телефонуйте') ?>:
                    <a href='tel:+380986073304'>+38 (098) 607-33-04</a>
                </div>
            </div>
        </div>
    </div>
</div>
