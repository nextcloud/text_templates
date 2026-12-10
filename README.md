# Text templates in Nextcloud

This app adds a smart picker provider to get text templates when using Text, Collectives, Talk, Mail
or any place where the link picker is integrated.

## 🔧 Configuration

### Admin settings

Nextcloud admins can define text template that will be available for all users.
There is a "Text template" sub section in the "Basic settings" admin settings section.

### Personal settings

Users can define their own text templates in the "Additional settings" personal settings
section.

## Audit log

With the Auditing / Logging app (`admin_audit`) enabled, these actions are written to the audit log:

| Operation | Logged when |
| --- | --- |
| `text_templates.admin_template.created` | An admin creates a text template for all users (the template id is logged, not its name or content) |
| `text_templates.admin_template.updated` | An admin changes a text template for all users |
| `text_templates.admin_template.deleted` | An admin deletes a text template for all users |
