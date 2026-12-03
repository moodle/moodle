# auth_ldap Upgrade notes

## 6.0dev

### Changed

- LDAP user passwords are no longer cached in the Moodle database by default, and the "Prevent password caching" (preventpassindb) setting has been removed from the admin interface. New sites default to no caching. Existing sites keep their current value. To change it, set `$CFG->forced_plugin_settings = ["auth_ldap" => ["preventpassindb" => 1]];` in config.php (use 0 to allow caching), or use `admin/cli/cfg.php --component=auth_ldap --name=preventpassindb --set=1`.

  For more information see [MDL-84949](https://tracker.moodle.org/browse/MDL-84949)

## 5.2

### Removed

- - The following methods have been removed from `auth/ldap/lib.php`:
    - `\auth_plugin_ldap::auth_plugin_ldap()`
    - `\auth_plugin_ldap::iscreator()`
  - The `public/auth/ldap/cli/sync_users.php` file has been removed.

  For more information see [MDL-87426](https://tracker.moodle.org/browse/MDL-87426)
