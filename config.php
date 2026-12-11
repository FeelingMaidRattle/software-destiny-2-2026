<?php
declare(strict_types=1);

final class Cfg_Software
{
    public const BUILD = 'qr7d-118f52';
    private const SCORES = ["core" => 3, "utils" => 5, "misc" => 9];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// std6-e48c
# 88vfsn
