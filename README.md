depotkeys.json not provided here. Grab it from <https://gitlab.com/steamautocracks/manifesthub/>.

Example server configuration:
```
<VirtualHost *:80>
	ServerName lite-api.opensteamdb.info
	DocumentRoot /var/www/info.opensteamdb.lite-api
</VirtualHost>

<Directory /var/www/info.opensteamdb.lite-api/depot>
	ErrorDocument 404 /depot/index.php
</Directory>
```
