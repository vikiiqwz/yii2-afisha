<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/360_F_844003351_mblUyU3xuN6p0u8vDHukGfwnkDvsBgfP" class="d-block w-100" alt="...">
        </div>
        <?php foreach ($afisha as $item):?>
        <div class="carousel-item">
            <img src="img/<?= $item->image ?>" class="d-block w-100" alt="...">
        </div>
        <?php endforeach;?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
