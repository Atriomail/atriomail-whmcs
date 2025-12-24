# Atriomail WHMCS Module - Installation Guide
**Version:** 2.1.0  
**Date:** October 4, 2025  
**Compatibility:** WHMCS 8.x & 9.x | PHP 7.4-8.3

---

## 📋 REQUIREMENTS

### System Requirements:
- ✅ WHMCS 8.0 or higher (8.x or 9.x)
- ✅ PHP 7.4, 8.0, 8.1, 8.2, or 8.3
- ✅ MySQL 5.7+ or MariaDB 10.2+
- ✅ cURL extension enabled
- ✅ Composer (for dependencies)

### Required PHP Extensions:
- `curl`
- `json`
- `mbstring`
- `openssl`
- `pdo`
- `pdo_mysql`

### Atriomail Requirements:
- ✅ Atriomail account with API access
- ✅ API UUID key (from Atriomail admin panel)
- ✅ Access to `system.atriomail.com`

---

## 🚀 INSTALLATION STEPS

### Step 1: Download Module Files

**Option A: From GitHub (Recommended)**
```bash
cd /path/to/whmcs/modules/servers/
git clone https://github.com/filipziger/email-system.git temp
mv temp/whmcs-module/servers/Atriomail ./
rm -rf temp
```

**Option B: Manual Upload**
1. Download the module from your repository
2. Extract the `whmcs-module/servers/Atriomail` folder
3. Upload to your WHMCS server

---

### Step 2: Upload to WHMCS Server

**Upload Location:**
```
/path/to/whmcs/
└── modules/
    └── servers/
        └── Atriomail/          ← Upload here
            ├── Atriomail.php
            ├── composer.json
            ├── vendor/
            ├── core/
            ├── app/
            └── ...
```

**Common WHMCS Paths:**
- **cPanel/WHM:** `/home/username/public_html/whmcs/modules/servers/`
- **Plesk:** `/var/www/vhosts/yourdomain.com/httpdocs/whmcs/modules/servers/`
- **DirectAdmin:** `/home/username/domains/yourdomain.com/public_html/whmcs/modules/servers/`
- **Custom:** Find your WHMCS installation, then `modules/servers/`

---

### Step 3: Install Dependencies (via SSH)

**Connect to your server via SSH:**
```bash
ssh username@your-server.com
```

**Navigate to module directory:**
```bash
cd /path/to/whmcs/modules/servers/Atriomail
```

**Install dependencies:**
```bash
# Install Composer if not already installed
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Install module dependencies
composer install --no-dev --optimize-autoloader
```

**Expected output:**
```
Loading composer repositories with package information
Installing dependencies from lock file
Package operations: 25 installs, 0 updates, 0 removals
  - Installing symfony/http-foundation (v5.4.48)
  - Installing symfony/yaml (v5.4.45)
  ...
Generating optimized autoload files
```

---

### Step 4: Set Correct Permissions

**Set ownership (replace `www-data` with your web server user):**
```bash
# Find your web server user
ps aux | grep -E 'apache|httpd|nginx' | grep -v grep | head -1

# Common users: www-data, apache, nginx, nobody

# Set ownership
cd /path/to/whmcs/modules/servers/
chown -R www-data:www-data Atriomail/

# Set permissions
chmod -R 755 Atriomail/
chmod -R 775 Atriomail/storage/
```

**Verify permissions:**
```bash
ls -la Atriomail/
# Should show: drwxr-xr-x www-data www-data
```

---

### Step 5: Verify Installation

**Check module files are present:**
```bash
cd /path/to/whmcs/modules/servers/Atriomail
ls -la

# You should see:
# - Atriomail.php
# - composer.json
# - vendor/ (with dependencies)
# - core/
# - app/
```

**Verify composer dependencies:**
```bash
composer check-platform-reqs

# Expected: All requirements met ✓
```

**Test PHP syntax:**
```bash
php -l Atriomail.php

# Expected: No syntax errors detected
```

---

## 🔧 WHMCS CONFIGURATION

### Step 6: Configure Server in WHMCS

**Login to WHMCS Admin:**
1. Go to: `https://your-domain.com/whmcs/admin/`
2. Login with admin credentials

**Add Atriomail Server:**
1. Navigate to: **Setup → Products/Services → Servers**
2. Click: **Add New Server**
3. Fill in the form:

**Server Configuration:**
```
┌─────────────────────────────────────────────────────┐
│ Name:           Atriomail Production                │
│ Hostname:       system.atriomail.com                │
│ IP Address:     [Leave blank]                       │
│ Type:           Atriomail          ← Select from dropdown
│ Username:       [Leave blank]                       │
│ Password:       [Leave blank]                       │
│ Access Hash:    [Your Atriomail API UUID Key]      │
│ Port:           443                                 │
│ Secure:         ✓ Checked                          │
│ Active:         ✓ Checked                          │
│ Max Accounts:   [Leave blank or set limit]         │
│ Name Servers:   [Optional]                          │
│ Status Addr:    [Leave blank]                       │
└─────────────────────────────────────────────────────┘
```

**Important Fields:**
- **Type:** Select "Atriomail" from dropdown (if not visible, module not installed correctly)
- **Hostname:** Must be `system.atriomail.com`
- **Access Hash:** Your API UUID key from Atriomail admin panel
- **Port:** Must be `443`
- **Secure:** Must be checked (HTTPS)

---

### Step 7: Get Your Atriomail API Key

**If you don't have your API key:**

1. Login to Atriomail admin panel
2. Go to: **Settings → API Keys** (or similar)
3. Generate new API key if needed
4. Copy the UUID key (format: `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`)

**Example API Key:**
```
12345678-1234-5678-1234-567812345678
```

---

### Step 8: Test Connection

**After saving the server configuration:**

1. In the server list, find your "Atriomail Production" server
2. Click: **Test Connection** button
3. Expected result: ✅ **"Connection Successful"**

**If test fails:**
- ❌ **401 Unauthorized:** Invalid API key
- ❌ **Connection timeout:** Check firewall/DNS
- ❌ **404 Not Found:** Check hostname is correct
- ❌ **Module not found:** Module not installed correctly

**Debug connection issues:**
```bash
# Test API from command line
cd /path/to/whmcs/modules/servers/Atriomail
php ../../../../../../test-api-connection.php YOUR-API-KEY

# Or use curl
curl -H "X-API-KEY: YOUR-API-KEY" https://system.atriomail.com/api/v1/domains
```

---

## 📦 PRODUCT CONFIGURATION

### Step 9: Create Product

**Navigate to Products:**
1. Go to: **Setup → Products/Services → Products/Services**
2. Click: **Create a New Group** (if needed)
   - Group Name: `Email Services`
3. Click: **Create a New Product**

**Product Setup - Welcome Tab:**
```
Product Type:       Other
Product Group:      Email Services
Product Name:       Atriomail Email Hosting - Starter
**The module auto-creates 3 required custom fields:**

1. Go to: **Setup → Products/Services → Products/Services**
2. Click on your product
3. Go to: **Custom Fields** tab

**You should see these 4 fields:**

```
┌─────────────────────────────────────────────────────────────┐
│ 1. email_username | First Email Address                     │
│    Type: Text                                               │
│    Required: Yes ✓                                          │
│    Show on Order Form: Yes ✓                                │
│    Description: Enter the username for your first email     │
│                 (e.g., admin, sales, info)                  │
│                                                             │
│ 2. password | Email Password                                │
│    Type: Password                                           │
│    Required: Yes ✓                                          │
│    Show on Order Form: Yes ✓                                │
│    Description: Choose a secure password for your first     │
│                 email account (min 8 chars + 1 number)      │
│                                                             │
│ 3. domain_id | Domain ID                                    │
│    Type: Text                                               │
│    Admin Only: Yes ✓                                        │
│    (Auto-filled by module after account creation)          │
│                                                             │
│ 4. domain_checked | Domain Checked                          │
│    Type: Tick Box                                           │
│    Admin Only: Yes ✓                                        │
│    (DNS verification flag)                                  │
└─────────────────────────────────────────────────────────────┘
```

**If these fields are missing:**
- Go back to: **Module Settings** tab
- Click: **Save Changes** (this triggers field creation)
- Check **Custom Fields** tab again

**Customer-Facing Fields:**
- ✅ **email_username|First Email Address** - Customer chooses their first email username
- ✅ **password|Email Password** - Customer sets password for first email
- ✅ **Domain** field (standard WHMCS) - Customer enters domain name

**Admin-Only Fields:**
- ✅ **domain_id** - Stores API resource code
- ✅ **domain_checked** - DNS verification status

---

## ✅ VERIFICATION & TESTING

### Step 11: Test Account Creation

**Create a test order:**

1. **As Admin:**
   - Go to: **Orders → Add New Order**
   - Select a test client (or create one)
   - Add your Atriomail product
   
2. **Fill in Order Form (IMPORTANT!):**
   ```
   ┌─────────────────────────────────────────────────┐
   │ Domain: test-domain-12345.com                   │  ← Just domain name
   │                                                 │
   │ First Email Address: admin                     │  ← Username only (no @domain)
   │                                                 │
   │ Email Password: MySecurePass123                │  ← Min 8 chars + 1 number
   │                                                 │
   │ Additional Storage: 0 units (or test with 3)   │  ← If configurable options set
   └─────────────────────────────────────────────────┘
   ```
   
   **CRITICAL:**
   - ✅ Domain: `test-domain-12345.com` (JUST the domain name!)
   - ✅ First Email Address: `admin` (username only, NOT full email!)
   - ✅ Password field MUST be filled
   - ✅ Password must meet requirements (8+ chars, 1 number)

3. **Complete order**

4. **Accept the Order:**
   - Go to: **Orders → Pending Orders**
   - Accept the order
   - Module should automatically create account

5. **Verify Creation:**
   - Go to: **Clients → Products/Services**
   - Find the test service
   - Status should be: **Active** ✅
   - Check: **Module Commands** tab for details

**What Gets Created:**
- Domain: `test-domain-12345.com` in Atriomail
- First email: `admin@test-domain-12345.com` (the username customer chose + domain)
- Password: The password customer provided
- Customer can then create more emails: `sales@test-domain-12345.com`, `info@test-domain-12345.com`, etc.

---

### Step 12: Check Module Log

**View module activity:**

1. Go to: **Utilities → Logs → Module Log**
2. Search for: `Atriomail`
3. Look for recent API calls

**Expected log entries:**
```
2025-10-04 22:00:00 - Atriomail API POST code: 201
https://system.atriomail.com/api/v1/domains
Request: {"domain":"test-domain-12345.com","plan":"professional"}
Response: {"id":"xxxx-xxxx-xxxx","status":"active","domain":"test-domain-12345.com"}
```

**If errors appear:**
- Check API key is valid
- Verify domain doesn't already exist in Atriomail
- Check network connectivity
- Review error message details

---

### Step 13: Test Full Lifecycle

**Test all operations:**

1. **✅ Create:** Already tested
2. **✅ Suspend:**
   - Go to service → Click "Suspend"
   - Reason: "Testing"
   - Verify status changes to Suspended
3. **✅ Unsuspend:**
   - Click "Unsuspend"
   - Verify status changes to Active
4. **✅ Change Package:** (if multiple products)
   - Click "Upgrade/Downgrade"
   - Select different package
   - Verify package changes
5. **✅ Terminate:**
   - Click "Terminate"
   - Select "Immediately"
   - Verify account deleted in Atriomail

---

### Step 14: Test Client Area

**As a client:**

1. Login to client area: `https://your-domain.com/whmcs/clientarea.php`
2. Go to: **Services → My Services**
3. Click on Atriomail service
4. Verify:
   - ✅ Service details display
   - ✅ Custom management interface loads (if implemented)
   - ✅ Email account management works
   - ✅ No PHP errors

---

## 🔒 SECURITY & PERMISSIONS

### Recommended Security Settings:

**File Permissions:**
```bash
# Module files (read-only)
chmod 755 Atriomail/
chmod 644 Atriomail/*.php
chmod 644 Atriomail/composer.json

# Storage directory (writable)
chmod 775 Atriomail/storage/
chmod 664 Atriomail/storage/logs/*.log
```

**Disable Directory Listing:**

Add to `.htaccess` in module root:
```apache
Options -Indexes
```

**API Key Security:**
- ✅ API key stored encrypted in WHMCS database
- ✅ Never expose API key in client area
- ✅ Rotate API key periodically (every 6-12 months)

---

## 🔄 UPDATES & MAINTENANCE

### Updating the Module:

**Method 1: Git Pull (if installed via Git)**
```bash
cd /path/to/whmcs/modules/servers/Atriomail
git pull origin main
composer install --no-dev --optimize-autoloader
```

**Method 2: Manual Upload**
1. Backup existing module
2. Upload new version
3. Run `composer install`
4. Test functionality

**Before updating:**
- ✅ Backup current module directory
- ✅ Review CHANGELOG for breaking changes
- ✅ Test on staging environment first

---

## 🐛 TROUBLESHOOTING

### Module Not Appearing in Dropdown

**Problem:** Atriomail not showing in server type dropdown

**Solutions:**
```bash
# 1. Check file exists
ls -la /path/to/whmcs/modules/servers/Atriomail/Atriomail.php

# 2. Check syntax
php -l /path/to/whmcs/modules/servers/Atriomail/Atriomail.php

# 3. Check permissions
chmod 755 /path/to/whmcs/modules/servers/Atriomail/
chmod 644 /path/to/whmcs/modules/servers/Atriomail/Atriomail.php

# 4. Clear WHMCS cache
rm -rf /path/to/whmcs/templates_c/*
```

---

### Test Connection Fails

**Problem:** Connection test returns error

**Solutions:**

**401 Unauthorized:**
```bash
# Verify API key format (should be UUID)
# Correct: 12345678-1234-5678-1234-567812345678
# Wrong: just random text

# Test API key manually
curl -H "X-API-KEY: YOUR-KEY" https://system.atriomail.com/api/v1/domains
```

**Connection Timeout:**
```bash
# Check DNS resolution
nslookup system.atriomail.com

# Check connectivity
curl -I https://system.atriomail.com

# Check firewall
# Ensure outbound HTTPS (443) is allowed
```

**Module Error:**
```bash
# Check logs
tail -f /path/to/whmcs/modules/servers/Atriomail/storage/logs/*.log

# Check WHMCS logs
tail -f /path/to/whmcs/modules/servers/Atriomail/logs/module.log
```

---

### Composer Dependencies Missing

**Problem:** Class not found errors

**Solution:**
```bash
cd /path/to/whmcs/modules/servers/Atriomail
composer install --no-dev --optimize-autoloader

# Verify autoloader
ls -la vendor/autoload.php

# Should exist and be readable
```

---

### Account Creation Fails

**Problem:** Order accepted but account not created

**Check:**
1. **Module Log:**
   - Utilities → Logs → Module Log
   - Look for error messages

2. **API Response:**
   - Check if domain already exists
   - Verify API quota not exceeded
   - Check API key permissions

3. **Debug Mode:**
   ```php
   // In WHMCS configuration.php (temporarily)
   $debug = true;
   ```

---

## 📊 POST-INSTALLATION CHECKLIST

- [ ] ✅ Module files uploaded to correct location
- [ ] ✅ Composer dependencies installed
- [ ] ✅ File permissions set correctly (755/644)
- [ ] ✅ Module appears in WHMCS server type dropdown
- [ ] ✅ Server configured with API key
- [ ] ✅ Test connection successful
- [ ] ✅ Product created and configured
- [ ] ✅ Test account creation works
- [ ] ✅ Test suspend/unsuspend works
- [ ] ✅ Test termination works
- [ ] ✅ Client area accessible
- [ ] ✅ Module log shows successful API calls
- [ ] ✅ No PHP errors in error log

---

## 🎯 QUICK START SUMMARY

**For experienced WHMCS admins:**

```bash
# 1. Upload module
cd /path/to/whmcs/modules/servers/
# Upload Atriomail folder here

# 2. Install dependencies
cd Atriomail
composer install --no-dev --optimize-autoloader

# 3. Set permissions
chown -R www-data:www-data .
chmod -R 755 .
chmod -R 775 storage/

# 4. Configure in WHMCS
# Setup → Servers → Add New
# Type: Atriomail
# Hostname: system.atriomail.com  
# Access Hash: [Your API UUID]
# Port: 443, Secure: ✓

# 5. Test Connection
# Click "Test Connection" - should succeed

# 6. Create Product
# Setup → Products → Create New
# Module: Atriomail
# Configure pricing

# 7. Test Order
# Orders → Add New Order
# Complete test transaction
# Verify account creation

# ✅ Done!
```

---

## 📞 SUPPORT & RESOURCES

**Documentation:**
- README.md - Module overview
- TESTING_GUIDE.md - Testing procedures
- COMPATIBILITY_ISSUES.md - Known issues
- FINAL_AUDIT_REPORT.md - Security & quality audit

**Testing Scripts:**
- `test-module.sh` - Automated module tests
- `test-api-connection.php` - API connectivity test
- `test-php-versions.sh` - PHP compatibility test

**If You Need Help:**
1. Check module log: Utilities → Logs → Module Log
2. Check WHMCS error log
3. Review documentation files
4. Test with provided test scripts
5. Check GitHub issues (if applicable)

---

## 🎉 SUCCESS!

Your Atriomail WHMCS module is now installed and ready to use!

**Next Steps:**
1. ✅ Create your products and pricing
2. ✅ Configure payment gateways
3. ✅ Set up email templates
4. ✅ Test with real customers
5. ✅ Monitor module logs regularly

**Expected Results:**
- ✅ Automated email account provisioning
- ✅ Seamless suspend/unsuspend
- ✅ Integrated client management
- ✅ Full lifecycle automation

---

**Installation Date:** _______________  
**Installed By:** _______________  
**WHMCS Version:** _______________  
**PHP Version:** _______________  
**Test Account Created:** ☐ Yes ☐ No  
**Status:** ☐ Production ☐ Testing  

---

*Last Updated: October 4, 2025*  
*Module Version: 2.1.0*  
*WHMCS Compatibility: 8.x & 9.x*
