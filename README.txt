╔════════════════════════════════════════════════════════════════╗
║           ATRIOMAIL WHMCS MODULE - INSTALLATION                ║
╔════════════════════════════════════════════════════════════════╗

VERSION: 2.1.0
COMPATIBILITY: WHMCS 8.x & 9.x | PHP 7.4-8.3

═══════════════════════════════════════════════════════════════════

📋 REQUIREMENTS:
   • WHMCS 8.0 or higher
   • PHP 7.4, 8.0, 8.1, 8.2, or 8.3
   • Composer (for dependency installation)
   • Atriomail API UUID Key

═══════════════════════════════════════════════════════════════════

🚀 QUICK INSTALLATION (3 Steps):

1. UPLOAD MODULE
   Extract and upload the 'servers' folder to:
   /path/to/whmcs/modules/servers/
   
   Final path should be:
   /path/to/whmcs/modules/servers/Atriomail/

2. INSTALL DEPENDENCIES (via SSH)
   cd /path/to/whmcs/modules/servers/Atriomail
   composer install --no-dev --optimize-autoloader
   
   Set permissions:
   chmod -R 755 .
   chmod -R 775 storage/
   chown -R www-data:www-data .

3. CONFIGURE IN WHMCS
   a) Login to WHMCS Admin
   b) Go to: Setup → Products/Services → Servers
   c) Click: Add New Server
   d) Configure:
      - Name: Atriomail Production
      - Hostname: system.atriomail.com
      - Type: Atriomail
      - Access Hash: [Your API UUID Key]
      - Port: 443
      - Secure: ✓ (checked)
   e) Click: Test Connection (should succeed!)
   f) Create a product and assign the Atriomail module

═══════════════════════════════════════════════════════════════════

✅ VERIFICATION:
   • Module appears in server type dropdown
   • Test Connection shows "Success"
   • Test order creates account in Atriomail
   • Check: Utilities → Logs → Module Log for API calls

═══════════════════════════════════════════════════════════════════

📚 DOCUMENTATION:
   See INSTALLATION_GUIDE.md for detailed step-by-step instructions

🔑 API KEY:
   Get your API UUID key from:
   https://system.atriomail.com/admin/settings

📞 SUPPORT:
   Email: support@atriomail.com
   Website: https://atriomail.com

═══════════════════════════════════════════════════════════════════

© 2025 Atriomail - All Rights Reserved
