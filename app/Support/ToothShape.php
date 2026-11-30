<?php

namespace App\Support;

class ToothShape
{
    public static function path(float $w, float $h): string
    {
        $nw = $w * 0.3;
        $r = 5;
        $f = fn (float $n) => round($n, 1);

        return sprintf(
            'M%s 0 C%s %s %s %s %s %s Q%s %s %s %s H%s Q%s %s %s %s C%s %s %s %s %s 0 Z',
            $f(-$nw), $f(-$nw), $f(-$h * 0.3), $f(-$w / 2), $f(-$h * 0.45), $f(-$w / 2), $f(-$h * 0.78),
            $f(-$w / 2), $f(-$h), $f(-$w / 2 + $r), $f(-$h), $f($w / 2 - $r),
            $f($w / 2), $f(-$h), $f($w / 2), $f(-$h * 0.78),
            $f($w / 2), $f(-$h * 0.45), $f($nw), $f(-$h * 0.3), $f($nw),
        );
    }
}
