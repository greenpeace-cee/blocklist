<?php

namespace Civi\Blocklist\Test;

use Civi\Test;
use Civi\Test\HeadlessInterface;
use Civi\Test\TransactionalInterface;
use PHPUnit\Framework\TestCase;

/**
 * Base class for headless blocklist tests.
 *
 * @group headless
 */
abstract class BlocklistTestCase extends TestCase implements HeadlessInterface, TransactionalInterface {

  /**
   * Messages of E_USER_DEPRECATED errors, see collectDeprecations()
   *
   * @var string[]|null
   */
  protected ?array $deprecations = NULL;

  public function setUpHeadless() {
    return Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

  protected function tearDown(): void {
    if ($this->deprecations !== NULL) {
      restore_error_handler();
      $this->deprecations = NULL;
    }
    parent::tearDown();
  }

  /**
   * Collect deprecation warnings in $this->deprecations until the end of the
   * test, instead of failing on them.
   */
  protected function collectDeprecations(): void {
    if ($this->deprecations !== NULL) {
      return;
    }
    $this->deprecations = [];
    $previous = set_error_handler(function ($errno, $errstr, ...$args) use (&$previous) {
      if ($errno === E_USER_DEPRECATED) {
        $this->deprecations[] = $errstr;
        return TRUE;
      }
      return $previous ? $previous($errno, $errstr, ...$args) : FALSE;
    });
  }

}
