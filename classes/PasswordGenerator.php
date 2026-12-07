<?php

/**
 * Slaptažodžių generatorius.
 * Nurodomas ilgis ir kiekvienos simbolių grupės kiekis vienetais arba procentais.
 * Jei grupių suma mažesnė už ilgį, likę simboliai parenkami iš visų grupių.
 */
class PasswordGenerator
{
    public const LOWER   = 'abcdefghijklmnopqrstuvwxyz';
    public const UPPER   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    public const NUMBERS = '0123456789';
    public const SPECIAL = '!@#$%^&*()-_=+[]{}.,;:?';

    public const MODE_UNITS   = 'units';
    public const MODE_PERCENT = 'percent';

    private int $length;
    private int $lowercase;
    private int $uppercase;
    private int $numbers;
    private int $specials;

    public function __construct(int $length = 12, int $lowercase = 4, int $uppercase = 3, int $numbers = 3, int $specials = 2, string $mode = self::MODE_UNITS)
    {
        if ($length < 4 || $length > 128) {
            throw new InvalidArgumentException('Slaptažodžio ilgis turi būti nuo 4 iki 128.');
        }
        if ($mode === self::MODE_PERCENT) {
            [$lowercase, $uppercase, $numbers, $specials] = $this->percentToUnits($length, [$lowercase, $uppercase, $numbers, $specials]);
        }
        foreach ([$lowercase, $uppercase, $numbers, $specials] as $v) {
            if ($v < 0) throw new InvalidArgumentException('Kiekiai negali būti neigiami.');
        }
        if ($lowercase + $uppercase + $numbers + $specials > $length) {
            throw new InvalidArgumentException('Simbolių grupių suma viršija slaptažodžio ilgį.');
        }
        $this->length = $length;
        $this->lowercase = $lowercase;
        $this->uppercase = $uppercase;
        $this->numbers = $numbers;
        $this->specials = $specials;
    }

    /** Procentus paverčia vienetais (suapvalinant, kad suma neviršytų ilgio) */
    private function percentToUnits(int $length, array $percents): array
    {
        if (array_sum($percents) > 100) {
            throw new InvalidArgumentException('Procentų suma negali viršyti 100.');
        }
        return array_map(fn($p) => (int)floor($length * $p / 100), $percents);
    }

    public function generate(): string
    {
        $chars = [];
        $chars = array_merge($chars, $this->pick(self::LOWER, $this->lowercase));
        $chars = array_merge($chars, $this->pick(self::UPPER, $this->uppercase));
        $chars = array_merge($chars, $this->pick(self::NUMBERS, $this->numbers));
        $chars = array_merge($chars, $this->pick(self::SPECIAL, $this->specials));
        $rest = $this->length - count($chars);
        $chars = array_merge($chars, $this->pick(self::LOWER . self::UPPER . self::NUMBERS . self::SPECIAL, $rest));
        return implode('', $this->shuffle($chars));
    }

    private function pick(string $set, int $count): array
    {
        $out = [];
        $max = strlen($set) - 1;
        for ($i = 0; $i < $count; $i++) {
            $out[] = $set[random_int(0, $max)];
        }
        return $out;
    }

    /** Fisher–Yates maišymas su kriptografiškai saugiu random_int() */
    private function shuffle(array $a): array
    {
        for ($i = count($a) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$a[$i], $a[$j]] = [$a[$j], $a[$i]];
        }
        return $a;
    }
}
