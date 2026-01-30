<footer class="footer">
    <div class="footer__container _container">
        <div class="footer__logo"><img src="<?= get_template_directory_uri(); ?>/assets/img/logo.svg" alt></div>
        <div class="footer__content">
            <div class="footer__munu">
                <a href="#" class="_active">О нас</a>
                <a href="#">Кредиты</a>
                <a href="#">Инвестиции</a>
                <a href="#">Вопросы экспертам</a>
                <a href="#">Банки</a>
                <a href="#">Контакты</a>

            </div>
            <a href="tel:" class="footer__phone"><img src="<?= get_template_directory_uri(); ?>/assets/img/phone.svg" alt> <span>+7 999
					999-99-99</span></a>
            <a href="#" class="footer__help">Помощь с подбором кредита</a>
        </div>
        <div class="footer__empty"></div>
        <div class="footer__bottom">
            <div class="footer__wp">
                <div>© 2025 ООО «Сервис Рефинанс.ру»</div>
                <a href="#">Политика конфиденциальности</a>
                <a href="#">Пользовательское соглашение</a>
            </div>
            <div class="footer__text">
                Вся представленная на сайте информация ни при каких условиях не является публичной офертой,
                определяемой положениями статьи 437(2) Гражданского кодекса РФ. «ООО Сервис Рефинанс» занимается
                консультативной деятельностью по подбору кредитных программ, не является кредитной организацией
                и самостоятельно не выдаёт кредиты.
            </div>

        </div>
    </div>
</footer>
</div>
<div class="popup popup_popup file-popup ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>
            <div class="popup__drop">
                <h2 class="popup__head _head _v2">Загрузите сканы
                    или фото документов</h2>
                <h2 class="popup__head _head _v1">Загрузите или перетащите
                    в область сканы или фото документов</h2>
                <button class="_green _btn file-popup__select">Загрузить</button>
            </div>

        </div>
    </div>
</div>

<div class="popup  ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Хотите продолжить оформление?</h2>
            <div class="popup__btns">
                <button class="_green _btn ">Вернуться к заявке</button>
                <button class="_btn  _gray">Задать вопрос менеджеру</button>
            </div>

        </div>
    </div>
</div>

<div class="popup _v2 popup_registration ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Регистрация</h2>

            <form action class="popup__form">
                <div class=" inp-wp">
                    <div class="inp-wp__name">Ваше имя</div>
                    <div class="inp-wp__block _close">
                        <input class="_name" placeholder="Имя" type="text">
                    </div>
                </div>
                <div class=" inp-wp">
                    <div class="inp-wp__name">Ваша фамилия</div>
                    <div class="inp-wp__block _close">
                        <input class="_name" placeholder="Фамилия" type="text">
                    </div>
                </div>
                <div class=" inp-wp">
                    <div class="inp-wp__name">Ваше отчество</div>
                    <div class="inp-wp__block _close">
                        <input class="_name" placeholder="Отчество" type="text">
                    </div>
                </div>
                <div class=" inp-wp">
                    <div class="inp-wp__name">Телефон</div>
                    <div class="inp-wp__block _close">
                        <input class="_phone _mask" placeholder="Телефон" type="text">
                    </div>
                </div>
                <div class=" inp-wp">
                    <div class="inp-wp__name">Придумайте пароль</div>
                    <div class="inp-wp__block _close">
                        <input class="_name" type="password" placeholder="Пароль">
                    </div>
                </div>
                <button class="_green _btn ">Зарегистрироваться</button>
            </form>

        </div>
    </div>
</div>
<div class="popup _v2 popup_vhod ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Вход</h2>

            <form action class="popup__form">

                <div class=" inp-wp">
                    <div class="inp-wp__name">Телефон</div>
                    <div class="inp-wp__block _close">
                        <input class="_phone _mask" placeholder="Телефон" type="text">
                    </div>
                </div>
                <div class=" inp-wp">
                    <div class="inp-wp__name">Пароль</div>
                    <div class="inp-wp__block _close">
                        <input class="_name" type="password" placeholder="Пароль">
                    </div>
                </div>
                <div class="popup__l-wp">
                    <div class=" inp-wp ">
                        <div class="inp-wp__block _checkbox">
                            <input type="checkbox" id="storage">
                            <label for="storage">Запомнить пароль</label>
                        </div>
                    </div>
                    <a href="#">Забыли пароль?</a>
                </div>
                <button class="_green _btn ">Войти</button>
                <a href="#" class="_under">Зарегистрироваться</a>
            </form>

        </div>
    </div>
</div>

<div class="popup _v2 popup_data-1 ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Изменение данных</h2>

            <form action class="popup__form">

                <div class=" inp-wp ">
                    <div class="inp-wp__name">Фамилия</div>
                    <div class="inp-wp__block _close">
                        <input value="Константинопольский" placeholder="Фамилия" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Имя</div>
                    <div class="inp-wp__block _close">
                        <input value="Константин " placeholder="Имя" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Отчество</div>
                    <div class="inp-wp__block _close">
                        <input value="Викторович " placeholder="Отчество" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Отчество</div>
                    <div class="inp-wp__block _close">
                        <input value="Викторович" placeholder="Отчество" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp _date">
                    <div class="inp-wp__name">Дата рождения</div>
                    <div class="inp-wp__block _date ">
                        <input value="1976-08-14" type="date">
                        <span><img src="<?= get_template_directory_uri(); ?>/assets/img/calendar.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">E-mail</div>
                    <div class="inp-wp__block _close">
                        <input value="constantinopolsky@gmail.com" placeholder="E-mail" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Телефон</div>
                    <div class="inp-wp__block _close">
                        <input value="+7 (999) 999-99-99" class="_phone" placeholder="Телефон" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Адрес регистрации</div>
                    <div class="inp-wp__block _close">
                        <textarea name id>г. Новосибирск, проспект Маршала Жукова, дом 87А, кв 134</textarea>
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Место рождения</div>
                    <div class="inp-wp__block _close">
                        <textarea name id>г. Новосибирск, проспект Маршала Жукова, дом 87А, кв 134</textarea>
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Адрес проживания</div>
                    <div class="inp-wp__block _close">
                        <textarea name id>г. Новосибирск, проспект Маршала Жукова, дом 87А, кв 134</textarea>
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div class="popup__l-wp">
                    <div class=" inp-wp ">
                        <div class="inp-wp__block _checkbox">
                            <input type="checkbox" id="sootvetstvie">
                            <label for="sootvetstvie">Соответствует регистрации</label>
                        </div>
                    </div>
                </div>
                <div>
                    <button class="_green _btn _popup-close">Сохранить</button>
                </div>

            </form>

        </div>
    </div>
</div>
<div class="popup _v2 popup_data-2 ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Изменение данных</h2>

            <form action class="popup__form">

                <div class=" inp-wp ">
                    <div class="inp-wp__name">Серия и номер паспорта</div>
                    <div class="inp-wp__block _close">
                        <input value="6666 778866" placeholder="Серия и номер паспорта" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp _date">
                    <div class="inp-wp__name">Дата выдачи</div>
                    <div class="inp-wp__block _date ">
                        <input value="1976-08-14" placeholder="Дата выдачи" type="date">
                        <span><img src="<?= get_template_directory_uri(); ?>/assets/img/calendar.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Кем выдан</div>
                    <div class="inp-wp__block _close">
                        <input value="УФМС России по Московской области " placeholder="Кем выдан" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Код подразделения</div>
                    <div class="inp-wp__block _close">
                        <input value="556-768" placeholder="Код подразделения" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">СНИЛС</div>
                    <div class="inp-wp__block _close">
                        <input value="657-678-876 87" placeholder="СНИЛС" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div class=" inp-wp ">
                    <div class="inp-wp__name">ИНН</div>
                    <div class="inp-wp__block _close">
                        <input value="c456782460863" placeholder="ИНН" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div>
                    <button class="_green _btn _popup-close">Сохранить</button>
                </div>

            </form>

        </div>
    </div>
</div>
<div class="popup _v2 popup_data-3 ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Изменение данных</h2>

            <form action class="popup__form">
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Серия и номер паспорта</div>
                    <div class="dropdown">
                        <div class="dropdown__current">Официально</div>
                        <div class="dropdown__list">
                            <div class="dropdown__item" data-value="Дате" data-selected>Официально </div>
                            <div class="dropdown__item" data-value="other">Не Официально</div>
                        </div>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Наименование организации</div>
                    <div class="inp-wp__block _close">
                        <input value="ООО “Ласточка”" placeholder="Наименование организации" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div class=" inp-wp ">
                    <div class="inp-wp__name">ИНН работодателя</div>
                    <div class="inp-wp__block _close">
                        <input value="456782460863" placeholder="ИНН работодателя" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div class=" inp-wp ">
                    <div class="inp-wp__name">Сумма дохода</div>
                    <div class="inp-wp__block _close">
                        <b class="_left">от</b> <input value=" 300 000" placeholder="Сумма дохода" type="text">
                        <span style="color: #272c34;opacity: 0.5; font-weight: 700;
">₽</span>
                    </div>
                </div>

                <div class=" inp-wp ">
                    <div class="inp-wp__name">Должность</div>
                    <div class="inp-wp__block _close">
                        <input value="Менеджер" placeholder="Должность" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Телефон</div>
                    <div class="inp-wp__block _close">
                        <input value="+7 (999) 999-99-99" class="_phone" placeholder="Телефон" type="text">
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Место рождения</div>
                    <div class="inp-wp__block _close">
						<textarea name id
                                  placeholder="Место рождения">г. Новосибирск, проспект Маршала Жукова, дом 87А, кв 134</textarea>
                        <span><img class="_close" src="<?= get_template_directory_uri(); ?>/assets/img/x.svg" alt></span>
                    </div>
                </div>

                <div>
                    <button class="_green _btn _popup-close">Сохранить</button>
                </div>

            </form>

        </div>
    </div>
</div>
<div class="popup _v2 popup_data-4 ">
    <div class="popup__content">
        <div class="popup__body">

            <div class="popup__close file-popup__close"></div>

            <h2 class="popup__head _head ">Изменение данных</h2>

            <form action class="popup__form">
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Семейное положение</div>
                    <div class="dropdown">
                        <div class="dropdown__current">В браке</div>
                        <div class="dropdown__list">
                            <div class="dropdown__item" data-value="Дате" data-selected>В браке </div>
                            <div class="dropdown__item" data-value="other">Не В браке</div>
                        </div>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Наличие иждивенцев</div>
                    <div class="dropdown">
                        <div class="dropdown__current">Да</div>
                        <div class="dropdown__list">
                            <div class="dropdown__item" data-value="Дате" data-selected>Да </div>
                            <div class="dropdown__item" data-value="other">Нет</div>
                        </div>
                    </div>
                </div>

                <div class=" inp-wp ">
                    <div class="inp-wp__name">Количество лиц на иждевении</div>
                    <div class="inp-wp__block ">
                        <input value="5" placeholder="Количество лиц на иждевении" type="text">

                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Образование</div>
                    <div class="dropdown">
                        <div class="dropdown__current">Неполное высшее</div>
                        <div class="dropdown__list">
                            <div class="dropdown__item" data-value="Дате">Высшее </div>
                            <div class="dropdown__item" data-value="other">Среднее</div>
                            <div class="dropdown__item" data-value="other">Среднее специальное</div>
                            <div class="dropdown__item" data-value="other" data-selected>Неоконченное высшее</div>
                            <div class="dropdown__item" data-value="other">Учусь</div>
                            <div class="dropdown__item" data-value="other">Отсутствует</div>
                        </div>
                    </div>
                </div>
                <div class=" inp-wp ">
                    <div class="inp-wp__name">Наличие имущества</div>
                    <div class="dropdown">
                        <div class="dropdown__current">Квартира</div>
                        <div class="dropdown__list">
                            <div class="dropdown__item" data-value="Дате" data-selected>Квартира </div>
                            <div class="dropdown__item" data-value="other">Дом</div>
                            <div class="dropdown__item" data-value="other">Автомобиль</div>
                            <div class="dropdown__item" data-value="other">Земельный участок</div>
                        </div>
                    </div>
                </div>

                <div>
                    <button class="_green _btn _popup-close">Сохранить</button>
                </div>

            </form>

        </div>
    </div>
</div>
<?php wp_footer(); ?>
</body>
</html>