<?php

use yii\bootstrap5\ActiveForm;

$this->title = 'Запропонувати книгу';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="suggestion-index">
    <h1><?= $this->title ?></h1>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'suggestion-form']); ?>

            <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

            <?= $form->field($model, 'email')->input('email') ?>

            <?= $form->field($model, 'book_title')->textInput() ?>

            <?= $form->field($model, 'book_author')->textInput() ?>

            <?= $form->field($model, 'book_year')->input('number') ?>

            <div class="form-group">
                <button type="submit" class="btn btn-primary" name="suggestion-button">Відправити</button>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>