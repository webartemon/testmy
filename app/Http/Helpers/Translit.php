<?php
function slug(string $text): string
{
    $text = mb_strtolower($text);

    $replace = [
        'а'=>'a','б'=>'b','в'=>'v','г'=>'g','ґ'=>'g','д'=>'d','е'=>'e','ё'=>'e','є'=>'e','ж'=>'zh','з'=>'z',
        'и'=>'i','і'=>'i','ї'=>'i','й'=>'i','к'=>'k','л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p',
        'р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'shch',
        'ы'=>'y','э'=>'e','ю'=>'yu','я'=>'ya','ъ'=>'','ь'=>'',
    ];

    $text = strtr($text, $replace);

    $text = preg_replace('/[^a-z0-9]+/u', '-', $text);

    $text = trim($text, '-');

    return $text;
}
