# Atriomail WHMCS Module

Professional email hosting module for WHMCS that integrates with the Atriomail email management system.

## Features

- **Domain Management**: Create, manage, and delete email domains
- **Mailbox Management**: Full CRUD operations for email accounts
- **Email Forwarders**: Create and manage email forwarding rules
- **Catch-All**: Configure catch-all email addresses for domains
- **Quota Management**: Increase/decrease mailbox storage quotas
- **Automated Provisioning**: Seamless integration with WHMCS lifecycle

## Installation

1. **Upload Module Files**
   ```bash
   # Copy the Atriomail folder to your WHMCS modules directory
   cp -r Atriomail/ /path/to/whmcs/modules/servers/
   ```

2. **Configure Server in WHMCS**
   - Navigate to: **Setup → Products/Services → Servers**
   - Click **Add New Server**
   - Set the following:
     - **Name**: Atriomail Server
     - **Hostname**: system.atriomail.com
     - **Type**: Atriomail
     - **Access Hash**: Your Atriomail API Key (UUID format)
     - **Secure**: Yes (recommended)

3. **Create Product**
   - Navigate to: **Setup → Products/Services → Products/Services**
   - Click **Create a New Product**
   - Set **Module**: Atriomail
   - Configure product settings as needed

## Configuration

### API Authentication

The module uses static API keys for authentication:
- **Header**: `X-API-KEY`
- **Format**: UUID (e.g., `4bd079a7-e6e8-4227-8df2-2dc7de450104`)
- **Obtain from**: Atriomail admin panel → API Keys section

### Custom Fields

The module automatically creates these custom fields:
- **Domain ID**: Stores the Atriomail domain ID (admin only)
- **Password**: Postmaster password (customer visible)
- **Domain Checked**: Domain verification status (admin only)

### Server Configuration

In WHMCS Server configuration:
- **Hostname**: `system.atriomail.com` (fixed)
- **Access Hash**: Your API key from Atriomail system
- **Port**: 443 (HTTPS)
- **Secure**: Enabled

## API Endpoints

The module maps to these Atriomail API endpoints:

| WHMCS Function | Atriomail Endpoint | Method |
|---|---|---|
| Test Connection | `/domains` | GET |
| Create Domain | `/domains` | POST |
| Get Domain | `/domains/{id}` | GET |
| Update Domain | `/domains/{id}` | PUT |
| Delete Domain | `/domains/{id}` | DELETE |
| List Mailboxes | `/mailboxes?domain_id={id}` | GET |
| Create Mailbox | `/mailboxes` | POST |
| Update Mailbox | `/mailboxes/{id}` | PUT |
| Delete Mailbox | `/mailboxes/{id}` | DELETE |
| List Forwarders | `/forwarders?domain_id={id}` | GET |
| Create Forwarder | `/forwarders` | POST |
| Update Forwarder | `/forwarders/{id}` | PUT |
| Delete Forwarder | `/forwarders/{id}` | DELETE |
| List Catch-All | `/catch-all?domain_id={id}` | GET |
| Create Catch-All | `/catch-all` | POST |
| Update Catch-All | `/catch-all/{id}` | PUT |
| Delete Catch-All | `/catch-all/{id}` | DELETE |
| Get Quota | `/mailboxes/{id}/quota` | GET |
| Increase Quota | `/mailboxes/{id}/quota/increase` | POST |
| Decrease Quota | `/mailboxes/{id}/quota/decrease` | POST |

## Disabled Features

These features are not supported in Atriomail:
- **SSO (Single Sign-On)**: Returns 501 Not Implemented
- **DNS Ownership Validation**: Returns success message (not required)
- **Domain Status Toggle**: Returns success message (not required)

## Troubleshooting

### Common Issues

1. **API Connection Failed**
   - Verify API key is correct
   - Check server hostname is `system.atriomail.com`
   - Ensure HTTPS is enabled

2. **Domain Creation Fails**
   - Check if domain already exists in Atriomail
   - Verify API key has admin permissions
   - Check WHMCS module logs

3. **Custom Fields Missing**
   - Module auto-creates required fields
   - Check product configuration
   - Verify module is properly installed

### Logging

WHMCS logs all API calls in:
- **Location**: WHMCS Admin → Utilities → Logs → Module Log
- **Search**: "Atriomail API"

## Support

For technical support:
- **Documentation**: https://atriomail.com/docs
- **Support**: support@atriomail.com
- **API Documentation**: https://system.atriomail.com/api/documentation

## Version History

- **v1.0.0**: Initial release
  - Domain and mailbox management
  - Forwarders and catch-all support
  - Quota management
  - Full WHMCS lifecycle integration

## License

Proprietary - Atriomail
