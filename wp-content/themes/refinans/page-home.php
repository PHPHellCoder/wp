<?php
/*
Template Name: Главная
*/
get_header();
?>

<main class="page__wrapper">
    <div class="main-container">
        <div class="main-container__container _container">
            <div class="main-container__left-menu">
                <div class="main-container__name">
                    <img src="<?= get_template_directory_uri(); ?>/assets/img/naeme.svg" alt>
                    <span>Константинопольский
			Константин Викторович</span>
                </div>
                <div class="main-container__list">
                    <a href="index.html" class="_active">Главная</a>
                    <a href="zaiavki.html">Мои заявки</a>
                    <a href="credits.html">Мои кредиты</a>
                    <a href="my-data.html">Мои данные</a>
                    <a href="analiz-ki.html">Мой анализ КИ</a>
                    <a href="setings.html">Настройки</a>
                    <a href="help.html">Помощь</a>
                    <a href="#" class="_exit">Выход</a>
                </div>
            </div>
            <div class="main-container__content">
                <div class="home__page">
                    <div class="home__content">
                        <h1 class="home__title _title"><?= esc_html(get_field('hero_title')); ?></h1>
                        <div class="home__subtitle"><?= wpautop(get_field('hero_subtitle')); ?></div>
                        <div class="home__img home__img_1"><img src="<?= get_template_directory_uri(); ?>/assets/img/home2.png" alt></div>
                        <?php
                        $list = explode("\n", wp_kses_post(get_field('hero_advantages')));
                        ?>
                        <ul class="home__list">
                            <?php foreach ($list as $item): ?>
                                <?php if (trim($item)): ?>
                                    <li><?= $item ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="home__img home__img_2"><img src="<?= get_template_directory_uri(); ?>/assets/img/home2.png" alt></div>
                </div>
                <?php
                $partners = new WP_Query([
                    'post_type' => 'partners',
                    'posts_per_page' => -1,
                    'orderby' => 'menu_order',
                    'order' => 'ASC'
                ]);
                ?>
                <?php if ($partners->have_posts()): ?>
                <div class="partners">
                    <h2 class="partners__title _title">Наши партнеры</h2>
                    <div class="partners__block">
                        <?php while ($partners->have_posts()): $partners->the_post(); ?>
                            <div class="partners__item">
                                <?php if (has_post_thumbnail()): ?>
                                    <?php the_post_thumbnail('full'); ?>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
                <div class="fast">
                    <h2 class="fast__title _title">Быстрый и удобный способ оформить кредит</h2>
                    <div class="fast__subtitle">Оформите заявку в несколько кликов в нашем личном кабинете и
                        получите решение уже в течение 5 минут!</div>
                    <div class="fast__block">
                        <div class="fast__item _two">
                            <div class="fast__content">
                                <h3 class="fast__head">Кредит под залог недвижимости</h3>
                                <a href="z-nedvijimosti.html" class="fast__btn">Оформить</a>
                            </div>
                            <div class="fast__img"><img src="<?= get_template_directory_uri(); ?>/assets/img/f2.png" alt><img src="<?= get_template_directory_uri(); ?>/assets/img/f2.png" alt></div>
                        </div>
                        <div class="fast__item _one">
                            <div class="fast__content">
                                <h3 class="fast__head">Потребительский кредит</h3>
                                <a href="z-potrebitel.html" class="fast__btn">Оформить</a>
                            </div>
                            <div class="fast__img"><img src="<?= get_template_directory_uri(); ?>/assets/img/f1.png" alt><img src="<?= get_template_directory_uri(); ?>/assets/img/f1p.png" alt></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
