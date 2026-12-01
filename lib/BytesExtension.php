<?php

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Adds a `format_bytes` filter that prints a file size the way `ls -h` does,
 * such as "512 B", "12.3 kB" or "4.0 GB", using 1024-byte units.
 *
 * Replaces the pnz/twig-extension-number package, which provided the same
 * filter for Twig 1.
 */
class BytesExtension extends AbstractExtension {

  public function getFilters(): array {
    return [
      new TwigFilter('format_bytes', [$this, 'formatBytes']),
    ];
  }

  public function formatBytes(int|float|string|null $bytes): string {
    if (!is_numeric($bytes)) {
      return '';
    }
    $bytes = (float) $bytes;
    if ($bytes < 1024) {
      return ((int) $bytes).' B';
    }
    $prefixes = 'kMGTPE';
    $exp = min((int) (log($bytes) / log(1024)), strlen($prefixes));
    return sprintf('%.1f %sB', $bytes / (1024 ** $exp), $prefixes[$exp - 1]);
  }

}
