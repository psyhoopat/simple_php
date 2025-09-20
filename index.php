<!-- DOCTYPE - сообщаем что используем html5 -->
<!DOCTYPE html>
<!-- тег <html> обязательный -->
<html lang="ru">
    <head>
        <title>Заголовок сайта</title>
        <!-- link ссылается на файл со стилями, так делать правильно -->
        <link rel="stylesheet" href="static/styles.css"/>
        <!-- мета тег сообщает в какой кодировке будет работать страница html -->
        <meta charset="UTF-8"/>
        <!-- второй способ работы со стилями css, но это нужно избегать -->
        <style>
            .block {
                border: 1px solid black;
            }

            #id_text {
                border: 1px solid orange;
            }
        </style>
    </head>
    <body>
        <a href="/simple_php/basic.php">Перейти в basic.php</a><br/><br/><br/>
    <!--
        Основы html

        Вот что называют тегом = <тег атрибут="">содержимое</тег>

        Теги бывают само закрывающие, например
    -->
        <img alt="" src="" />
        <input type="text" placeholder="само закрывающий тег"/>
    <!--
        не самозаакрывающийся тег
    -->
        <p>Не самозаакрывающийся тег</p>
    <!--
        Теги бывают блочными, например
    -->
        <div class="block">блочный тег со стилями</div>

    <!--
        Теги бывают строчными, например p - это абзац
    -->
        <p id="id_text">абзац</p>
    <!--
        Теги которые форматируют текст: strong, sub, b,
    -->
    <p>
        <b>Bbb</b>
        <strong>Форматирующий текст</strong>
        H<sub>2</sub>0
    </p>

    <!--
        Важно: существует правильная и неправильная вложенность тегов

        правильная: блок -> еще блок -> строчный тег (абзац) -> элементы
    -->
    <div>
        <div>
            <p><strong>STRONG </strong></p>
        </div>
    </div>
    <!--
        неправильная: когда пытаешься блок поместить в строчный или элементы
    -->
    <p>
        <div><strong>STRONG неправильная вложенность</strong></div>
    </p>

    <p>Коробочки</p>
    <!-- в основном не использовать атрибут style, все стили писать .css файл -->
    <div style="display: flex; gap: 5px;">
        <div class="box"></div>
        <div class="box"></div>
        <div class="box"></div>
        <div class="box"></div>
        <div class="box"></div>
    </div>

    <?php
        $str = 'код можно писать вот так';
        echo $str;
    ?>

    <p><?= $str ?></p>

    <?php echo '<p>Text</p>' ?>
    </body>
</html>
