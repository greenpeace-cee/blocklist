<?php
use CRM_Blocklist_ExtensionUtil as E;

return [
  'name' => 'Blocklist',
  'table' => 'civicrm_blocklist',
  'class' => 'CRM_Blocklist_DAO_Blocklist',
  'getInfo' => fn() => [
    'title' => E::ts('Blocklist'),
    'title_plural' => E::ts('Blocklists'),
    'description' => '',
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique Blocklist ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'property_type_id' => [
      'title' => E::ts('Property Type'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Select',
      'required' => TRUE,
      'description' => E::ts('ID of property type'),
      'pseudoconstant' => [
        'option_group_name' => 'blocklist_property_type',
      ],
    ],
    'property_value' => [
      'title' => E::ts('Property Value'),
      'sql_type' => 'varchar(512)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('Value of the property'),
    ],
    'block_reason_id' => [
      'title' => E::ts('Block Reason'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Select',
      'required' => TRUE,
      'description' => E::ts('ID of block reason'),
      'pseudoconstant' => [
        'option_group_name' => 'blocklist_block_reason',
      ],
    ],
    'note' => [
      'title' => E::ts('Note'),
      'sql_type' => 'text',
      'input_type' => 'Text',
      'description' => E::ts('Note'),
    ],
    'created_date' => [
      'title' => E::ts('Created Date'),
      'sql_type' => 'timestamp',
      'input_type' => NULL,
      'required' => TRUE,
      'readonly' => TRUE,
      'default' => 'CURRENT_TIMESTAMP',
    ],
    'modified_date' => [
      'title' => E::ts('Modified Date'),
      'sql_type' => 'timestamp',
      'input_type' => NULL,
      'required' => TRUE,
      'readonly' => TRUE,
      'default' => 'CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
    ],
  ],
];
