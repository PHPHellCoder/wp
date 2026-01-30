<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <title>Главная</title>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div class="wrapper">
    <header class="header">
        <div class="header__container _container">
            <div class="header__logo"><img src="<?= get_template_directory_uri(); ?>/assets/img/logo.svg" alt></div>
            <div class="header__right">
                <div class="header__munu">
                    <a href="#" class="_active">О нас</a>
                    <a href="#">Кредиты</a>
                    <a href="#">Инвестиции</a>
                    <a href="#">Вопросы экспертам</a>
                    <a href="#">Банки</a>
                    <a href="#">Контакты</a>

                </div>
                <a href="tel:" class="header__phone"><img src="<?= get_template_directory_uri(); ?>/assets/img/phone.svg" alt> <span>+7 999
					999-99-99</span></a>
                <a href="#" class="header__help">Помощь с подбором кредита</a>
                <div class="header__burger icon-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </header>