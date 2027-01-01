# Burmese Braille Muthit Converter for PHP

This library converts Burmese Unicode text into Burmese Braille Muthit characters using PHP.

It is designed to convert Burmese text from digital sources, such as websites, into Burmese Braille Muthit. This library was developed based on the research presented in [this paper](https://www.researchgate.net/publication/393687442_Myanmar_Text_Burmese_and_Braille_Mu-Thit_Machine_Translation_Applying_IBM_Model_1_and_2).

**Note:** Currently, this library supports Unicode input only.

## Installation

Install the library via Composer:

```bash
composer require jijihohococo/burmese-braille-muthit-converter
```

## Usage

Use `BurmeseBrailleMuthit::convertBurmeseToBraille()` to convert Burmese Unicode text into Burmese Braille Muthit.

```php
use JiJiHoHoCoCo\BurmeseBrailleMuthitConverter\BurmeseBrailleMuthit;

$result = BurmeseBrailleMuthit::convertBurmeseToBraille(
    'ပွင့် ဖူး ကြ ချိန် အ မှန် ၊ ဝ ဿန္တ လေ ချို ဖျန်း ။'
);

echo $result;
```

**Output:**

```text
⠏⠜⠌⠄⠂ ⠘⠥⠆ ⠅⠢ ⠨⠔⠊⠝⠄ ⠣ ⠍⠭⠝⠄ ⠒ ⠺ ⠰⠹⠝⠤⠞ ⠱⠇⠨⠔⠊⠑ ⠘⠔⠝⠄⠆ ⠲
```

## Options

The `convertBurmeseToBraille()` method accepts an optional second argument to control how unsupported characters are handled.

### `unknown`

| Value | Description |
| --- | --- |
| `space` | Replaces unsupported characters with a space. This is the default behavior. |
| `preserve` | Keeps unsupported characters unchanged. |
| `error` | Throws a `RangeException` when an unsupported character is encountered. |

**Examples:**

**1. Default behavior (`space`)**

```php
echo BurmeseBrailleMuthit::convertBurmeseToBraille('က🙂ခ');
```

Output:

```text
⠅ ⠨
```

**2. Preserve unsupported characters**

```php
echo BurmeseBrailleMuthit::convertBurmeseToBraille(
    'က🙂ခ',
    ['unknown' => 'preserve']
);
```

Output:

```text
⠅🙂⠨
```

**3. Throw an exception for unsupported characters**

```php
echo BurmeseBrailleMuthit::convertBurmeseToBraille(
    'က🙂ခ',
    ['unknown' => 'error']
);
```

This throws a `RangeException` for the unsupported character.

An `InvalidArgumentException` is thrown if an unsupported value is provided for the `unknown` option.

## License

This package is open-source software licensed under the [MIT License](LICENSE.md).

## References

- [Burmese Braille Muthit research paper](https://www.researchgate.net/publication/393687442_Myanmar_Text_Burmese_and_Braille_Mu-Thit_Machine_Translation_Applying_IBM_Model_1_and_2)
- [Burmese Braille](https://en.wikipedia.org/wiki/Burmese_Braille)
- [The Braille Alphabet](https://www.pharmabraille.com/pharmaceutical-braille/the-braille-alphabet/)