<?php

function num_format($number)
{
    return number_format((float)str_replace(',', '.', $number), 2, ',', ' ');
}

function getData($id, $gid)
{
    $url = "https://docs.google.com/spreadsheets/d/$id/export?format=csv&gid=$gid";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0");

    $csv = curl_exec($ch);
    curl_close($ch);

    $csv = explode("\r\n", $csv);
    $array = array_map('str_getcsv', $csv);

    return $array;
}

function getSettings()
{
    $data = getData('1tSPDYr3yaYnV6YiAaYXpkgAgXrhP4svJp6ewmDKmLhc', '37091156');

    $settings = [];
    foreach ($data as $index => $row) {
        if ($index === 0) {
            continue; // Пропускаем заголовок
        }

        $key = $row[1];
        $value = $row[2];

        $settings[$key] = $value;
    }

    return $settings;
}

$settings = getSettings();
$exchangeRates = getData('1tSPDYr3yaYnV6YiAaYXpkgAgXrhP4svJp6ewmDKmLhc', '0');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" type="image/svg+xml" href="vite.svg" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet" />
    <title>Kurs 365</title>
    <link rel="stylesheet" href="assets/index-CSXh3mS0.css">
    <?php
    $snippets = getData('1tSPDYr3yaYnV6YiAaYXpkgAgXrhP4svJp6ewmDKmLhc', '1073872237');

    foreach ($snippets as $index => $row) {
        if ($index === 0) {
            continue; // Пропускаем заголовок
        }
        echo $row[1];
    }
    ?>
</head>

<body>

    <div class="container-all">
        <div class="window-overlay"></div>
        <header class="header">
            <div class="header__container _flex-btwn">
                <a href="#" class="logo"><img src="img/logo.png" alt="" class="" /></a>
                <menu class="menu-desk _flex-x _desk-f">
                    <div class="menu-elem _flex-x">
                        <img src="img/icons/Local.svg" alt="" class="icon" />
                        <span class="txt"><?php echo $settings['address']; ?></span>
                    </div>
                    <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings['phone_1']); ?>" class="menu-elem _flex-x">
                        <img src="img/icons/Phone.svg" alt="" class="icon" />
                        <span class="txt"><?php echo $settings['phone_1']; ?></span>
                    </a>
                    <a href="<?php echo $settings['telegram']; ?>" class="menu-elem _flex-x">
                        <img src="img/icons/telegram.svg" alt="" class="icon" />
                    </a>
                </menu>
                <menu class="menu-mob2 _flex-x _mob-f">
                    <div class="col flex-col">
                        <div class="menu-elem _flex-x">
                            <span class="txt"><?php echo $settings['address']; ?></span>
                        </div>
                        <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings['phone_1']); ?>" class="menu-elem _flex-x">
                            <span class="txt"><?php echo $settings['phone_1']; ?></span>
                        </a>
                    </div>
                    <a href="<?php echo $settings['telegram']; ?>" class="menu-elem _flex-x">
                        <img src="img/icons/telegram.svg" alt="" class="icon" />
                    </a>
                </menu>
                <!-- <div class="menu-toggle _mob mob-menu-start"></div>
                <div class="_mob mob-menu-start">
                    <img src="img/icons/menu.svg" alt="" />
                    <img src="img/icons/close.svg" alt="" style="display: none" />
                </div> -->
            </div>
        </header>
        <div class="mobile-menu _flex-col" style="display: none;">
            <menu class="menu-mob _flex-col">
                <div class="menu-elem _flex-x">
                    <img src="img/icons/Local.svg" alt="" class="icon" />
                    <span class="txt">пр. Дмитра Яворницького, 200, Дніпро</span>
                </div>
                <a href="#" class="menu-elem _flex-x">
                    <img src="img/icons/Phone.svg" alt="" class="icon" />
                    <span class="txt">+38 068 518 9500</span>
                </a>
                <a href="#" class="menu-elem _flex-x">
                    <img src="img/icons/telegram.svg" alt="" class="icon" />
                </a>
            </menu>
        </div>
        <!--  style="display: none;"-->
        <main>
            <!-- <div class="header-space"></div> -->

            <section class="banner pt60 pb60">
                <div class="banner__container">
                    <div class="banner-wrap _flex-x">

                        <div class="col-txt">
                            <div class="col main _flex-col">
                                <h1 class="_white">KURS/365<br><span>ОБМІН ВАЛЮТ</span></h1>
                                <h3>Найкращий курс. працюємо щодня</h3>
                            </div>
                        </div>
                        <div class="col-tab">
                            <div class="table-wrap">
                                <div class="table-head _flex-btwn">
                                    <h4>Актуальний курс</h4>
                                    <div class="info">
                                        <p>від 1000 У.О</p>
                                        <p>на: 27.11.2025, 13:26</p>
                                    </div>
                                </div>
                                <table class="currensy-table">
                                    <?php

                                    foreach ($exchangeRates as $index => $row) {
                                        if ($index === 0) {
                                            // Header row
                                            echo "<tr>";
                                            foreach ($row as $cell) {
                                                echo "<th>" . htmlspecialchars($cell) . "</th>";
                                            }
                                            echo "</tr>";
                                            continue;
                                        }

                                        echo "<tr>";
                                        foreach ($row as $cell) {
                                            echo "<td>" . htmlspecialchars($cell) . "</td>";
                                        }
                                        echo "</tr>";
                                    }

                                    ?>
                                </table>
                            </div>
                            <a href="<?php echo $settings['telegram']; ?>" class="bttn">Створити заявку</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="offer pt60 pb60">
                <div class="offer__container">
                    <div class="offer-wrap _flex-col-cntr">
                        <h2>ЗАФІКСУЙ ВИГІДНИЙ КУРС<br> ПРОСТО ЗАРАЗ</h2>
                        <a href="<?php echo $settings['telegram']; ?>" class="bttn">Спеціальна пропозиція на синій долар — всього <?php echo num_format($settings['special_offer_blue_dollar']); ?></a>
                        <p>ОНОВЛЮЄМО ДАНІ В РЕАЛЬНОМУ ЧАСІ - ПЕРЕХОДЬ У НАШ TELEGRAM<br> ТА ОТРИМУЙ ДОСТУП ДО НАЙКРАЩИХ КУРСІВ
                            ПЕРШИМ</p>
                    </div>
                </div>
            </section>

            <section class="onmap ">
                <div class="onmap__container pt60 pb60">
                    <h2 class="_h1 _d-blue">МИ НА МАПІ</h2>
                </div>
                <div class="onmap-wrap">
                    <?php echo $settings['map']; ?>
                </div>
            </section>

            <section class="advantages pt60 pb60">
                <div class="advantages__container">
                    <h2>ЧОМУ МИ</h2>
                    <div class="advantages-wrap _flex-btwn">

                        <div class="advantages-card _flex-col-cntr">
                            <div class="icon-wrap _flex-cntr">
                                <img src="img/icons/time.png" alt="" class="icon" />
                            </div>
                            <span class="title">ЩОДНЯ, БЕЗ ПЕРЕРВ ТА ВИХІДНИХ</span>
                        </div>

                        <div class="advantages-card _flex-col-cntr">
                            <div class="icon-wrap _flex-cntr">
                                <span class="icon-txt">60 <span class="sm">хвилин</span></span>
                            </div>
                            <span class="title">ФІКСУЄМО КУРС НА 60 ХВИЛИН</span>
                        </div>

                        <div class="advantages-card _flex-col-cntr">
                            <div class="icon-wrap _flex-cntr">
                                <img src="img/icons/evro.png" alt="" class="icon" />

                            </div>
                            <span class="title">ПРИЙМАЄМО БУДЬ-ЯКІ КУПЮРИ ТА ПЕРЕВІРЯЄМО ЇХ</span>
                        </div>

                        <div class="advantages-card _flex-col-cntr">
                            <div class="icon-wrap _flex-cntr">
                                <span class="icon-txt-2">SWIFT<br>INVOICE</span>
                            </div>
                            <span class="title">SWIFT/INVOICE З МІНІМАЛЬНОЮ КОМІСІЄЮ</span>
                        </div>

                        <div class="advantages-card _flex-col-cntr">
                            <div class="icon-wrap _flex-cntr">
                                <img src="img/icons/loc.png" alt="" class="icon" />
                            </div>
                            <span class="title">ПОРУЧ ВОКЗАЛ І Є ПАРКУВАННЯ</span>
                        </div>

                    </div>
                    <div class="txt-wrap">
                        Обмінювати валюту у Kurs365 ще ніколи не було так зручно та надійно. У нас ви отримуєте вигідні умови та окремі привілеї для постійних клієнтів. Забронюйте потрібний курс і суму онлайн, а потім заберіть готівку у будь-якому нашому пункті в той час, коли вам зручно. Швидко, безпечно та без зайвих клопотів.
                    </div>
                </div>
            </section>

        </main>

        <footer class="footer">
            <div class="footer__container">
                <div class="footer-wrap _flex-col-cntr">
                    <a href="#" class="logo"><img src="img/logo.png" alt="" class="" /></a>
                    <div class="foot-elem location _flex-x">
                        <img src="img/icons/Local.svg" alt="" class="icon" />
                        <span class="txt"><?php echo $settings['address']; ?></span>
                    </div>
                    <div class="foot-elem phones-menu _flex-cntr">
                        <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings['phone_1']); ?>" class="txt"><?php echo $settings['phone_1']; ?></a>
                        <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings['phone_2']); ?>" class="txt"><?php echo $settings['phone_2']; ?></a>
                        <a href="tel:+<?php echo preg_replace('/\D+/', '', $settings['phone_3']); ?>" class="txt"><?php echo $settings['phone_3']; ?></a>
                    </div>
                    <a href="<?php echo $settings['telegram']; ?>" class="foot-elem _flex-x">
                        <img src="img/icons/telegram.svg" alt="" class="icon" />
                    </a>
                    <span class="copyright-txt">© 2025 Kurs365. Усі права захищені</span>
                </div>
            </div>
        </footer>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="assets/index-BE0aAkGp.js"></script>

</body>

</html>