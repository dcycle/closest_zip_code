<?php

namespace Drupal\Tests\closest_zip_code\Unit\traits;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\closest_zip_code\traits\CommonUtilities;

/**
 *
 */
class DummyClassUsesCommonUtilities {
  use CommonUtilities;

}

/**
 * Test CommonUtilities.
 *
 * @group closest_zip_code
 */
#[Group('closest_zip_code')]
class CommonUtilitiesTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = new DummyClassUsesCommonUtilities();

    $this->assertTrue(is_object($object));
  }

}
