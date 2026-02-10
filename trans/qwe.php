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

<table>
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

<h2>Настройки</h2>
<table>
    <thead>
        <tr>
            <th>Ключ</th>
            <th>Значение</th>
        </tr>
    </thead>
    <?php

    foreach ($settings as $key => $value) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($key) . "</td>";
        echo "<td>" . htmlspecialchars($value) . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>Пример использования настроек</h2>

<code lang="php">
    echo $settings['address'];
</code>
<br>
<?php
echo $settings['address'];
?>

<br>
<?php
echo 'Спеціальна пропозиція на синій долар: ' . num_format($settings['special_offer_blue_dollar']);
?>

<h2>Сниппеты в head</h2>
<?php
$snippets = getData('1tSPDYr3yaYnV6YiAaYXpkgAgXrhP4svJp6ewmDKmLhc', '1073872237');

foreach ($snippets as $index => $row) {
    if ($index === 0) {
        continue; // Пропускаем заголовок
    }

    $name = $row[0];
    $code = $row[1];

    echo "<h3>" . htmlspecialchars($name) . "</h3>";
    // для вывода как html нужно убрать htmlspecialchars
    echo "<pre><code>" . htmlspecialchars($code) . "</code></pre>";
}
?>