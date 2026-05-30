<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'О проекте';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-about d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 text-center text-white p-5 w-100" style="background-color: transparent; max-width: 800px;">
        <h1 class="mb-4">📚 Book Catalog</h1>
        <p class="lead mb-5 opacity-75">Тестовое задание Инфотек</p>
        
        <div class="text-start">
            <h2 class="h4 mb-3">🎯 Сущности</h2>
            <ul class="mb-4">
                <li><strong>Книга</strong> — название, год выпуска, описание, ISBN, фото</li>
                <li><strong>Авторы</strong> — ФИО (книга может иметь несколько авторов)</li>
            </ul>

            <h2 class="h4 mb-3">🔐 Права доступа</h2>
            <ul class="mb-4">
                <li><strong>Гость</strong> — просмотр каталога + подписка на новые книги автора (SMS)</li>
                <li><strong>Пользователь</strong> — просмотр, добавление, редактирование, удаление</li>
            </ul>

            <h2 class="h4 mb-3">📊 Отчёт</h2>
            <p>ТОП 10 авторов по количеству книг за год (доступен всем)</p>

            <h2 class="h4 mb-3">🛠 Технологии</h2>
            <ul class="mb-4">
                <li>PHP 8+ / Yii2 Advanced</li>
                <li>MySQL/MariaDB/PostgreSQL</li>
                <li>Миграции (без runtime и vendor)</li>
            </ul>

            <h2 class="h4 mb-3">📱 Плюсом</h2>
            <p>SMS-уведомление о поступлении книг через <a href="https://smspilot.ru/" target="_blank">smspilot.ru</a></p>
        </div>
    </div>
</div>
