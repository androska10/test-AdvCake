<?php
include_once __DIR__ . '/reverseWord.php';

function runTests(): void
{
    $testCases = [
        // Базовые английские слова
        ['Cat', 'Tac'],
        ['houSe', 'esuOh'],
        ['elEpHant', 'tnAhPele'],
        ['a', 'a'],
        ['AB', 'BA'],
        ['Ab', 'Ba'],
        ['aB', 'bA'],

        // Русские слова
        ['Мышь', 'Ьшым'],
        ['домИК', 'кимОД'],
        ['Зима', 'Амиз'],
        ['Ёжик', 'Кижё'],

        // Пунктуация
        ['cat,', 'tac,'],
        ['cat.', 'tac.'],
        ['cat!', 'tac!'],
        ['cat?', 'tac?'],
        ['cat:', 'tac:'],
        ['(cat)', '(tac)'],
        ['"cat"', '"tac"'],
        ["'cat'", "'tac'"],
        ['cat123', 'tac123'],
        ['123cat', '123tac'],

        // Несколько слов
        ['is cold now', 'si dloc won'],
        ['Hello, World!', 'Olleh, Dlrow!'],
        ["is 'cold' now", "si 'dloc' won"],
        ['one-two', 'eno-owt'],
        ['third-part', 'driht-trap'],
        ["can`t", "nac`t"],
        ["mother-in-law", "rehtom-ni-wal"],

        // Кавычки разного типа
        ['это «Так» "просто"', 'отэ «Кат» "отсорп"'],
        ["It’s “nice”", "Ti’s “ecin”"],

        // Смешанные языки
        ['ПриветHello', 'OllehтЕвирп'],
        ['Café naïve', 'Éfac evïan'],

        // Граничные случаи
        ['', ''],
        [' ', ' '],
        [',', ','],
        ['123', '123'],
        ['!@#$', '!@#$'],
        ['A', 'A'],
        ['a', 'a'],
        ['A1B', 'A1B'],
        ["Don't stop!", "Nod't pots!"],

        // Сложный пример
        ['Hello, World! How are you?', 'Olleh, Dlrow! Woh era uoy?'],
    ];

    $passed = 0;
    $total = count($testCases);

    foreach ($testCases as $index => [$input, $expected]) {
        $output = reverseWord($input);
        if ($output === $expected) {
            echo "* Test #" . ($index + 1) . " OK: '$input' → '$output'\n";
            $passed++;
        } else {
            echo "! Test #" . ($index + 1) . " FAIL:\n";
            echo "   Input:    '$input'\n";
            echo "   Expected: '$expected'\n";
            echo "   Got:      '$output'\n\n";
        }
    }

    echo "\n---\n";
    echo "Total: $total | Passed: $passed | Failed: " . ($total - $passed) . "\n";

    if ($passed === $total) {
        echo "All tests passed!\n";
    } else {
        exit(1);
    }
}

runTests();