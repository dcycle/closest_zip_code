<?php

namespace Drupal\Tests\closest_zip_code\Unit\ClosestZipCode;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\closest_zip_code\ClosestZipCode\Location;

/**
 * Test Location.
 *
 * @group closest_zip_code
 */
#[Group('closest_zip_code')]
class LocationTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(Location::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
