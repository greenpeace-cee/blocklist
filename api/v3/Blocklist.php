<?php

/**
 * Blocklist.create API.
 *
 * @param array $params
 *
 * @return array
 *   API result descriptor
 *
 * @throws CRM_Core_Exception
 * @deprecated
 *   Use API4 Blocklist.
 */
function civicrm_api3_blocklist_create($params) {
  CRM_Core_Error::deprecatedWarning('API3 Blocklist.create is deprecated, use API4 Blocklist.create.');
  return _civicrm_api3_basic_create(_civicrm_api3_get_BAO(__FUNCTION__), $params, 'Blocklist');
}

/**
 * Blocklist.delete API.
 *
 * @param array $params
 *
 * @return array
 *   API result descriptor
 *
 * @throws CRM_Core_Exception
 * @deprecated
 *   Use API4 Blocklist.
 */
function civicrm_api3_blocklist_delete($params) {
  CRM_Core_Error::deprecatedWarning('API3 Blocklist.delete is deprecated, use API4 Blocklist.delete.');
  return _civicrm_api3_basic_delete(_civicrm_api3_get_BAO(__FUNCTION__), $params);
}

/**
 * Blocklist.get API.
 *
 * @param array $params
 *
 * @return array
 *   API result descriptor
 *
 * @throws CRM_Core_Exception
 * @deprecated
 *   Use API4 Blocklist.
 */
function civicrm_api3_blocklist_get($params) {
  CRM_Core_Error::deprecatedWarning('API3 Blocklist.get is deprecated, use API4 Blocklist.get.');
  return _civicrm_api3_basic_get(_civicrm_api3_get_BAO(__FUNCTION__), $params, TRUE, 'Blocklist');
}
