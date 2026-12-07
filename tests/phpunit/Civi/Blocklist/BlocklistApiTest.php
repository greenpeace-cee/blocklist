<?php

namespace Civi\Blocklist;

use Civi\Api4\Blocklist;
use Civi\Blocklist\Test\BlocklistTestCase;

/**
 * @group headless
 */
class BlocklistApiTest extends BlocklistTestCase {

  /**
   * API3 create takes option names as strings, and SQL finds the record by
   * option group and option name.
   */
  public function testApi3CreateWithOptionNames(): void {
    $this->collectDeprecations();
    $result = civicrm_api3('Blocklist', 'create', [
      'property_type_id' => 'email',
      'property_value' => 'spammer@example.org',
      'block_reason_id' => 'spam',
      'note' => 'Reported as spam twice',
    ]);

    $dao = \CRM_Core_DAO::executeQuery("
      SELECT blck.id, blck.note
      FROM civicrm_blocklist blck
      WHERE blck.property_type_id = (
          SELECT ov.value FROM civicrm_option_value ov
          JOIN civicrm_option_group og ON og.id = ov.option_group_id
          WHERE og.name = 'blocklist_property_type' AND ov.name = 'email'
        )
        AND blck.property_value = 'spammer@example.org'
        AND blck.block_reason_id = (
          SELECT ov.value FROM civicrm_option_value ov
          JOIN civicrm_option_group og ON og.id = ov.option_group_id
          WHERE og.name = 'blocklist_block_reason' AND ov.name = 'spam'
        )
    ");
    $this->assertSame(1, $dao->N);
    $dao->fetch();
    $this->assertEquals($result['id'], $dao->id);
    $this->assertSame('Reported as spam twice', $dao->note);
    $this->assertSame(['API3 Blocklist.create is deprecated, use API4 Blocklist.create.'], $this->deprecationMessages());
  }

  public function testApi3GetAndDelete(): void {
    $id = Blocklist::create(FALSE)
      ->setValues([
        'property_type_id:name' => 'phone',
        'property_value' => '+43 1 234567',
        'block_reason_id:name' => 'manual',
      ])
      ->execute()
      ->single()['id'];

    $this->collectDeprecations();
    $result = civicrm_api3('Blocklist', 'get', ['property_value' => '+43 1 234567']);
    $this->assertSame(1, $result['count']);
    $this->assertEquals(2, $result['values'][$id]['property_type_id']);
    $this->assertEquals(2, $result['values'][$id]['block_reason_id']);

    civicrm_api3('Blocklist', 'delete', ['id' => $id]);
    $this->assertCount(0, Blocklist::get(FALSE)->addWhere('id', '=', $id)->execute());
    $this->assertSame([
      'API3 Blocklist.get is deprecated, use API4 Blocklist.get.',
      'API3 Blocklist.delete is deprecated, use API4 Blocklist.delete.',
    ], $this->deprecationMessages());
  }

  /**
   * Collected deprecation messages without the caller core appends
   */
  private function deprecationMessages(): array {
    return array_map(fn($message) => strstr($message, ' Caller:', TRUE), $this->deprecations);
  }

}
