<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/BurmeseBrailleMuthit.php';

use JiJiHoHoCoCo\BurmeseBrailleMuthitConverter\BurmeseBrailleMuthit;

$assertEqual = static function ($actual, $expected, string $message = ''): void {
    if ($actual !== $expected) {
        throw new RuntimeException(
            $message .
            "\nExpected: " . var_export($expected, true) .
            "\nActual: " . var_export($actual, true)
        );
    }
};

$assertThrows = static function (
    callable $callback,
    string $expectedException,
    ?string $expectedMessage = null
): void {
    try {
        $callback();
    } catch (Throwable $exception) {
        if (!($exception instanceof $expectedException)) {
            throw new RuntimeException(
                'Expected ' . $expectedException .
                ', got ' . get_class($exception),
                0,
                $exception
            );
        }

        if (
            $expectedMessage !== null &&
            strpos($exception->getMessage(), $expectedMessage) === false
        ) {
            throw new RuntimeException(
                'Expected exception message to contain: ' . $expectedMessage
            );
        }

        return;
    }

    throw new RuntimeException(
        'Expected exception ' . $expectedException . ' was not thrown.'
    );
};

$legacyCases = [
    [
        'ပွင့် ဖူး ကြ ချိန် အ မှန် ၊ ဝ ဿန္တ လေ ချို ဖျန်း ။',
        '⠏⠜⠌⠄⠂ ⠘⠥⠆ ⠅⠢ ⠨⠔⠊⠝⠄ ⠣ ⠍⠭⠝⠄ ⠒ ⠺ ⠰⠹⠝⠤⠞ ⠱⠇ ⠨⠔⠊⠑ ⠘⠔⠝⠄⠆ ⠲'
    ],
    [
        '၁၉၂၀ ပြည့် ကျောင်း သား သ ပိတ် ကြီး တွင် ဦး ဖိုး ကျား သည် ထင် ရှား သော ခေါင်း ‌ဆောင် တစ် ဦး ဖြစ် သည် ။',
        '⠼⠁⠊⠃⠚ ⠏⠢⠷⠄⠂ ⠱⠅⠔⠁⠌⠄⠆ ⠹⠁⠆ ⠹ ⠏⠊⠞⠄ ⠅⠢⠪⠆ ⠞⠜⠌⠄ ⠰⠑⠪⠆ ⠘⠊⠑⠆ ⠅⠔⠁⠆ ⠹⠷⠄ ⠚⠌⠄ ⠗⠭⠁⠆ ⠱⠹⠁ ⠱⠨⠰⠁⠌⠄⠆  ⠱⠖⠁⠌⠄ ⠞⠎⠄ ⠰⠑⠪⠆ ⠘⠢⠎⠄ ⠹⠷⠄ ⠲'
    ],
    ['၁၉၂၀?', '⠼⠁⠊⠃⠚⠦'],
    ['(အမြွှာ) [ကြွေ]?', '⠶⠣⠍⠢⠜⠭⠁⠶ ⠠⠶⠱⠅⠢⠜⠶⠄⠦'],
    ['အမြွှာ', '⠣⠍⠢⠜⠭⠁'],
    ['ကြွေ', '⠱⠅⠢⠜'],
    ['ရွှေမြန်မာများရွှေ့ပြောင်းကြခြင်း', '⠱⠗⠜⠭⠍⠢⠝⠄⠍⠁⠍⠔⠁⠆⠱⠗⠜⠭⠂⠱⠏⠢⠁⠌⠄⠆⠅⠢⠨⠢⠌⠄⠆']
];

foreach ($legacyCases as [$input, $expected]) {
    $assertEqual(
        BurmeseBrailleMuthit::convertBurmeseToBraille($input),
        $expected,
        "Legacy output changed for: {$input}"
    );
}

// Parentheses
$assertEqual(BurmeseBrailleMuthit::convertBurmeseToBraille('('), '⠶');
$assertEqual(BurmeseBrailleMuthit::convertBurmeseToBraille(')'), '⠶');
$assertEqual(BurmeseBrailleMuthit::convertBurmeseToBraille('()'), '⠶⠶');

// Unknown character policies
$assertEqual(
    BurmeseBrailleMuthit::convertBurmeseToBraille('က🙂ခ'),
    '⠅ ⠨'
);

$assertEqual(
    BurmeseBrailleMuthit::convertBurmeseToBraille(
        'က🙂ခ',
        ['unknown' => 'preserve']
    ),
    '⠅🙂⠨'
);

$assertThrows(
    static function (): void {
        BurmeseBrailleMuthit::convertBurmeseToBraille(
            'က🙂ခ',
            ['unknown' => 'error']
        );
    },
    RangeException::class,
    'Unsupported character U+1F642'
);

// Preserve newline
$assertEqual(
    BurmeseBrailleMuthit::convertBurmeseToBraille(
        "က\nခ",
        ['unknown' => 'preserve']
    ),
    "⠅\n⠨"
);

// Invalid arguments
$assertThrows(
    static function (): void {
        BurmeseBrailleMuthit::convertBurmeseToBraille(123);
    },
    TypeError::class
);

$assertThrows(
    static function (): void {
        BurmeseBrailleMuthit::convertBurmeseToBraille('က', null);
    },
    TypeError::class
);

// Invalid options
$assertThrows(
    static function (): void {
        BurmeseBrailleMuthit::convertBurmeseToBraille(
            'က',
            ['unknown' => 'ignore']
        );
    },
    InvalidArgumentException::class,
    'space'
);

echo 'All ' . (count($legacyCases) + 10) . " tests passed.\n";
