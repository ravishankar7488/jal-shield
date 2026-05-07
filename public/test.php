<?php
echo "Loaded ini: " . php_ini_loaded_file() . "<br>";
echo "curl.cainfo: " . ini_get('curl.cainfo') . "<br>";
echo "openssl.cafile: " . ini_get('openssl.cafile') . "<br>";
echo "file exists: " . (file_exists(ini_get('curl.cainfo')) ? 'yes' : 'no') . "<br>";