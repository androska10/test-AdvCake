<?php


function reverseWord(string $input): string
{
    $result = [];

    $i = 0;
    $len = mb_strlen($input, 'UTF-8');

    while ($i < $len) {
        $char = mb_substr($input, $i, 1, 'UTF-8');

        if (preg_match('/\p{L}/u', $char)) {
            $wordChars = [];
            $wordCases = []; 

            while ($i < $len) {
                $c = mb_substr($input, $i, 1, 'UTF-8');
                if (!preg_match('/\p{L}/u', $c)) {
                    break;
                }

                $wordChars[] = $c;
                $wordCases[] = isUpperCase($c);
                $i++;
            }

            $reversedChars = array_reverse($wordChars);

            $finalWord = [];
            foreach ($reversedChars as $idx => $ch) {
                if ($wordCases[$idx]) {
                    $finalWord[] = mb_strtoupper($ch, 'UTF-8');
                } else {
                    $finalWord[] = mb_strtolower($ch, 'UTF-8');
                }
            }

            $result = array_merge($result, $finalWord);
        } else {
            $result[] = $char;
            $i++;
        }
    }

    return implode('', $result);
}

function isUpperCase(string $char): bool
{
    $upper = mb_strtoupper($char, 'UTF-8');
    $lower = mb_strtolower($char, 'UTF-8');

    return $upper === $char && $lower !== $char;
}
