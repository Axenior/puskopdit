<?php

namespace App\Services;

class FormulaService
{
  protected static array $operatorMap = [
    '+' => '+',
    '-' => '-',
    '*' => '×',
    '/' => '/',
  ];

  public static function toTokens(?array $node, array &$tokens = []): array
  {
    // akun
    if ($node === null) {
      return $tokens;
    }

    if (isset($node['akun'])) {
      $tokens[] = [
        'type' => 'akun',
        'value' => $node['akun'],
      ];
      return $tokens;
    }

    // angka / persen
    if (isset($node['persen'])) {
      $tokens[] = [
        'type' => 'number',
        'value' => $node['persen'],
      ];
      return $tokens;
    }

    // operator
    if (isset($node['operator'], $node['nilai'])) {
      $tokens[] = ['type' => 'group_start'];

      foreach ($node['nilai'] as $i => $child) {
        self::toTokens($child, $tokens);

        if ($i < count($node['nilai']) - 1) {
          $tokens[] = [
            'type' => 'operator',
            'value' => self::$operatorMap[$node['operator']] ?? $node['operator'],
          ];
        }
      }

      $tokens[] = ['type' => 'group_end'];
    }

    return $tokens;
  }
}
