<?php
/**
 * Mahakalika Yagam 2027 booking configuration.
 * Fill these values before enabling live payments. Keep this file private.
 */
return [
    'site_name' => 'മഹാകാളികായാഗം 2027',
    'temple_name' => 'പൗർണമിക്കാവ് ശ്രീ ബാലത്രിപുരസുന്ദരി ദേവി ക്ഷേത്രം',
    'event_dates' => '2027 മേയ് 11 – 20',
    'currency' => 'INR',
    'razorpay_key_id' => 'YOUR_RAZORPAY_KEY_ID',
    'razorpay_key_secret' => 'YOUR_RAZORPAY_KEY_SECRET',
    'razorpay_webhook_secret' => 'SET_A_LONG_RANDOM_WEBHOOK_SECRET',
    'db_host' => 'localhost',
    'db_name' => 'YOUR_DATABASE_NAME',
    'db_user' => 'YOUR_DATABASE_USER',
    'db_pass' => 'YOUR_DATABASE_PASSWORD',
    // Change this immediately to a strong, unique password before deployment.
    'admin_password' => 'CHANGE_THIS_TO_A_LONG_UNIQUE_PASSWORD',
    'admin_session_name' => 'mahakalika_admin',
    // Set each amount in whole rupees. 0 means not yet configured and checkout stays disabled.
    'homams' => [
        'ashtalakshmi' => ['name' => 'അഷ്ടലക്ഷ്മി ഹോമം', 'amount' => 1000],
        'kalyana-parvathi-swayamvara' => ['name' => 'കല്യാണ പാർവതി സ്വയംവര ഹോമം', 'amount' => 1000],
        'dhanakarshana' => ['name' => 'ധനാകർഷണ ഭൈരവ ഹോമം', 'amount' => 1000],
        'kubera' => ['name' => 'കുബേര ഹോമം', 'amount' => 1000],
        'karyasiddhi' => ['name' => 'കാര്യസിദ്ധി പൂജ', 'amount' => 0],
        'maha-ganapathi' => ['name' => 'മഹാഗണപതി ഹോമം', 'amount' => 0],
        'mrityunjaya' => ['name' => 'മഹാ മൃത്യുഞ്ജയേശ്വര ഹവനം', 'amount' => 1000],
        'dhanvantari' => ['name' => 'ധന്വന്തരി ഹോമം', 'amount' => 1000],

        'swayamvara' => ['name' => 'സ്വയംവര പാർവതി യാഗം', 'amount' => 1000],
        'kalyana' => ['name' => 'കല്യാണ പ്രീതികര സങ്കല്പ പൂജ', 'amount' => 1000],
        'yogyatha' => ['name' => 'യോഗ്യതാ സിദ്ധിരസ്തു പൂജ', 'amount' => 1000],
        'vidhyarthi' => ['name' => 'വിദ്യാർത്ഥി സരസ്വതി ഹോമം', 'amount' => 1000],
        'akshara' => ['name' => '51 അക്ഷര ദേവത ഹോമം', 'amount' => 1000],
        'vidhyavijaya' => ['name' => 'വിദ്യാവിജയ ഹോമം', 'amount' => 1000],
        'rajamathanki' => ['name' => 'രാജമാതാങ്കി ദേവി ഹോമം', 'amount' => 1000],
        'vaasthu' => ['name' => 'വാസ്തു യജ്‌ഞം', 'amount' => 1000],
        'vasthushanthi' => ['name' => 'വാസ്തു ശാന്തി ഹോമം', 'amount' => 1000],
        'mahakalabhairava' => ['name' => 'മഹാകാലഭൈരവ ഹവനം', 'amount' => 5000],
        'santhanagopala' => ['name' => 'സന്താന ഗോപാല കൃഷ്ണ യാഗം', 'amount' => 1000],
        'beglamukhi' => ['name' => 'ബഗ്ലാമുഖി ബ്രഹ്മാസ്ത്ര ഹോമം', 'amount' => 5000],
        'kuladevatha' => ['name' => 'കുലദേവത പ്രീതികര യാഗം', 'amount' => 1000],

        'sarva' => ['name' => 'സർവ്വശാപ ദോഷശാന്തി പൂജ', 'amount' => 1000],
        'sarvanaaga' => ['name' => 'സർവ്വനാഗ ദേവത പ്രതീകാര ഹോമം', 'amount' => 1000],
        'kaalasarppa' => ['name' => 'കാളസർപ്പ ദോഷശാന്തി ഹോമം', 'amount' => 1000],
         'navagraha-pratheekara-yagam' => ['name' => 'നവഗ്രഹ പ്രതീകാര യാഗം', 'amount' => 1000],
        'suryachandra-homam' => ['name' => 'സൂര്യചന്ദ്ര ഹോമം', 'amount' => 1000],
         'sudarshana' => ['name' => 'സുദർശന ഹോമം', 'amount' => 1000],
        'parvathi-gauri' => ['name' => 'പാർവതി ഗൗരി പരമേശ്വരി ലളിതാദേവി നീലലോചന ഹോമം', 'amount' => 1000],
        'mangalakara' => ['name' => 'മംഗളകര പ്രീതി മഹാപൂജ', 'amount' => 1000],
         'ugraraktha' => ['name' => 'ഉഗ്രരക്ത ചാമുണ്ഡി ഹോമം', 'amount' => 1000],
        'kaalaraathri' => ['name' => 'കാളരാത്രി പാപനാശ പരമേശ്വരി ശിവാലയ പൂജ', 'amount' => 1000],
          'aayush' => ['name' => 'ആയുഷ് ഹോമം', 'amount' => 1000],
         'mruthyusamhaara' => ['name' => 'മൃത്യുസംഹാര സുബ്രഹ്മണ്യ തൃശക്തി യാഗം', 'amount' => 1000],
        'brahmaasthra' => ['name' => 'ബ്രഹ്മാസ്ത്ര ഹോമം', 'amount' => 1000],
         'sarvakaarya' => ['name' => 'സർവ്വകാര്യസിദ്ധി പൂജ', 'amount' => 1000],
        'mahaganapathi' => ['name' => 'മഹാഗണപതി വിഘ്നനാശ ഹോമം', 'amount' => 1000],
          'shivakaami' => ['name' => 'ശിവകാമി അംബികാ സമേത ആനന്ദതാണ്ഡവ നടേശ മഹാഹോമം', 'amount' => 1000],
         'shodasha' => ['name' => 'ഷോഡശ വിനായകേശ്വര മന്ത്രപൂജ', 'amount' => 1000],
          'shodasha-mahalakshmi' => ['name' => 'ഷോഡശ മഹാലക്ഷ്മി യാഗം & പൂജ', 'amount' => 1000],
       

    ],
];
