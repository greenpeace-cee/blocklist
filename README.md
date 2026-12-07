# blocklist

[![Run unit tests](https://github.com/greenpeace-cee/blocklist/actions/workflows/unit-tests.yml/badge.svg)](https://github.com/greenpeace-cee/blocklist/actions/workflows/unit-tests.yml)

Manage blocklists of various types in CiviCRM.

The extension is licensed under [AGPL-3.0](LICENSE.txt).

## Requirements

* PHP 8.5+
* CiviCRM 6.21+

## Installation (Web UI)

Learn more about installing CiviCRM extensions in the [CiviCRM Sysadmin Guide](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/).

## Installation (CLI, Zip)

Sysadmins and developers may download the `.zip` file for this extension and
install it with the command-line tool [cv](https://github.com/civicrm/cv).

```bash
cd <extension-dir>
cv dl blocklist@https://github.com/greenpeace-cee/blocklist/archive/main.zip
```

## Installation (CLI, Git)

Sysadmins and developers may clone the [Git](https://en.wikipedia.org/wiki/Git) repo for this extension and
install it with the command-line tool [cv](https://github.com/civicrm/cv).

```bash
git clone https://github.com/greenpeace-cee/blocklist.git
cv en blocklist
```

## Entities

* `Blocklist`: a blocked value (`property_value`) with its property type, block
  reason and an optional note
* Option group `blocklist_property_type`: `email`, `phone`, `contact_id`,
  `ip_address` (CIDR)
* Option group `blocklist_block_reason`: `spam`, `manual`, `junk`

Blocklist records can be managed through API4.

## Development

Run the tests in a buildkit/civibuild environment:

```bash
CIVICRM_UF=UnitTests phpunit9
```
