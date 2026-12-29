<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;

class EditionPdf
{
    public static function build(Book $book, Order $order, ?User $user): string
    {
        $name = $user?->name ?? 'a member';
        $date = $order->payment?->paid_at?->format('j M Y') ?? now()->format('j M Y');
        $licence = (string) ($order->payment?->id ?? 0);

        $ops = [
            '0.9 w', '0.42 0.36 0.28 RG',
            '72 54 m 540 54 l 540 738 l 72 738 l 72 54 l S',
            self::centered('E-BOOK - DIGITAL EDITION', 'F1', 9, 700),
            self::centered($book->title, 'F2', 20, 660),
            self::centered('by '.$book->author, 'F1', 11, 636),
            '0.7 w', '0.42 0.36 0.28 RG', '150 618 m 462 618 l S',
        ];

        $paras = [
            "Thank you for purchasing {$book->title} by {$book->author}.",
            "This is your personal digital copy, available any time from My Library.",
            "Single-reader licence. This file is for your personal use only and may not be resold or redistributed.",
        ];

        $y = 580;
        foreach ($paras as $para) {
            foreach (self::wrap(self::ascii($para)) as $line) {
                $ops[] = self::left($line, 'F1', 10.5, 110, $y);
                $y -= 15.5;
            }
            $y -= 8;
        }
        $ops[] = self::centered("Licensed to {$name} - {$date} - licence {$licence}", 'F1', 8, 70);

        $content = implode("\n", $ops);

        $objs = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>',
            '<< /Length '.(strlen($content) + 1).">>\nstream\n".$content."\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Times-Roman >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Times-Bold >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objs as $i => $body) {
            $offsets[$i + 1] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$body."\nendobj\n";
        }
        $xref = strlen($pdf);
        $count = count($objs) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        foreach ($offsets as $off) {
            $pdf .= str_pad((string) $off, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    private static function centered(string $text, string $font, float $size, float $y): string
    {
        $text = self::ascii($text);
        $x = max(60, 306 - (strlen($text) * $size * 0.5) / 2);

        return sprintf('BT /%s %.1f Tf %.1f %.1f Td (%s) Tj ET', $font, $size, $x, $y, self::escape($text));
    }

    private static function left(string $text, string $font, float $size, float $x, float $y): string
    {
        return sprintf('BT /%s %.1f Tf %.1f %.1f Td (%s) Tj ET', $font, $size, $x, $y, self::escape($text));
    }

    private static function wrap(string $text, int $max = 76): array
    {
        $out = [];
        $line = '';
        foreach (explode(' ', $text) as $word) {
            if (strlen(trim($line.' '.$word)) > $max) {
                $out[] = trim($line);
                $line = $word;
            } else {
                $line = $line === '' ? $word : $line.' '.$word;
            }
        }
        if (trim($line) !== '') {
            $out[] = trim($line);
        }

        return $out;
    }

    private static function ascii(string $s): string
    {
        $s = strtr($s, ['’' => "'", '‘' => "'", '“' => '"', '”' => '"', '—' => '-', '–' => '-', '…' => '...']);

        return preg_replace('/[^\x20-\x7E]/', '', $s) ?? '';
    }

    private static function escape(string $s): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $s);
    }
}