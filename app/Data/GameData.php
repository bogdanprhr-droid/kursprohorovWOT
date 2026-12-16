<?php

namespace App\Data;

class GameData
{
    public static function stats(): array
    {
        return [
            ['value' => 600, 'suffix' => '+', 'label' => 'Машин у грі', 'note' => 'від легких танків до САУ'],
            ['value' => 40, 'suffix' => '+', 'label' => 'Бойових локацій', 'note' => 'міста, пустелі, зимові карти'],
            ['value' => 11, 'suffix' => '', 'label' => 'Націй', 'note' => 'унікальні дерева досліджень'],
            ['value' => 15, 'suffix' => 'v15', 'label' => 'Гравців у бою', 'note' => 'класичні командні зіткнення'],
        ];
    }

    public static function nations(): array
    {
        return [
            ['id' => 'ussr', 'name' => 'СРСР', 'style' => 'Броня та потужні гармати', 'highlight' => 'ІС-7, Об’єкт 277, Об’єкт 140'],
            ['id' => 'germany', 'name' => 'Німеччина', 'style' => 'Точність і пробиття', 'highlight' => 'Maus, E 100, Grille 15'],
            ['id' => 'usa', 'name' => 'США', 'style' => 'Універсальність і УГН', 'highlight' => 'T110E5, M48A5 Patton'],
            ['id' => 'france', 'name' => 'Франція', 'style' => 'Барабанні системи та мобільність', 'highlight' => 'AMX 50 B, Bat.-Châtillon 25 t'],
            ['id' => 'uk', 'name' => 'Велика Британія', 'style' => 'Відмінні УГН та СТ', 'highlight' => 'Super Conqueror, Centurion AX'],
            ['id' => 'china', 'name' => 'Китай', 'style' => 'Агресивний ближній бій', 'highlight' => 'WZ-111 5A, 121'],
            ['id' => 'japan', 'name' => 'Японія', 'style' => 'Важкі танки і точна артилерія', 'highlight' => 'Type 5 Heavy, STB-1'],
            ['id' => 'czech', 'name' => 'Чехословаччина', 'style' => 'Барабани на високих рівнях', 'highlight' => 'TVP T 50/51'],
            ['id' => 'sweden', 'name' => 'Швеція', 'style' => 'Гідропневматика та броня', 'highlight' => 'Kranvagn, Strv 103B'],
            ['id' => 'poland', 'name' => 'Польща', 'style' => 'Швидкі важкі танки', 'highlight' => '60TP Lewandowskiego'],
            ['id' => 'italy', 'name' => 'Італія', 'style' => 'Дозаряджання і темп', 'highlight' => 'Progetto M40 mod. 65'],
        ];
    }

    public static function tankClasses(): array
    {
        return [
            ['id' => 'light', 'name' => 'Легкі танки', 'role' => 'Розвідка, засвіт, мобільність', 'icon' => 'LT'],
            ['id' => 'medium', 'name' => 'Середні танки', 'role' => 'Універсальні бійці, підтримка, фланги', 'icon' => 'MT'],
            ['id' => 'heavy', 'name' => 'Важкі танки', 'role' => 'Прорив, броня, стримування напрямку', 'icon' => 'HT'],
            ['id' => 'td', 'name' => 'ПТ-САУ', 'role' => 'Засідки, контроль напрямків, високий урон', 'icon' => 'TD'],
            ['id' => 'spg', 'name' => 'САУ', 'role' => 'Артпідтримка, оглушення, тиск з дистанції', 'icon' => 'SPG'],
        ];
    }

    /**
     * Singular class label used on individual tank cards.
     */
    public static function tankClassLabel(string $id): string
    {
        return match ($id) {
            'light' => 'Легкий танк',
            'medium' => 'Середній танк',
            'heavy' => 'Важкий танк',
            'td' => 'ПТ-САУ',
            'spg' => 'САУ',
            default => $id,
        };
    }

    public static function tanks(): array
    {
        $tanks = [
            ['name' => 'IS-7', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Легендарний важкий танк з литою баштою та сильним лобом корпусу.', 'strengths' => ['Броня', 'Гармата 130 мм', 'Прорив'], 'image' => 'images/tanks/is-7.png'],
            ['name' => 'Object 277', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Швидкий важкий танк для агресивного прориву напрямку.', 'strengths' => ['Динаміка', 'Альфа-урон', 'Таран'], 'image' => 'images/tanks/object-277.png'],
            ['name' => 'T-54', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 9, 'type' => 'Техніка', 'description' => 'Еталонний середній танк: низький силует, броня та універсальність.', 'strengths' => ['Силует', 'Броня', 'Маневр'], 'image' => 'images/tanks/t-54.png'],
            ['name' => 'T-34', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 5, 'type' => 'Техніка', 'description' => 'Машина, що змінила війну: швидка, технологічна та збалансована.', 'strengths' => ['Мобільність', 'Нахил броні', 'Темп'], 'image' => 'images/tanks/t-34.png'],
            ['name' => 'KV-1', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 5, 'type' => 'Техніка', 'description' => 'Класичний важкий танк початкових рівнів із міцною баштою.', 'strengths' => ['Броня', 'Запас міцності', 'Гармата 85 мм'], 'image' => 'images/tanks/kv-1.png'],

            ['name' => 'Maus', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Найважчий танк гри, створений для блокування урону.', 'strengths' => ['Запас міцності', 'Броня', 'Тиск'], 'image' => 'images/tanks/maus.png'],
            ['name' => 'E 100', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Потужна гармата 15 cm і міцна башта для ближнього бою.', 'strengths' => ['Альфа 750', 'Башта', 'Прорив'], 'image' => 'images/tanks/e-100.png'],
            ['name' => 'Tiger II', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 8, 'type' => 'Техніка', 'description' => 'Точна гармата та кутове бронювання для гри від башти.', 'strengths' => ['Точність', 'Пробиття', 'Башта'], 'image' => 'images/tanks/tiger-ii.png'],
            ['name' => 'Grille 15', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Снайперська ПТ-САУ з найточнішою гарматою у грі.', 'strengths' => ['Точність', 'Пробиття', 'Дальність'], 'image' => 'images/tanks/grille-15.png'],
            ['name' => 'Hummel', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'САУ', 'class_id' => 'spg', 'tier' => 6, 'type' => 'Техніка', 'description' => 'Самохідна артилерія з хорошою траєкторією та шкодою по площі.', 'strengths' => ['Оглушення', 'Траєкторія', 'Мобільність'], 'image' => 'images/tanks/hummel.png'],

            ['name' => 'M48A5 Patton', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Універсальний СТ з чудовими УГН і комфортною гарматою.', 'strengths' => ['УГН', 'Огляд', 'Універсальність'], 'image' => 'images/tanks/m48a5-patton.png'],
            ['name' => 'XM551 Sheridan', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Легкий танк', 'class_id' => 'light', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Швидкий розвідник з унікальними снарядами та високим оглядом.', 'strengths' => ['Огляд', 'Маскування', 'Мобільність'], 'image' => 'images/tanks/xm551-sheridan.png'],
            ['name' => 'T92 HMC', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'САУ', 'class_id' => 'spg', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Найбільший калібр серед артилерії та потужне оглушення.', 'strengths' => ['Калібр', 'Оглушення', 'Шкода'], 'image' => 'images/tanks/t92-hmc.png'],

            ['name' => 'AMX 50 B', 'nation' => 'Франція', 'nation_id' => 'france', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Барабанний важкий танк, що карає за необережність.', 'strengths' => ['Барабан', 'Мобільність', 'Бурст'], 'image' => 'images/tanks/amx-50-b.png'],
            ['name' => 'AMX 13 105', 'nation' => 'Франція', 'nation_id' => 'france', 'class' => 'Легкий танк', 'class_id' => 'light', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Маленький і швидкий розвідник із барабаном на три снаряди.', 'strengths' => ['Маскування', 'Барабан', 'Швидкість'], 'image' => 'images/tanks/amx-13-105.png'],

            ['name' => 'Strv 103B', 'nation' => 'Швеція', 'nation_id' => 'sweden', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Унікальна ПТ-САУ з режимом облоги та високим маскуванням.', 'strengths' => ['Маскування', 'Точність', 'Облога'], 'image' => 'images/tanks/strv-103b.png'],

            ['name' => 'Super Conqueror', 'nation' => 'Велика Британія', 'nation_id' => 'uk', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Британський важкий танк із чудовими УГН і міцною баштою.', 'strengths' => ['УГН', 'Башта', 'Точність'], 'image' => 'images/tanks/super-conqueror.png'],
            ['name' => 'Conqueror Gun Carriage', 'nation' => 'Велика Британія', 'nation_id' => 'uk', 'class' => 'САУ', 'class_id' => 'spg', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Артилерія з потужним оглушенням і високою траєкторією.', 'strengths' => ['Оглушення', 'Кути наведення', 'Підтримка'], 'image' => 'images/tanks/conqueror-gc.png'],

            ['name' => '121', 'nation' => 'Китай', 'nation_id' => 'china', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Китайський середній танк для агресивної гри на близькій дистанції.', 'strengths' => ['Альфа-урон', 'Динаміка', 'Броня'], 'image' => 'images/tanks/121.png'],
            ['name' => 'Type 5 Heavy', 'nation' => 'Японія', 'nation_id' => 'japan', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Гігантський важкий танк із гарматою великого калібру.', 'strengths' => ['Альфа 600', 'Броня', 'Тиск'], 'image' => 'images/tanks/type-5-heavy.png'],

            ['name' => 'TVP T 50/51', 'nation' => 'Чехословаччина', 'nation_id' => 'czech', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Барабанний СТ із неймовірним бурстом за короткий проміжок.', 'strengths' => ['Барабан', 'Швидкість', 'Бурст'], 'image' => 'images/tanks/tvp-t50-51.png'],
            ['name' => '60TP Lewandowskiego', 'nation' => 'Польща', 'nation_id' => 'poland', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Швидкий польський важкий танк із гарматою 152 мм.', 'strengths' => ['Альфа 750', 'Мобільність', 'Броня'], 'image' => 'images/tanks/60tp.png'],
            ['name' => 'Progetto M40 mod. 65', 'nation' => 'Італія', 'nation_id' => 'italy', 'class' => 'Середній танк', 'class_id' => 'medium', 'tier' => 10, 'type' => 'Техніка', 'description' => 'Італійський СТ з автоперезаряджанням і високим темпом.', 'strengths' => ['Дозаряджання', 'Темп', 'Мобільність'], 'image' => 'images/tanks/progetto-65.png'],
        ];

        $tierEleven = array_map(
            fn (array $tank) => array_merge($tank, ['tier' => 11, 'type' => 'Техніка']),
            self::tierEleven()
        );

        return array_merge($tanks, $tierEleven);
    }

    /**
     * Tier XI vehicles introduced with Update 2.0 / 2.4.x.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function tierEleven(): array
    {
        return [
            // СРСР
            ['name' => 'KR-1', 'slug' => 'kr-1', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'ІС-7', 'mechanic' => 'Броня та прорив', 'description' => 'Новий радянський важкий танк рівня XI з посиленою бронею та гарматою, що задає темп наступу.', 'strengths' => ['Броня', 'Альфа-урон', 'Тиск'], 'image' => 'images/tanks/kr-1.png'],
            ['name' => 'Об’єкт 432U', 'slug' => 'object-432u', 'nation' => 'СРСР', 'nation_id' => 'ussr', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'Об’єкт 430У', 'mechanic' => 'Мобільність і башта', 'description' => 'Розвиток Об’єкта 430У: низький силует, міцна башта та висока мобільність для маневреної гри.', 'strengths' => ['Силует', 'Башта', 'Мобільність'], 'image' => 'images/tanks/object-432u.png'],

            // Німеччина
            ['name' => 'Pz.Kpfw. Neu', 'slug' => 'pz-kpfw-neu', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'Kampfpanzer 67', 'mechanic' => 'Точність і броня', 'description' => 'Німецький важкий танк нового покоління з гарматою 120 мм і збалансованим бронюванням.', 'strengths' => ['Гармата 120 мм', 'Броня', 'Точність'], 'image' => 'images/tanks/pz-kpfw-neu.png'],
            ['name' => 'Taschenratte', 'slug' => 'taschenratte', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'Maus', 'mechanic' => 'Надважка броня', 'description' => 'Надважкий танк, що продовжує лінію Maus: величезний запас міцності та броня, яку важко пробити.', 'strengths' => ['Запас міцності', 'Броня', 'Ближній бій'], 'image' => 'images/tanks/taschenratte.png'],
            ['name' => 'Leopard 120 Verbessert', 'slug' => 'leopard-120-verbessert', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'Leopard 1', 'mechanic' => 'Точність і швидкість', 'description' => 'Швидкий і точний СТ з гарматою 120 мм для гри на середніх дистанціях.', 'strengths' => ['Точність', 'Мобільність', 'Пробиття'], 'image' => 'images/tanks/leopard-120-verbessert.png'],
            ['name' => 'leKpz Borkenkäfer', 'slug' => 'lekpz-borkenkafer', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'Легкий танк', 'class_id' => 'light', 'predecessor' => 'Rhm. Panzerwagen', 'mechanic' => 'Активна розвідка', 'description' => 'Надзвичайно швидкий розвідник із чудовим оглядом і маскуванням.', 'strengths' => ['Швидкість', 'Огляд', 'Маскування'], 'image' => 'images/tanks/lekpz-borkenkafer.png'],
            ['name' => 'Hirschkäfer', 'slug' => 'hirschkafer', 'nation' => 'Німеччина', 'nation_id' => 'germany', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'Grille 15', 'mechanic' => 'Снайперський вогонь', 'description' => 'ПТ-САУ з потужною гарматою та високою точністю для контролю напрямків.', 'strengths' => ['Точність', 'Альфа-урон', 'Дальність'], 'image' => 'images/tanks/hirschkafer.png'],

            // США
            ['name' => 'T803', 'slug' => 't803', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'T110E5', 'mechanic' => 'Універсальний прорив', 'description' => 'Еволюція T110E5: міцна башта, комфортна гармата та універсальність для будь-якої лінії.', 'strengths' => ['Башта', 'УГН', 'Універсальність'], 'image' => 'images/tanks/t803.png'],
            ['name' => 'Black Rock', 'slug' => 'black-rock', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'Нагорода за Сектор 3', 'mechanic' => 'Ексклюзивна нагорода', 'description' => 'Ексклюзивна нагорода за Сектор 3: рідкісний важкий танк XI рівня з унікальним стилем.', 'strengths' => ['Ексклюзивність', 'Броня', 'Бурст'], 'image' => 'images/tanks/black-rock.png'],
            ['name' => 'XM69 Hacker', 'slug' => 'xm69-hacker', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'M48A5 Patton', 'mechanic' => 'Підтримка та УГН', 'description' => 'Спадкоємець M48A5 Patton: огляд, УГН і стабільність для підтримки команди.', 'strengths' => ['УГН', 'Огляд', 'Стабільність'], 'image' => 'images/tanks/xm69-hacker.png'],
            ['name' => 'Ares 90 C', 'slug' => 'ares-90-c', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'M48A5 Patton', 'mechanic' => 'Високий темп вогню', 'description' => 'Американський середній танк із гарматою 90 мм Ares 2000 та високим темпом вогню.', 'strengths' => ['Темп', 'Точність', 'Мобільність'], 'image' => 'images/tanks/ares-90-c.png'],
            ['name' => 'Gorilla', 'slug' => 'gorilla', 'nation' => 'США', 'nation_id' => 'usa', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'T110E4', 'mechanic' => 'Штурмова ПТ-САУ', 'description' => 'Штурмова ПТ-САУ з гарматою 155 мм для агресивного продавлювання напрямків.', 'strengths' => ['Альфа 800', 'Штурм', 'Броня'], 'image' => 'images/tanks/gorilla.png'],

            // Франція
            ['name' => 'AMX 67 Imbattable', 'slug' => 'amx-67-imbattable', 'nation' => 'Франція', 'nation_id' => 'france', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'AMX 50 B', 'mechanic' => 'Барабан і мобільність', 'description' => 'Барабанний важкий танк, що розвиває AMX 50 B: шалена мобільність і бурст.', 'strengths' => ['Барабан', 'Бурст', 'Мобільність'], 'image' => 'images/tanks/amx-67-imbattable.png'],
            ['name' => 'Fauteur', 'slug' => 'fauteur', 'nation' => 'Франція', 'nation_id' => 'france', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'AMX M4 mle. 54', 'mechanic' => 'Позиційна гра', 'description' => 'Французький важкий танк з гарматою 120 мм та міцною баштою для позиційної гри.', 'strengths' => ['Гармата 120 мм', 'Башта', 'УГН'], 'image' => 'images/tanks/fauteur.png'],
            ['name' => 'AS-XX 40 t', 'slug' => 'as-xx-40-t', 'nation' => 'Франція', 'nation_id' => 'france', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'Bat.-Châtillon 25 t', 'mechanic' => 'Барабанна розвідка', 'description' => 'Швидкий барабанний СТ, що продовжує Bat.-Châtillon 25 t.', 'strengths' => ['Барабан', 'Швидкість', 'Розвідка'], 'image' => 'images/tanks/as-xx-40-t.png'],

            // Велика Британія
            ['name' => 'FV4025 Contriver', 'slug' => 'fv4025-contriver', 'nation' => 'Велика Британія', 'nation_id' => 'uk', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'FV230 Canopener', 'mechanic' => 'УГН і башта', 'description' => 'Британський важкий танк із чудовими УГН та броньованою баштою.', 'strengths' => ['УГН', 'Башта', 'Точність'], 'image' => 'images/tanks/fv4025-contriver.png'],
            ['name' => 'Executor', 'slug' => 'executor', 'nation' => 'Велика Британія', 'nation_id' => 'uk', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'Concept No. 5', 'mechanic' => 'Флангові атаки', 'description' => 'Розвиток Concept No. 5: точна гармата та висока мобільність для флангових атак.', 'strengths' => ['Точність', 'Мобільність', 'Пробиття'], 'image' => 'images/tanks/executor.png'],
            ['name' => 'AT-FV230 Breaker', 'slug' => 'at-fv230-breaker', 'nation' => 'Велика Британія', 'nation_id' => 'uk', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'FV217 Badger', 'mechanic' => 'Броньований штурм', 'description' => 'Броньована штурмова ПТ-САУ, що продовжує лінію FV217 Badger.', 'strengths' => ['Броня', 'Штурм', 'Темп'], 'image' => 'images/tanks/at-fv230-breaker.png'],

            // Китай
            ['name' => 'BZ-79', 'slug' => 'bz-79', 'nation' => 'Китай', 'nation_id' => 'china', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'BZ-75', 'mechanic' => 'Ракетний прискорювач', 'description' => 'Китайський важкий танк із ракетним прискорювачем і гарматою великого калібру.', 'strengths' => ['Альфа-урон', 'Ракетний прискорювач', 'Броня'], 'image' => 'images/tanks/bz-79.png'],
            ['name' => 'WZ-219', 'slug' => 'wz-219', 'nation' => 'Китай', 'nation_id' => 'china', 'class' => 'Легкий танк', 'class_id' => 'light', 'predecessor' => 'WZ-132-1', 'mechanic' => 'Активна розвідка', 'description' => 'Легкий танк нового рівня з високою швидкістю та оглядом для активної розвідки.', 'strengths' => ['Швидкість', 'Огляд', 'Маскування'], 'image' => 'images/tanks/wz-219.png'],
            ['name' => 'PTZ-78', 'slug' => 'ptz-78', 'nation' => 'Китай', 'nation_id' => 'china', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'WZ-113G FT', 'mechanic' => 'Контроль напрямку', 'description' => 'ПТ-САУ з потужною гарматою та міцною рубкою для контролю напрямку.', 'strengths' => ['Альфа-урон', 'Броня', 'Дальність'], 'image' => 'images/tanks/ptz-78.png'],

            // Японія
            ['name' => 'STK-2', 'slug' => 'stk-2', 'nation' => 'Японія', 'nation_id' => 'japan', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'Type 71', 'mechanic' => 'Тиск бронею', 'description' => 'Японський важкий танк, що розвиває Type 71: броня та гармата для тиску.', 'strengths' => ['Броня', 'Альфа-урон', 'Тиск'], 'image' => 'images/tanks/stk-2.png'],
            ['name' => 'Ho-Ri Shugo', 'slug' => 'ho-ri-shugo', 'nation' => 'Японія', 'nation_id' => 'japan', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'Ho-Ri 3', 'mechanic' => 'Важка ПТ-САУ', 'description' => 'Важка ПТ-САУ з високим уроном за постріл і міцною лобовою бронею.', 'strengths' => ['Альфа-урон', 'Броня', 'Дальність'], 'image' => 'images/tanks/ho-ri-shugo.png'],

            // Чехословаччина
            ['name' => 'Vz. 63P', 'slug' => 'vz-63p', 'nation' => 'Чехословаччина', 'nation_id' => 'czech', 'class' => 'Важкий танк', 'class_id' => 'heavy', 'predecessor' => 'Vz. 55', 'mechanic' => 'Барабан і мобільність', 'description' => 'Чехословацький важкий танк із барабаном і хорошою мобільністю.', 'strengths' => ['Барабан', 'Мобільність', 'Бурст'], 'image' => 'images/tanks/vz-63p.png'],

            // Швеція
            ['name' => 'BV-111', 'slug' => 'bv-111', 'nation' => 'Швеція', 'nation_id' => 'sweden', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'UDES 15/16', 'mechanic' => 'Універсальність', 'description' => 'Шведський середній танк із гарматою 12 см і універсальним стилем гри.', 'strengths' => ['Альфа 450', 'Універсальність', 'Мобільність'], 'image' => 'images/tanks/bv-111.png'],
            ['name' => 'Strv 107-12', 'slug' => 'strv-107-12', 'nation' => 'Швеція', 'nation_id' => 'sweden', 'class' => 'ПТ-САУ', 'class_id' => 'td', 'predecessor' => 'Strv 103B', 'mechanic' => 'Режим облоги', 'description' => 'Розвиток Strv 103B: режим облоги, маскування та смертельна точність.', 'strengths' => ['Маскування', 'Точність', 'Облога'], 'image' => 'images/tanks/strv-107-12.png'],

            // Польща
            ['name' => 'CS-67 Szakal', 'slug' => 'cs-67-szakal', 'nation' => 'Польща', 'nation_id' => 'poland', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'CS-63', 'mechanic' => 'Швидкість і темп', 'description' => 'Польський середній танк, що продовжує CS-63: швидкість і високий темп.', 'strengths' => ['Швидкість', 'Темп', 'Мобільність'], 'image' => 'images/tanks/cs-67-szakal.png'],

            // Італія
            ['name' => 'CAV mod. 71', 'slug' => 'cav-mod-71', 'nation' => 'Італія', 'nation_id' => 'italy', 'class' => 'Середній танк', 'class_id' => 'medium', 'predecessor' => 'Progetto M40 mod. 65', 'mechanic' => 'Автоперезаряджання', 'description' => 'Італійський СТ з автоперезаряджанням і комфортною гарматою 105 мм.', 'strengths' => ['Дозаряджання', 'Темп', 'Мобільність'], 'image' => 'images/tanks/cav-mod-71.png'],
        ];
    }

    public static function maps(): array
    {
        return [
            ['name' => 'Хіммельсдорф', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Місто / пагорб', 'desc' => 'Класична карта з замком на пагорбі, вузькими вулицями та двірцевим парком.', 'image' => 'images/maps/himmelsdorf.webp'],
            ['name' => 'Малинівка', 'size' => '1400x1400', 'mode' => 'Зустрічний бій', 'biome' => 'Поле / село', 'desc' => 'Відкриті поля, млин на пагорбі та довгі просторі для снайперських дуелей.', 'image' => 'images/maps/malinovka.webp'],
            ['name' => 'Прохоровка', 'size' => '1400x1400', 'mode' => 'Зустрічний бій', 'biome' => 'Степ', 'desc' => 'Відкрита карта для СТ, ЛТ і позиційної гри на дальніх дистанціях.', 'image' => 'images/maps/prokhorovka.webp'],
            ['name' => 'Карелія', 'size' => '1000x1000', 'mode' => 'Штурм', 'biome' => 'Скелі / болото', 'desc' => 'Напрямки через болото, гранітні скелі та лісові переходи.', 'image' => 'images/maps/karelia.webp'],
            ['name' => 'Енськ', 'size' => '800x800', 'mode' => 'Стандартний бій', 'biome' => 'Місто', 'desc' => 'Компактний міський лабіринт із швидкими ротаціями та вуличними боями.', 'image' => 'images/maps/ensk.webp'],
            ['name' => 'Лейквіль', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Місто / озеро', 'desc' => 'Містечко біля води, міст і пагорби для контролю центральної частини.', 'image' => 'images/maps/lakeville.webp'],
            ['name' => 'Руїнберг', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Місто / парк', 'desc' => 'Міський центр і зелені фланги для маневрів і флангових обходів.', 'image' => 'images/maps/ruinberg.webp'],
            ['name' => 'Шахти', 'size' => '1000x1000', 'mode' => 'Зустрічний бій', 'biome' => 'Пустеля / кар’єр', 'desc' => 'Кар’єр, висоти та небезпечні відкриті проїзди навколо центральної шахти.', 'image' => 'images/maps/mines.webp'],
            ['name' => 'Мурованка', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Ліс / село', 'desc' => 'Лісові стежки, село та пагорби з кущами для засідок.', 'image' => 'images/maps/murovanka.webp'],
            ['name' => 'Ерленберг', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Річка / пагорби', 'desc' => 'Річка ділить карту навпіл, а мости стають головними точками тиску.', 'image' => 'images/maps/erlenberg.webp'],
            ['name' => 'Лінія Зігфрида', 'size' => '1000x1000', 'mode' => 'Штурм', 'biome' => 'Місто / рівнини', 'desc' => 'Бетонні укріплення, містечко та відкриті підходи до укріпрайону.', 'image' => 'images/maps/siegfried-line.webp'],
            ['name' => 'Скеля', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Гори', 'desc' => 'Вузькі гірські проходи, маяк і небезпечні обриви.', 'image' => 'images/maps/cliff.webp'],
            ['name' => 'Вестфілд', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Поля / село', 'desc' => 'Відкриті поля, ферми та пагорби з хорошою видимістю.', 'image' => 'images/maps/westfield.webp'],
            ['name' => 'Ель-Халлуф', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Пустеля', 'desc' => 'Каньйон, контроль висот і ризиковані позиції серед пісків.', 'image' => 'images/maps/el-halluf.webp'],
            ['name' => 'Степи', 'size' => '1400x1400', 'mode' => 'Стандартний бій', 'biome' => 'Степ', 'desc' => 'Великі відкриті простори, кургани та залізниця для швидких проривів.', 'image' => 'images/maps/steppes.webp'],
            ['name' => 'Бухта рибалки', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Узбережжя / місто', 'desc' => 'Прибережне містечко, порт і пагорби з видом на всю бухту.', 'image' => 'images/maps/fishermans-bay.webp'],
            ['name' => 'Оверлорд', 'size' => '1000x1000', 'mode' => 'Штурм', 'biome' => 'Узбережжя / поля', 'desc' => 'Висадка на узбережжі, бункери та довгі відкриті підйоми.', 'image' => 'images/maps/overlord.webp'],
            ['name' => 'Фіорди', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Гори / вода', 'desc' => 'Вузькі фіорди, тунелі та небезпечні серпантини.', 'image' => 'images/maps/fjords.webp'],
            ['name' => 'Редшир', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Пагорби / ліс', 'desc' => 'Пагорби, ліс і село з безліччю укриттів для середніх танків.', 'image' => 'images/maps/redshire.webp'],
            ['name' => 'Аеродром', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Поле / аеродром', 'desc' => 'Аеродром, ангари та відкриті злітні смуги для маневреної гри.', 'image' => 'images/maps/airfield.webp'],
            ['name' => 'Тундра', 'size' => '1000x1000', 'mode' => 'Зустрічний бій', 'biome' => 'Зима / тундра', 'desc' => 'Засніжена тундра, скелі та рідкісні укриття серед відкритих просторів.', 'image' => 'images/maps/tundra.webp'],
            ['name' => 'Кавказ', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Гори / село', 'desc' => 'Гірське село, серпантини та висоти з контролем над долиною.', 'image' => 'images/maps/caucasus.webp'],
            ['name' => 'Лінія Маннергейма', 'size' => '1000x1000', 'mode' => 'Штурм', 'biome' => 'Зима / ліс', 'desc' => 'Зимовий ліс, доти та засніжені проходи крізь укріплення.', 'image' => 'images/maps/mannerheim-line.webp'],
            ['name' => 'Велика стіна', 'size' => '1000x1000', 'mode' => 'Стандартний бій', 'biome' => 'Гори / фортеця', 'desc' => 'Стародавня фортеця, гірські стежки та вузькі проходи.', 'image' => 'images/maps/great-wall.webp'],
        ];
    }

    public static function modes(): array
    {
        return [
            'permanent' => [
                ['name' => 'Випадковий бій', 'format' => '15v15', 'desc' => 'Основний режим гри. Дві команди борються за знищення супротивника або захоплення бази.', 'features' => ['Стандартний/Зустрічний/Штурм', 'Прогресія техніки', 'Кредити та досвід']],
                ['name' => 'Командний тренувальний', 'format' => 'За запрошенням', 'desc' => 'Тренування з союзниками, тестування карт, позицій і тактик.', 'features' => ['Без втрат ресурсів', 'Власні кімнати', 'Тест механік']],
                ['name' => 'Рейтинговий бій', 'format' => '15v15', 'desc' => 'Змагальний режим із сезонами, рангами та нагородами.', 'features' => ['Ранги', 'Сезонні нагороди', 'Челони']],
            ],
            'temporary' => [
                ['name' => 'Сталевий мисливець', 'format' => 'Battle Royale', 'desc' => 'Виживання на великій карті: прокачуй техніку, збирай лут, залишайся останнім.', 'features' => ['Прокачка в бою', 'Зона небезпеки', 'Унікальні нагороди']],
                ['name' => 'Лінія фронту', 'format' => '30v30', 'desc' => 'Масштабні бої з захопленням зон, відродженням і технікою підтримки.', 'features' => ['Великі карти', 'Зони', 'Цілі сезону']],
                ['name' => 'Натиск', 'format' => '7v7 / 15v15', 'desc' => 'Швидкі зіткнення з ролями, прогресом і тактичними рішеннями.', 'features' => ['Ролі', 'Короткі бої', 'Спеціальні правила']],
            ],
        ];
    }

    public static function events(): array
    {
        return [
            ['name' => 'Новорічний наступ 2027 (Holiday Ops)', 'period' => '30 листопада — 11 січня', 'status' => 'Активний', 'type' => 'winter', 'desc' => 'Святкове містечко, 28 карток випробувань, Стів Бушемі та великі коробки з преміум технікою X рівня.', 'slug' => 'winter'],
            ['name' => 'Battle Pass', 'period' => 'Сезонний', 'status' => 'Постійний цикл', 'type' => 'season', 'desc' => 'Розділи прогресії, етапи, стилі, екіпаж та преміум техніка.', 'slug' => 'battle-pass'],
            ['name' => 'Лінія фронту', 'period' => 'Обмежений час', 'status' => 'Повертається', 'type' => 'mode', 'desc' => 'Великі битви 30v30 із захопленням зон і бойовими задачами.', 'slug' => 'frontline'],
        ];
    }

    public static function winterEvent(): array
    {
        $shop = 'https://wargaming.net/shop/wot/holiday_ops/';

        $allFour = [
            ['quantity' => 12, 'discount' => 10, 'url' => $shop.'2027_ltbx_all_x3each'],
            ['quantity' => 28, 'discount' => 20, 'url' => $shop.'2027_ltbx_all_x7each'],
            ['quantity' => 80, 'discount' => 33, 'url' => $shop.'2027_ltbx_all_x20each'],
            ['quantity' => 160, 'discount' => 35, 'url' => $shop.'2027_ltbx_all_x40each'],
            ['quantity' => 240, 'discount' => 40, 'url' => $shop.'2027_ltbx_all_x60each'],
        ];

        $single = fn (string $code): array => [
            ['quantity' => 11, 'discount' => 9, 'url' => $shop.'2027_ltbx_'.$code.'_x11'],
            ['quantity' => 25, 'discount' => 20, 'url' => $shop.'2027_ltbx_'.$code.'_x25'],
            ['quantity' => 75, 'discount' => 33, 'url' => $shop.'2027_ltbx_'.$code.'_x75'],
        ];

        return [
            'title' => 'Новорічний наступ 2027',
            'title_en' => 'Holiday Ops 2027',
            'dates' => '30 листопада 2026 — 11 січня 2027',
            'tagline' => 'Святкове містечко, 28 карток випробувань, Стів Бушемі та великі коробки з преміум технікою X рівня.',
            'hero_image' => 'images/boxes/boxes-hero.jpg',
            'status' => 'Активний',
            'hero_stats' => [
                ['value' => '4', 'label' => 'типи коробок'],
                ['value' => '6', 'label' => 'преміум машин VIII–X'],
                ['value' => '50', 'label' => 'коробок — гарантія техніки'],
                ['value' => '10', 'label' => 'рівень атмосфери для Ziqiang'],
            ],
            'guaranteed' => [
                ['value' => '250', 'label' => 'золота', 'note' => 'Гарантовано в кожній великій коробці', 'image' => 'images/boxes/gold.png'],
                ['value' => '50', 'label' => 'ресурсів типу', 'note' => 'Новорічні, різдвяні, місячні або магічні', 'image' => 'images/boxes/resources.png'],
                ['value' => '150', 'label' => 'випадкових ресурсів', 'note' => 'Бонусні ресурси події в кожній коробці', 'image' => 'images/boxes/resources.png'],
            ],
            'bundle' => [
                'name' => 'Усі чотири типи',
                'name_en' => 'All Four Types',
                'image' => 'images/boxes/all-four.png',
                'description' => 'Найвигідніший варіант: у наборі коробки всіх чотирьох типів. Що більший набір, то більша знижка.',
                'bundles' => $allFour,
            ],
            'boxes' => [
                [
                    'slug' => 'new-year',
                    'name' => 'Новорічні коробки',
                    'name_en' => 'New Year',
                    'image' => 'images/boxes/new-year.png',
                    'resource' => 'Новорічні ресурси',
                    'accent' => 'sky',
                    'description' => 'Класичний святковий набір із ресурсами Новорічного наступу. Підходить для швидкого підняття рівня атмосфери.',
                    'bundles' => $single('ny'),
                ],
                [
                    'slug' => 'christmas',
                    'name' => 'Різдвяні коробки',
                    'name_en' => 'Christmas',
                    'image' => 'images/boxes/christmas.png',
                    'resource' => 'Різдвяні ресурси',
                    'accent' => 'rose',
                    'description' => 'Різдвяні ресурси для прикрашання містечка та відкриття святкових нагород. Гарний вибір для колекціонерів декорацій.',
                    'bundles' => $single('xmas'),
                ],
                [
                    'slug' => 'lunar',
                    'name' => 'Місячні коробки',
                    'name_en' => 'Lunar',
                    'image' => 'images/boxes/lunar.png',
                    'resource' => 'Місячні ресурси',
                    'accent' => 'violet',
                    'description' => 'Місячні ресурси та східні мотиви. Допомагають збирати тематичні колекції 3D-обвісів і прикрас.',
                    'bundles' => $single('east'),
                ],
                [
                    'slug' => 'magic',
                    'name' => 'Магічні коробки',
                    'name_en' => 'Magic',
                    'image' => 'images/boxes/magic.png',
                    'resource' => 'Магічні ресурси',
                    'accent' => 'amber',
                    'description' => 'Магічні ресурси для найяскравіших прикрас. Усередині — той самий пул преміум техніки, стилів та обвісів.',
                    'bundles' => $single('magic'),
                ],
            ],
            'chances' => [
                ['name' => 'Золото та ресурси', 'chance' => '100%', 'percent' => 100, 'tone' => 'emerald', 'type' => 'Гарантія', 'note' => '250 золота, 50 ресурсів відповідного типу та 150 випадкових ресурсів у кожній коробці.'],
                ['name' => 'Преміум техніка VIII–X', 'chance' => '1 з 50', 'percent' => 2, 'tone' => 'amber', 'type' => 'Гарантія', 'note' => 'Не пізніше 50-ї коробки. Шість машин без дублікатів, доки не зібрано всі.'],
                ['name' => 'Преміум техніка II–V', 'chance' => '≈4%', 'percent' => 4, 'tone' => 'orange', 'type' => 'Оцінка', 'note' => 'П’ять нових машин низьких рівнів. Точний відсоток Wargaming не публікує.'],
                ['name' => '3D-стилі', 'chance' => '≈8%', 'percent' => 8, 'tone' => 'violet', 'type' => 'Оцінка', 'note' => '10 стилів: 5 нових і 5 з минулого сезону. Кожен стиль випадає лише раз на акаунт.'],
                ['name' => '3D-обвіси', 'chance' => '≈12%', 'percent' => 12, 'tone' => 'sky', 'type' => 'Оцінка', 'note' => '15 обвісів із трьох колекцій. Спочатку випадають ті, яких у вас ще немає.'],
                ['name' => 'Прикраси містечка', 'chance' => '≈18%', 'percent' => 18, 'tone' => 'rose', 'type' => 'Оцінка', 'note' => 'Ексклюзивні прикраси не повторюються. Деякі змінюють базовий колір улюбленої ялинки.'],
                ['name' => 'Додаткові кредити, золото, преміум', 'chance' => '≈25%', 'percent' => 25, 'tone' => 'zinc', 'type' => 'Оцінка', 'note' => 'Додаткові ресурси, кредити, дні Танкового преміум акаунту та інші бонуси.'],
            ],
            'chance_note' => 'Wargaming не публікує повний перелік точних відсотків для великих коробок. Значення з позначкою «Оцінка» — це орієнтовний розподіл додаткових нагород на основі офіційного опису та попередніх сезонів. Гарантії з позначкою «Гарантія» підтверджені офіційно.',
            'vehicles' => [
                ['name' => 'FV4602 Victorious', 'tier' => 'X', 'nation' => 'Велика Британія', 'class' => 'Важкий танк', 'image' => 'images/boxes/fv4602-victorious.png', 'note' => '620 шкоди за постріл, 10° нахилу гармати та бойовий форсаж.'],
                ['name' => 'Belier', 'tier' => 'X', 'nation' => 'Франція', 'class' => 'Середній танк', 'image' => 'images/boxes/belier.png', 'note' => 'Магазин на два снаряди, 490 шкоди та 65 км/год.'],
                ['name' => 'Kolczatka', 'tier' => 'IX', 'nation' => 'Польща', 'class' => 'ПТ-САУ', 'image' => 'images/boxes/kolczatka.png', 'note' => '600 шкоди, 262 мм пробиття та 50 км/год.'],
                ['name' => 'Donnola', 'tier' => 'IX', 'nation' => 'Італія', 'class' => 'Легкий танк', 'image' => 'images/boxes/donnola.png', 'note' => '70 км/год, магазин на три снаряди та 10° УВН.'],
                ['name' => 'HWK 40', 'tier' => 'IX', 'nation' => 'Німеччина', 'class' => 'Важкий танк', 'image' => 'images/boxes/hwk-40.png', 'note' => '410 шкоди, 267 мм пробиття та система калібрування снарядів.'],
                ['name' => 'XM94 Shadow', 'tier' => 'VIII', 'nation' => 'США', 'class' => 'Середній танк', 'image' => 'images/boxes/xm94-shadow.png', 'note' => 'Огляд 400 м, 310 шкоди та зведення за 2 секунди.'],
            ],
            'low_tier' => [
                ['name' => 'Christie M1921', 'tier' => 'II', 'nation' => 'США', 'class' => 'ПТ-САУ'],
                ['name' => 'T-26A', 'tier' => 'III', 'nation' => 'СРСР', 'class' => 'Легкий танк'],
                ['name' => 'A20', 'tier' => 'IV', 'nation' => 'Велика Британія', 'class' => 'Важкий танк'],
                ['name' => 'E 10', 'tier' => 'V', 'nation' => 'Німеччина', 'class' => 'Середній танк'],
                ['name' => 'Pz.Kpfw. T 34 747 (r)', 'tier' => 'V', 'nation' => 'Німеччина', 'class' => 'ПТ-САУ'],
            ],
            'bonus_vehicle' => [
                'name' => 'Ziqiang',
                'tier' => 'IX',
                'nation' => 'Китай',
                'class' => 'Середній танк',
                'image' => 'images/boxes/ziqiang.jpg',
                'condition' => 'Відкрийте щонайменше 10 великих коробок і досягніть 10-го рівня атмосфери свята.',
                'note' => 'Два постріли по 400 шкоди з інтервалом 0,75 с, 220 мм броні в лобі корпусу та 250 мм у башті.',
            ],
            'rewards' => [
                ['title' => '10 3D-стилів', 'desc' => 'П’ять нових стилів і п’ять улюблених стилів із минулого Новорічного наступу. Кожен випадає лише раз на акаунт.', 'image' => 'images/boxes/premium-vehicles.png', 'tag' => 'Стилі'],
                ['title' => '15 3D-обвісів', 'desc' => 'Три тематичні колекції: Retro, Polar і Takeout. Спочатку ви отримуєте ті обвіси, яких ще немає у колекції.', 'image' => 'images/boxes/attachments-retro.jpg', 'tag' => 'Обвіси'],
                ['title' => 'Прикраси містечка', 'desc' => 'Ексклюзивні прикраси для святкового містечка. Вони не повторюються, а деякі змінюють колір ялинки.', 'image' => 'images/boxes/decorations.png', 'tag' => 'Декорації'],
            ],
            'activities' => [
                ['title' => 'Святкове містечко', 'desc' => 'Затишне європейське містечко у стилі 80-х і 90-х. Перемикайте день і ніч, прикрашайте вулиці та підвищуйте рівень атмосфери.'],
                ['title' => '28 карток випробувань', 'desc' => 'Щодня — нова картка з двома бойовими завданнями. Загалом 56 завдань, експериментальне обладнання та знижки на техніку.'],
                ['title' => 'Стів Бушемі та Фрея', 'desc' => 'Стів Бушемі розслідує святкову змову як Колдстоун. Хаскі Фрея дає +10% бойового досвіду в перших 10 боях щодня.'],
                ['title' => 'Фердинанд і мішечки', 'desc' => 'Виконуйте три щоденні завдання кота Фердинанда та відкривайте до п’яти рівнів мішечків із нагородами.'],
                ['title' => 'Святковий календар', 'desc' => 'Заходьте щодня у грудні та відчиняйте дверцята. Відкрийте 12 дверцят, щоб отримати велику коробку.'],
                ['title' => 'Зимовий рейд', 'desc' => 'Бої 3 команд за коробки з подарунками на двох картах. Спеціальна техніка трьох типів і власна прогресія нагород.'],
            ],
            'faq' => [
                ['q' => 'Де придбати великі коробки?', 'a' => 'Коробки продаються в офіційному преміум-магазині Wargaming. Кнопки «Придбати» на цій сторінці ведуть на відповідні набори. У Бельгії великі коробки недоступні згідно з місцевим законодавством.'],
                ['q' => 'Як працює гарантія преміум техніки?', 'a' => 'Якщо ви відкрили 49 великих коробок і не отримали преміум машину VIII–X рівня, вона гарантовано випаде з 50-ї коробки. Лічильник скидається після кожного випадіння такої машини.'],
                ['q' => 'Чи можуть випасти дублікати?', 'a' => 'Техніка VIII–X рівнів не повторюється, доки ви не зберете всі шість машин. Після цього за кожен дублікат нараховують його повну вартість у золоті.'],
                ['q' => 'Як отримати Ziqiang?', 'a' => 'Відкрийте щонайменше 10 великих коробок і досягніть 10-го рівня атмосфери свята до завершення події. Ziqiang — китайський преміум середній танк IX рівня.'],
                ['q' => 'Що буде з невідкритими коробками?', 'a' => 'Після завершення Новорічного наступу вони відкриються автоматично, але ресурси події та прикраси з них уже не нарахують.'],
            ],
            'links' => [
                ['label' => 'Офіційний гід події', 'url' => 'https://worldoftanks.eu/uk/news/general-news/holiday-ops-2027-event-guide/'],
                ['label' => 'Великі коробки: подробиці', 'url' => 'https://worldoftanks.eu/uk/news/general-news/holiday-ops-2027-large-boxes/'],
                ['label' => 'Преміум-магазин Wargaming', 'url' => 'https://wargaming.net/shop/wot/holiday_ops/'],
            ],
        ];
    }

    public static function clans(): array
    {
        return [
            ['tag' => '[FROST]', 'name' => 'Frost Legion', 'rating' => 9850, 'members' => 98, 'focus' => 'Укріпрайон, командні бої', 'region' => 'EU'],
            ['tag' => '[TITAN]', 'name' => 'Titan Shield', 'rating' => 9620, 'members' => 100, 'focus' => 'Наступи, турніри', 'region' => 'EU'],
            ['tag' => '[WOLF]', 'name' => 'Winter Wolves', 'rating' => 9410, 'members' => 87, 'focus' => 'Взводи, івенти', 'region' => 'UA/PL'],
            ['tag' => '[EMBER]', 'name' => 'Ember Strike', 'rating' => 9335, 'members' => 92, 'focus' => 'Рейтингові бої', 'region' => 'EU'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function newsCategories(): array
    {
        return [
            'all' => 'Усі',
            'news' => 'Новини',
            'update' => 'Оновлення',
            'release' => 'Релізи',
            'event' => 'Івенти',
        ];
    }

    /**
     * Curated feed of official World of Tanks game-center articles.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function news(): array
    {
        return [
            ['title' => 'Великі коробки тимчасово недоступні в ЄС', 'category' => 'news', 'date' => '2026-12-04', 'date_label' => '4 грудня 2026', 'excerpt' => 'Wargaming тимчасово призупинив продаж великих святкових коробок у ЄС через технічні проблеми. Деталі та компенсації — у статті.', 'url' => 'https://worldoftanks.eu/en/news/general-news/holiday-ops-tech-issue-dec-2026/', 'image' => 'images/news/holiday-ops-tech-issue-dec-2026.png'],
            ['title' => 'Великі коробки: усе, що ви любите, і навіть більше', 'category' => 'event', 'date' => '2026-12-01', 'date_label' => '1 грудня 2026', 'excerpt' => 'Великі коробки Holiday Ops 2027 повертаються: більше шансів, гарантовані нагороди та колекційна техніка.', 'url' => 'https://worldoftanks.eu/en/news/general-news/holiday-ops-2027-large-boxes/', 'image' => 'images/news/holiday-ops-2027-large-boxes.jpg'],
            ['title' => 'Чотири святкові пропозиції першого тижня грудня', 'category' => 'event', 'date' => '2026-12-01', 'date_label' => '1 грудня 2026', 'excerpt' => 'Перший тиждень грудня: чотири святкові пропозиції, знижки та бонуси для командирів.', 'url' => 'https://worldoftanks.eu/en/news/specials/december-offers-2026-week-1/', 'image' => 'images/news/december-offers-2026-week-1.jpg'],
            ['title' => 'Мікропатч 2.4.2 від 2 грудня', 'category' => 'update', 'date' => '2026-12-01', 'date_label' => '1 грудня 2026', 'excerpt' => 'Мікропатч 2.4.2 виправляє помилки клієнта та покращує стабільність боїв. Повний список змін — за посиланням.', 'url' => 'https://worldoftanks.eu/en/news/updates/micro-patch-2-4-2_3/', 'image' => 'images/news/micropatch-2-4-2-december-2.jpg'],
            ['title' => 'Святковий настрій разом із Boosteroid', 'category' => 'news', 'date' => '2026-12-01', 'date_label' => '1 грудня 2026', 'excerpt' => 'Грай у World of Tanks через Boosteroid і отримуй святкові бонуси та нагороди.', 'url' => 'https://worldoftanks.eu/en/news/specials/boosteroid-december-2026/', 'image' => 'images/news/boosteroid-december-2026.jpg'],
            ['title' => 'Holiday Ops 2027 стартував!', 'category' => 'event', 'date' => '2026-11-30', 'date_label' => '30 листопада 2026', 'excerpt' => 'Святкове ангарне містечко, подарунки, декорації та новорічна атмосфера повертаються у гру.', 'url' => 'https://worldoftanks.eu/en/news/general-news/holiday-ops-2027/', 'image' => 'images/news/holiday-ops-2027.jpg'],
            ['title' => 'Holiday Ops 2027: повний гід по івенту', 'category' => 'event', 'date' => '2026-11-30', 'date_label' => '30 листопада 2026', 'excerpt' => 'Коробки, токени, нагороди та бойові завдання — усе про святковий івент в одному гіді.', 'url' => 'https://worldoftanks.eu/en/news/general-news/holiday-ops-2027-event-guide/', 'image' => 'images/news/holiday-ops-2027-event-guide.jpg'],
            ['title' => 'Нагорода 2026: безкоштовна гілка та нова машина', 'category' => 'release', 'date' => '2026-11-29', 'date_label' => '29 листопада 2026', 'excerpt' => 'Щорічна нагорода 2026: безкоштовна гілка досліджень і нова машина для активних гравців.', 'url' => 'https://worldoftanks.eu/en/news/general-news/well-deserved-reward-2026/', 'image' => 'images/news/well-deserved-reward-2026.jpg'],
            ['title' => 'WoT Monthly: грудень', 'category' => 'news', 'date' => '2026-11-28', 'date_label' => '28 листопада 2026', 'excerpt' => 'Календар подій, акції та головні новини грудня в одному щомісячному випуску.', 'url' => 'https://worldoftanks.eu/en/news/general-news/wot-monthly-december-2026/', 'image' => 'images/news/wot-monthly-december-2026.jpg'],
            ['title' => 'Святковий магазин токенів і Twitch Drops', 'category' => 'news', 'date' => '2026-11-28', 'date_label' => '28 листопада 2026', 'excerpt' => 'Дивись стріми, збирай святкові токени та відкривай ексклюзивні нагороди.', 'url' => 'https://worldoftanks.eu/en/news/live-streams/festive-token-store-winter-2026/', 'image' => 'images/news/festive-token-store-winter-2026.jpg'],
            ['title' => 'Стів Бушемі в Holiday Ops 2027', 'category' => 'news', 'date' => '2026-11-27', 'date_label' => '27 листопада 2026', 'excerpt' => 'Стів Бушемі приєднався до Holiday Ops 2027 — дивіться святковий трейлер івенту.', 'url' => 'https://worldoftanks.eu/en/news/general-news/holiday-ops-2027-celebrity-reveal/', 'image' => 'images/news/holiday-ops-2027-celebrity-reveal.jpg'],
            ['title' => 'Адвент-календар 2026: грудень сюрпризів', 'category' => 'event', 'date' => '2026-11-26', 'date_label' => '26 листопада 2026', 'excerpt' => 'Щоденні сюрпризи, знижки та подарунки протягом усього грудня.', 'url' => 'https://worldoftanks.eu/en/news/general-news/advent-calendar-2026/', 'image' => 'images/news/advent-calendar-2026.jpg'],
            ['title' => 'Мікропатч від 27 листопада', 'category' => 'update', 'date' => '2026-11-26', 'date_label' => '26 листопада 2026', 'excerpt' => 'Технічні виправлення та покращення стабільності клієнта перед святковим сезоном.', 'url' => 'https://worldoftanks.eu/en/news/updates/micro-patch-2-4-2_2/', 'image' => 'images/news/micropatch-2-4-2-november-27.jpg'],
            ['title' => 'Фінал WCI 2026 уже близько', 'category' => 'news', 'date' => '2026-11-26', 'date_label' => '26 листопада 2026', 'excerpt' => 'Найкращі команди світу змагаються за титул чемпіона World of Tanks.', 'url' => 'https://worldoftanks.eu/en/news/live-streams/wci-finals-2026/', 'image' => 'images/news/wci-finals-2026.jpg'],
            ['title' => 'Нові машини XI рівня: перший погляд', 'category' => 'release', 'date' => '2026-11-25', 'date_label' => '25 листопада 2026', 'excerpt' => 'Перший погляд на техніку XI рівня, її механіки та особливості нового рівня досліджень.', 'url' => 'https://worldoftanks.eu/en/news/general-news/2-4-3-tanks-overview/', 'image' => 'images/news/tier-xi-vehicles-first-look.jpg', 'featured' => true],
            ['title' => 'Оновлення 2.4.2: подих святкового сезону', 'category' => 'update', 'date' => '2026-11-23', 'date_label' => '23 листопада 2026', 'excerpt' => 'Святковий сезон, балансні зміни та новий контент в оновленні 2.4.2.', 'url' => 'https://worldoftanks.eu/en/news/updates/wot-2-4-2/', 'image' => 'images/news/update-2-4-2.jpg'],
            ['title' => 'Чорна п’ятниця та День подяки', 'category' => 'event', 'date' => '2026-11-23', 'date_label' => '23 листопада 2026', 'excerpt' => 'Знижки, бойові завдання та спеціальні пропозиції до Чорної п’ятниці.', 'url' => 'https://worldoftanks.eu/en/news/specials/black-friday-sales-missions-drops-november-2026/', 'image' => 'images/news/black-friday-sales-november-2026.jpg'],
            ['title' => 'AMD Winter Invitational 2026: реєстрація відкрита', 'category' => 'news', 'date' => '2026-11-21', 'date_label' => '21 листопада 2026', 'excerpt' => 'Зимовий турнір AMD Winter Invitational 2026 запрошує команди до участі.', 'url' => 'https://worldoftanks.eu/en/news/competitive-gaming/amd-winter-invitational-sign-up-2026/', 'image' => 'images/news/amd-winter-invitational-2026.png'],
            ['title' => 'Black Friday Merch для кожного командира', 'category' => 'news', 'date' => '2026-11-20', 'date_label' => '20 листопада 2026', 'excerpt' => 'Знижки на офіційний мерч World of Tanks до Чорної п’ятниці.', 'url' => 'https://worldoftanks.eu/en/news/merchandise/black-friday-merch-2026/', 'image' => 'images/news/black-friday-merch-2026.jpg'],
            ['title' => 'Передзавантаження оновлення 2.4.2', 'category' => 'update', 'date' => '2026-11-20', 'date_label' => '20 листопада 2026', 'excerpt' => 'Оновлення 2.4.2 уже доступне для передзавантаження — підготуй клієнт заздалегідь.', 'url' => 'https://worldoftanks.eu/en/news/updates/update-2-4-2-preload/', 'image' => 'images/news/update-2-4-2-preload.jpg'],
        ];
    }

    public static function techTree(): array
    {
        $nations = [
            [
                'id' => 'ussr', 'name' => 'СРСР',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 1, 'tanks' => ['МС-1', 'Т-26', 'Т-46', 'Т-28', 'КВ-1', 'КВ-3', 'КВ-4', 'КВ-5', 'ІС-10', 'ІС-7', 'KR-1']],
                    ['class_id' => 'medium', 'start' => 2, 'tanks' => ['Т-26', 'Т-34', 'Т-34-85', 'Т-43', 'Т-44', 'Т-54', 'Т-62А', 'Об’єкт 140', 'Об’єкт 430U', 'Об’єкт 432U']],
                    ['class_id' => 'light', 'start' => 2, 'tanks' => ['БТ-2', 'БТ-7', 'Т-20', 'Т-50', 'Т-50-2', 'ЛТТБ', 'ЛТ-100', 'Т-54 лег.', 'Т-100 лег.']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['Т-18', 'Т-26', 'Т-76', 'Т-85', 'СУ-85', 'СУ-100', 'СУ-152', 'ІСУ-152', 'Об’єкт 704', 'Об’єкт 268']],
                    ['class_id' => 'spg', 'start' => 2, 'tanks' => ['СУ-18', 'СУ-26', 'СУ-5', 'СУ-8', 'С-51', 'СУ-14-1', 'СУ-14-2', 'Об’єкт 212', 'Об’єкт 261']],
                ],
            ],
            [
                'id' => 'germany', 'name' => 'Німеччина',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 1, 'tanks' => ['Leichttraktor', 'Pz.Kpfw. 35 (t)', 'Pz.Kpfw. III', 'VK 30.01 (H)', 'Tiger I', 'Tiger II', 'VK 45.02 (P) B', 'Mäuschen', 'E 100', 'Maus', 'Taschenratte']],
                    ['class_id' => 'heavy', 'start' => 8, 'note' => 'Гілка Pz.Kpfw. Neu', 'tanks' => ['Kampfpanzer 67', 'Pz.Kpfw. 7', 'Pz.Kpfw. Neu']],
                    ['class_id' => 'medium', 'start' => 2, 'tanks' => ['Pz.Kpfw. III', 'Pz.Kpfw. IV', 'VK 30.01 (D)', 'Panther', 'Panther II', 'E 50', 'E 50 Ausf. M', 'Leopard 1', 'Leopard 120 Verbessert']],
                    ['class_id' => 'light', 'start' => 2, 'tanks' => ['Pz.Kpfw. II', 'Pz.Kpfw. 38 (t)', 'Pz.Kpfw. III Ausf. L', 'VK 16.02 Leopard', 'Luchs', 'VK 28.01', 'SP I C', 'HWK 12', 'Rhm. Panzerwagen', 'leKpz Borkenkäfer']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['Panzerjäger I', 'Marder II', 'Hetzer', 'StuG III G', 'Jagdpanzer IV', 'Jagdpanther', 'Ferdinand', 'Jagdtiger', 'Grille 15', 'Hirschkäfer']],
                    ['class_id' => 'spg', 'start' => 2, 'tanks' => ['G.Pz. Mk. VI (e)', 'Wespe', 'Grille', 'Hummel', 'Pz.Sfl. IVb', 'G.W. Panther', 'G.W. Tiger (P)', 'G.W. Tiger', 'G.W. E 100']],
                ],
            ],
            [
                'id' => 'usa', 'name' => 'США',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 5, 'tanks' => ['T1 Heavy', 'M6', 'T29', 'T32', 'M103', 'T110E5', 'T803']],
                    ['class_id' => 'medium', 'start' => 2, 'tanks' => ['T2 Medium', 'M2 Medium', 'M3 Lee', 'M4 Sherman', 'M4A3E8 Sherman', 'T20', 'M26 Pershing', 'M46 Patton', 'M48A5 Patton']],
                    ['class_id' => 'medium', 'start' => 10, 'note' => 'Гілка XM69', 'tanks' => ['M48A5 Patton', 'XM69 Hacker']],
                    ['class_id' => 'medium', 'start' => 10, 'note' => 'Гілка Ares', 'tanks' => ['M48A5 Patton', 'Ares 90 C']],
                    ['class_id' => 'light', 'start' => 1, 'tanks' => ['T1 Cunningham', 'M2 Light', 'M3 Stuart', 'M5 Stuart', 'M24 Chaffee', 'T37', 'M41 Bulldog', 'T71', 'T49', 'XM551 Sheridan']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['T18', 'T40', 'M8A1', 'T67', 'M18 Hellcat', 'T25/2', 'T28 Prototype', 'T30', 'T110E4', 'Gorilla']],
                    ['class_id' => 'spg', 'start' => 2, 'tanks' => ['T57', 'M37', 'M7 Priest', 'M41 HMC', 'M44', 'M12', 'M40/M43', 'M53/M55', 'T92 HMC']],
                ],
            ],
            [
                'id' => 'france', 'name' => 'Франція',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 2, 'tanks' => ['D1', 'B1', 'BDR G1 B', 'ARL 44', 'AMX M4 mle. 45', 'AMX 50 100', 'AMX 50 120', 'AMX 50 B', 'AMX 67 Imbattable']],
                    ['class_id' => 'heavy', 'start' => 8, 'note' => 'Гілка AMX M4 54', 'tanks' => ['AMX 65 t', 'AMX M4 mle. 54', 'Fauteur']],
                    ['class_id' => 'medium', 'start' => 8, 'tanks' => ['Lorraine 40 t', 'Bat.-Châtillon 25 t', 'Bat.-Châtillon 25 t AP', 'AS-XX 40 t']],
                    ['class_id' => 'light', 'start' => 1, 'tanks' => ['Renault FT', 'Hotchkiss H35', 'AMX 38', 'AMX 40', 'ELC AMX', 'AMX 12 t', 'AMX 13 75', 'AMX 13 90']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['Renault FT AC', 'FCM 36 Pak 40', 'Renault UE 57', 'Somua S35 CA', 'S35 CA', 'ARL V39', 'AMX AC mle. 46', 'AMX 50 Foch', 'AMX 50 Foch B']],
                    ['class_id' => 'spg', 'start' => 5, 'tanks' => ['AMX 105 AM', 'AMX 13 F3 AM', 'Lorraine 155 mle. 50', 'Lorraine 155 mle. 51', 'Bat.-Châtillon 155 55', 'Bat.-Châtillon 155 58']],
                ],
            ],
            [
                'id' => 'uk', 'name' => 'Велика Британія',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 5, 'tanks' => ['Churchill I', 'Churchill VII', 'Black Prince', 'Caernarvon', 'Conqueror', 'Super Conqueror', 'FV4025 Contriver']],
                    ['class_id' => 'medium', 'start' => 1, 'tanks' => ['Vickers Medium Mk. I', 'Vickers Medium Mk. II', 'Vickers Medium Mk. III', 'Matilda', 'Cromwell', 'Comet', 'Centurion Mk. I', 'Centurion Mk. 7/1', 'Centurion Action X']],
                    ['class_id' => 'light', 'start' => 1, 'tanks' => ['Cruiser Mk. I', 'Cruiser Mk. II', 'Cruiser Mk. III', 'Covenanter', 'Crusader']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['UC 2-pdr', 'Valentine AT', 'Alecto', 'AT 2', 'AT 8', 'AT 7', 'AT 15', 'Tortoise', 'FV217 Badger']],
                    ['class_id' => 'td', 'start' => 6, 'note' => 'Гілка Achilles / FV4005', 'tanks' => ['Achilles', 'Challenger', 'Charioteer', 'FV4005']],
                    ['class_id' => 'spg', 'start' => 3, 'tanks' => ['Sexton II', 'Birch Gun', 'Bishop', 'FV304', 'Crusader SP', 'FV207', 'FV3805', 'ConquerorGC']],
                ],
            ],
            [
                'id' => 'china', 'name' => 'Китай',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 7, 'tanks' => ['IS-2', '110', 'WZ-111 model 1-4', 'WZ-111 5A']],
                    ['class_id' => 'heavy', 'start' => 8, 'note' => 'Гілка BZ', 'tanks' => ['BZ-58', 'BZ-166', 'BZ-75', 'BZ-79']],
                    ['class_id' => 'medium', 'start' => 4, 'tanks' => ['Type T-34', 'Type 58', 'T-34-1', 'T-34-2', 'WZ-120', '121', '121B']],
                    ['class_id' => 'light', 'start' => 1, 'tanks' => ['NC-31', 'Vickers Mk. E Type B', 'Type 2597 Chi-Ha', 'M5A1 Stuart', '59-16', 'WZ-131', 'WZ-132', 'WZ-132A', 'WZ-132-1']],
                    ['class_id' => 'light', 'start' => 10, 'note' => 'Гілка WZ-219', 'tanks' => ['WZ-132A', 'WZ-219']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['T-26G FT', 'M3G FT', 'SU-76G FT', '60G FT', 'WZ-131G FT', 'T-34-2G FT', 'WZ-111-1G FT', 'WZ-111G FT', 'WZ-113G FT', 'PTZ-78']],
                ],
            ],
            [
                'id' => 'japan', 'name' => 'Японія',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 3, 'tanks' => ['Type 91 Heavy', 'Type 95 Heavy', 'O-I Experimental', 'O-I', 'O-Ni', 'O-Ho', 'Type 4 Heavy', 'Type 5 Heavy']],
                    ['class_id' => 'heavy', 'start' => 7, 'note' => 'Гілка STK-2', 'tanks' => ['Type 3 Ju-Nu', 'Type 57', 'Type 68', 'Type 71', 'STK-2']],
                    ['class_id' => 'medium', 'start' => 2, 'tanks' => ['Type 89 I-Go/Chi-Ro', 'Type 97 Chi-Ha', 'Type 1 Chi-He', 'Type 3 Chi-Nu', 'Type 4 Chi-To', 'Type 5 Chi-Ri', 'STA-1', 'Type 61', 'STB-1']],
                    ['class_id' => 'td', 'start' => 4, 'tanks' => ['Type 1 Ho-Ni II', 'Type 3 Ho-Ni III', 'Type 95 Ji-Ro', 'Chi-To SP', 'Ho-Ri 2', 'Ho-Ri 1', 'Ho-Ri 3', 'Ho-Ri Shugo']],
                ],
            ],
            [
                'id' => 'czech', 'name' => 'Чехословаччина',
                'lines' => [
                    ['class_id' => 'medium', 'start' => 1, 'tanks' => ['Kolohousenka', 'LT vz. 35', 'LT vz. 38', 'ST vz. 39', 'Škoda T 24', 'Škoda T 25', 'Konštrukta T-34/100', 'TVP VTU Koncept', 'Škoda T 50', 'TVP T 50/51']],
                    ['class_id' => 'heavy', 'start' => 7, 'tanks' => ['Vz. 44-1', 'TNH 105/1000', 'TNH T Vz. 51', 'Vz. 55', 'Vz. 63P']],
                ],
            ],
            [
                'id' => 'sweden', 'name' => 'Швеція',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 7, 'tanks' => ['Emil I', 'Emil 1951', 'Emil II', 'Kranvagn']],
                    ['class_id' => 'medium', 'start' => 4, 'tanks' => ['Strv m/42', 'Strv 74', 'Leo', 'UDES 14 Alt 5', 'UDES 16', 'Strv 81', 'UDES 15/16', 'BV-111']],
                    ['class_id' => 'td', 'start' => 2, 'tanks' => ['Pvlvv fm/42', 'Ikv 72', 'Sav m/43', 'Ikv 103', 'Ikv 65 Alt II', 'Ikv 90 Typ B', 'UDES 03', 'Strv 103-0', 'Strv 103B', 'Strv 107-12']],
                ],
            ],
            [
                'id' => 'poland', 'name' => 'Польща',
                'lines' => [
                    ['class_id' => 'heavy', 'start' => 6, 'tanks' => ['40TP Habicha', '45TP Habicha', '50TP Tyszkiewicza', '53TP Markowskiego', '60TP Lewandowskiego']],
                    ['class_id' => 'medium', 'start' => 3, 'tanks' => ['7TP', '10TP', '14TP', '25TP', 'CS-44', 'CS-53', 'CS-59', 'CS-63', 'CS-67 Szakal']],
                ],
            ],
            [
                'id' => 'italy', 'name' => 'Італія',
                'lines' => [
                    ['class_id' => 'medium', 'start' => 1, 'tanks' => ['Fiat 3000', 'L6/40', 'M14/41', 'M15/42', 'P.43', 'P.43 bis', 'P.43 ter', 'P.44 Pantera', 'Progetto 54', 'Progetto M40 mod. 65', 'CAV mod. 71']],
                    ['class_id' => 'td', 'start' => 3, 'tanks' => ['Semovente 47/32', 'Semovente 75/18', 'Semovente 75/34', 'Semovente 90/53', 'Semovente 105/25', 'SMV CC-56', 'SMV CC-64', 'SMV CC-67']],
                ],
            ],
        ];

        $classRowBase = ['heavy' => 1, 'medium' => 40, 'light' => 80, 'td' => 120, 'spg' => 160];

        return array_map(function (array $nation) use ($classRowBase): array {
            $nodes = [];
            $edges = [];
            $edgeKeys = [];
            $nodeIndex = [];
            $roots = [];

            $makeId = function (string $name, int $tier) use (&$nodeIndex): string {
                $key = mb_strtolower($name).'|'.$tier;
                if (! isset($nodeIndex[$key])) {
                    $slug = preg_replace('/[^a-z0-9]+/u', '-', mb_strtolower($name));
                    $slug = trim((string) $slug, '-');
                    $nodeIndex[$key] = 'n'.count($nodeIndex).'_'.($slug !== '' ? $slug : 'tank').'_'.$tier;
                }

                return $nodeIndex[$key];
            };

            $addNode = function (string $name, int $tier, string $classId, int $row, ?string $note = null) use (&$nodes, $makeId): string {
                $id = $makeId($name, $tier);
                if (! isset($nodes[$id])) {
                    $nodes[$id] = [
                        'id' => $id,
                        'name' => $name,
                        'tier' => $tier,
                        'class_id' => $classId,
                        'row' => $row,
                    ];
                    if ($note) {
                        $nodes[$id]['note'] = $note;
                    }
                }

                return $id;
            };

            $addEdge = function (string $from, string $to) use (&$edges, &$edgeKeys): void {
                if ($from === $to) {
                    return;
                }
                $key = $from.'>'.$to;
                if (isset($edgeKeys[$key])) {
                    return;
                }
                $edgeKeys[$key] = true;
                $edges[] = ['from' => $from, 'to' => $to];
            };

            $classLineSeen = [];
            foreach ($nation['lines'] as $line) {
                $cid = $line['class_id'];
                $classLineSeen[$cid] = ($classLineSeen[$cid] ?? 0) + 1;
                $row = ($classRowBase[$cid] ?? 200) + $classLineSeen[$cid] - 1;
                $prevId = null;

                foreach (array_values($line['tanks']) as $offset => $name) {
                    $tier = (int) $line['start'] + (int) $offset;
                    $note = ($offset === 0 && ! empty($line['note'])) ? $line['note'] : null;
                    $id = $addNode((string) $name, $tier, $cid, $row, $note);
                    if ($tier === 1) {
                        $roots[$cid][] = $id;
                        $roots['*'][] = $id;
                    }
                    if ($prevId !== null) {
                        $addEdge($prevId, $id);
                    }
                    $prevId = $id;
                }
            }

            // Ensure every branch that starts above tier 1 is connected to a tier 1 root.
            foreach ($nation['lines'] as $line) {
                if ((int) $line['start'] <= 1) {
                    continue;
                }
                $firstId = $makeId((string) $line['tanks'][0], (int) $line['start']);
                $hasIncoming = false;
                foreach ($edges as $edge) {
                    if ($edge['to'] === $firstId) {
                        $hasIncoming = true;
                        break;
                    }
                }
                if (! $hasIncoming) {
                    $root = $roots[$line['class_id']][0] ?? $roots['*'][0] ?? null;
                    if ($root !== null) {
                        $addEdge($root, $firstId);
                    }
                }
            }

            // A nation with no tier 1 line still needs a tier 1 entry point so
            // every visible branch formally grows out of the first tier.
            if (empty($roots['*'])) {
                $entry = $addNode('Вступ до гілки', 1, $nation['lines'][0]['class_id'] ?? 'medium', 1);
                $roots['*'][] = $entry;
                $roots[$nation['lines'][0]['class_id'] ?? 'medium'][] = $entry;
                foreach ($nation['lines'] as $line) {
                    $firstId = $makeId((string) $line['tanks'][0], (int) $line['start']);
                    $addEdge($entry, $firstId);
                }
            }

            $rowValues = array_values(array_unique(array_map(fn (array $n) => $n['row'], $nodes)));
            sort($rowValues);
            $rowMap = [];
            foreach ($rowValues as $i => $value) {
                $rowMap[$value] = $i + 1;
            }
            foreach ($nodes as &$node) {
                $node['row'] = $rowMap[$node['row']] ?? $node['row'];
            }
            unset($node);

            return [
                'id' => $nation['id'],
                'name' => $nation['name'],
                'nodes' => array_values($nodes),
                'edges' => array_values($edges),
                'rows' => max(1, count($rowMap)),
            ];
        }, $nations);
    }

    public static function platoonTips(): array
    {
        return [
            ['title' => 'Склад взводу', 'desc' => 'Оптимально: важкий для прориву, СТ для підтримки, ЛТ/СТ для засвіту.'],
            ['title' => 'Комунікація', 'desc' => 'Позначай цілі, фокусуй вогонь, узгоджуй ротації до початку бою.'],
            ['title' => 'Синергія техніки', 'desc' => 'Уникай 3 однакових класів без плану. Балансуй броню, огляд і мобільність.'],
        ];
    }
}
