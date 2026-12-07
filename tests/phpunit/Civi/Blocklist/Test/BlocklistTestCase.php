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

  public function setUpHeadless() {
    return Test::headless()
      ->installMe(__DIR__)
      ->apply();
  }

}
