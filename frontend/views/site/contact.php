<?php

declare(strict_types=1);

/** @var yii\web\View $this */

$this->title = 'Contact';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-contact d-flex align-items-center justify-content-center py-5">
    <div class="card border-0 text-center text-white p-5" style="background-color: transparent;">
        <h1 class="mb-4">📬 Contact</h1>
        <p class="lead mb-5 opacity-75">Get in touch with me</p>
        
        <div class="w-100">
            <div class="d-flex flex-column gap-4">
                <div class="p-4 rounded w-100" style="background-color: rgba(255,255,255,0.1);">
                    <h3 class="h5 mb-2">📱 Telegram</h3>
                    <a href="https://t.me/borodatych" class="text-white text-decoration-none fs-5" target="_blank">
                        @borodatych
                    </a>
                </div>
                
                <div class="p-4 rounded w-100" style="background-color: rgba(255,255,255,0.1);">
                    <h3 class="h5 mb-2">✉️ Email</h3>
                    <a href="mailto:i@borodatych" class="text-white text-decoration-none fs-5">
                        i@borodatych
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
