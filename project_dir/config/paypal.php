<?php 
return [ 
    'client_id' => 'AWfFAeT686YurK1hYiMrXPl8NtTJusNntzDaDC8ZYzhL9ltz3FZ_i0Zyi_o8FdkrdhrhQiBeQfmYegmY',
	'secret' => 'EI8gjR5CBWd5Jeg4X0qzl7AIJCdZHAV65bRKlcDHPbFgu1DZBPsHYbAqHpC4BBACaNajf4IvhLftg-PG',
    'settings' => array(
        'mode' => 'sandbox',
        'http.ConnectionTimeOut' => 1000,
        'log.LogEnabled' => true,
        'log.FileName' => storage_path() . '/logs/paypal.log',
        'log.LogLevel' => 'FINE'
    ),
];