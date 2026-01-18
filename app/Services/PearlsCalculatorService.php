<?php

namespace App\Services;

class PearlsCalculatorService
{
  public function hitung(array $formula, array $data)
  {
    $penyebut = $this->resolve($formula['penyebut'], $data);

    if ($penyebut == 0) {
      return 0; // atau throw exception
    }
    // dd($data);
    // dd($this->resolve($formula['pembilang'], $data));
    $hasil = $this->resolve($formula['pembilang'], $data) / $penyebut;

    return $hasil * 100; // Hasil akhir dikalikan 100
  }

  // protected function resolve($node, $data)
  // {
  //   // Ambil akun
  //   if (isset($node['akun'])) {
  //     return $data[$node['akun']] ?? 0;
  //   }

  //   // Persentase / konstanta
  //   if (isset($node['persen'])) {
  //     return $node['persen'];
  //   }

  //   // Operasi matematika (rekursif)
  //   $values = array_map(
  //     fn($n) => $this->resolve($n, $data),
  //     $node['nilai'] ?? []
  //   );

  //   return match ($node['operator'] ?? null) {
  //     '+' => array_sum($values),
  //     '-' => $values[0] - ($values[1] ?? 0),
  //     '*' => array_product($values),
  //     '/' => ($values[1] ?? 0) == 0 ? 0 : $values[0] / $values[1],
  //     default => 0
  //   };
  // }

  public function resolve($node, $data)
  {
    if (isset($node['akun'])) {
      return $data[$node['akun']] ?? 0;
    }

    if (isset($node['persen'])) {
      return $node['persen'];
    }

    $values = array_map(
      fn($n) => $this->resolve($n, $data),
      $node['nilai'] ?? []
    );

    return match ($node['operator'] ?? null) {
      '+' => array_sum($values),
      '-' => count($values) > 1 ? array_shift($values) - array_sum($values) : ($values[0] ?? 0),
      '*' => array_product($values),
      '/' => ($values[1] ?? 0) == 0 ? 0 : $values[0] / $values[1],
      default => 0
    };
  }
}
