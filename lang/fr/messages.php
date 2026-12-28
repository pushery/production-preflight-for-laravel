<?php

declare(strict_types=1);

return [

    'verdict' => [
        'pass' => 'Réussi',
        'warn' => 'Avertissement',
        'fail' => 'Échec',
        'undetermined' => 'Non vérifié',
    ],

    'acknowledged' => 'Accepté : :reason Constaté : :summary',
    'unreadable' => 'Non vérifié : :path est illisible.',
    'empty' => '(vide)',
    'line' => ':key (ligne :line)',

    'stage' => [
        'undetermined' => 'Non vérifié : ce paquet ne connaît pas l’environnement que déclare l’application. Ajoute-le sous production-preflight.stages.',
        'development' => 'Rien à vérifier : les règles de production s’appliquent en production et en préproduction, et l’application déclare un environnement de développement.',
    ],

    'command' => [
        'crashed' => 'Non vérifié : la vérification s’est arrêtée sur :exception.',
        'evidence' => 'valeur : :evidence',
        'file' => 'Fichier : :path',
        'unreadable' => 'Illisible : :path',
        'unreadable_note' => 'Ce n’est pas la même chose que propre : rien n’a été vérifié.',
        'unrecorded' => 'Le déploiement n’a pas pu être enregistré dans :path, la vérification queue-restart n’a donc rien à comparer.',
        'values_in_deploy' => 'Un déploiement n’affiche pas de valeurs : sa sortie est conservée. Lance la commande sans --deploy pour les voir.',
        'exit' => [
            '0' => 'Aucune vérification n’a échoué.',
            '1' => 'Au moins une vérification a échoué.',
            '2' => 'Aucune vérification n’a échoué, et au moins une n’a pas pu regarder. Ce n’est pas une réussite.',
        ],
    ],

    'duplicate-env-keys' => [
        'label' => 'Clés définies deux fois',
        'pass' => 'Aucune clé n’est définie deux fois.',
        'fail' => 'Clés définies plusieurs fois : :count, dont au moins une avec des valeurs DIFFÉRENTES. C’est la valeur définie en DERNIER qui s’applique : un réglage figure dans le fichier sans s’appliquer. Supprime les lignes en trop au lieu d’en ajouter une autre.',
        'warn' => 'Clés définies plusieurs fois : :count, chacune avec des valeurs identiques. C’est la valeur définie en DERNIER qui s’applique. Supprime les lignes en trop au lieu d’en ajouter une autre.',
        'finding' => 'définie aux lignes :lines, :values',
        'different' => 'valeurs DIFFÉRENTES',
        'equal' => 'valeurs identiques',
        'evidence' => ':lines, appliquée : :value',
        'line' => 'ligne :line = :value',
    ],

    'env-example-keys' => [
        'label' => 'Clés du fichier d’exemple',
        'pass' => 'Le .env et son fichier d’exemple nomment les mêmes clés.',
        'pass_optional' => 'Le .env nomme toutes les clés de son fichier d’exemple, sauf :optional, que l’application déclare facultatives.',
        'fail' => 'Clés du fichier d’exemple absentes de .env : :missing. Chacune vaut null, et sa fonctionnalité ne fait rien, sans un mot. Clés de .env absentes du fichier d’exemple : :undocumented.',
        'warn' => 'Clés de .env absentes du fichier d’exemple : :undocumented. La prochaine installation part de l’exemple et ne les aura pas.',
        'missing' => 'nommée dans le fichier d’exemple, absente de .env',
        'undocumented' => 'définie dans .env, absente du fichier d’exemple',
    ],

    'placeholder-values' => [
        'label' => 'Valeurs factices',
        'pass' => 'Aucune valeur de .env n’est une valeur factice.',
        'fail' => 'Valeurs jamais remplacées : :count.',
        'placeholder' => 'la valeur est une valeur factice',
        'from_example' => 'la valeur est celle du fichier d’exemple versionné, donc quiconque lit le dépôt la connaît',
        'required' => 'obligatoire, et absente ou vide',
    ],

    'unquoted-hash' => [
        'label' => '# sans guillemets',
        'pass' => 'Aucune valeur sans guillemets ne contient un # qui la coupe.',
        'fail' => 'Valeurs coupées à un # sans guillemets : :count. L’application ne lit que la partie qui précède.',
        'warn' => 'Valeurs qui ressemblent à un texte coupé à un # sans guillemets : :count.',
        'cut' => 'un # sans guillemets dans la valeur ouvre un commentaire, l’application ne lit donc que la partie qui précède. Mets la valeur entre guillemets.',
        'ambiguous' => 'le # après l’espace ouvre un commentaire, l’application ne lit donc que la partie qui précède. Mets la valeur entre guillemets, ou écris une espace après le # s’il s’agit d’un commentaire.',
        'evidence' => 'l’application lit :value, le fichier indique :raw',
    ],

    'env-bytes' => [
        'label' => 'Octets invisibles',
        'pass' => 'Aucune marque d’ordre des octets, aucun retour chariot, aucune espace après une valeur.',
        'warn' => 'Laravel lit ces octets correctement. Un shell ou un outil qui lit le fichier comme du texte ne le fait pas, et voit alors d’autres valeurs que celles qui figurent dans le fichier.',
        'mark' => 'marque d’ordre des octets',
        'mark_statement' => 'le fichier commence par une, et un shell qui charge le fichier la prend pour une partie du premier nom',
        'endings' => 'fins de ligne',
        'endings_statement' => '{1} une ligne se termine par un retour chariot, qu’un shell conserve à la fin de sa valeur|[2,*] :count lignes se terminent par un retour chariot, qu’un shell conserve à la fin de chaque valeur',
        'whitespace' => 'la valeur se termine par des espaces, qu’un outil qui prend la ligne à la lettre conserve, comme --env-file de Docker',
    ],

    'development-stage-server' => [
        'label' => 'Environnement de développement sur un serveur',
        'pass' => 'app.url nomme un hôte sous lequel une machine de développement est servie.',
        'not_development' => 'Rien à vérifier : seul un environnement de développement est lu au regard de son hôte, et l’application déclare l’environnement :stage.',
        'no_host' => 'app.url ne nomme aucun hôte, on ne peut donc pas juger si un serveur déclare un environnement de développement.',
        'fail' => 'APP_ENV nomme un environnement de développement et app.url un hôte sous lequel aucune machine de développement n’est servie : un serveur qui déclare un environnement de développement, sur lequel toute vérification de production passe.',
        'finding' => 'ne nomme aucun hôte sous lequel une machine de développement est servie, APP_ENV garde donc sans doute la valeur de .env.example',
    ],

    'app-debug' => [
        'label' => 'Mode débogage',
        'pass' => 'Le mode débogage est désactivé.',
        'fail' => 'Le mode débogage est activé en production.',
        'finding' => 'une page d’erreur montre la pile d’appels et l’environnement, contenu de .env compris, à quiconque déclenche l’erreur',
    ],

    'app-key' => [
        'label' => 'Clé de l’application',
        'pass' => 'La clé de l’application est définie, et ni elle ni une clé précédente n’est une valeur factice ou une clé du fichier d’exemple.',
        'fail' => 'La clé de l’application manque, ou une clé que l’application accepte est connue d’autres, sessions, cookies, données chiffrées et URL signées peuvent donc être falsifiés.',
        'missing' => 'aucune clé n’est définie',
        'placeholder' => 'la clé est une valeur factice qu’une ancienne version de Laravel livrait dans son fichier d’exemple',
        'committed' => 'la clé est celle du fichier d’exemple versionné',
        'previous_placeholder' => 'la clé précédente en position :position est une valeur factice qu’une ancienne version de Laravel livrait dans son fichier d’exemple, et l’application accepte toujours les cookies, données chiffrées et URL signées faits avec elle',
        'previous_committed' => 'la clé précédente en position :position est une clé du fichier d’exemple versionné, et l’application accepte toujours les cookies, données chiffrées et URL signées faits avec elle',
    ],

    'mail-transport' => [
        'label' => 'Envoi des e-mails',
        'pass' => 'Le mailer par défaut envoie les e-mails hors du serveur.',
        'fail' => 'Le mailer par défaut ne distribue aucun e-mail : inscriptions, réinitialisations de mot de passe et factures disparaissent sans bruit.',
        'warn' => 'Le mailer par défaut envoie vers cette machine. Un relais à cet endroit doit transmettre les e-mails.',
        'unconfigured' => 'le mailer n’est pas configuré, l’envoi lève donc une erreur',
        'url' => 'l’URL du mailer ne nomme aucun transport que Laravel sache lire, l’envoi lève donc une erreur',
        'transport' => 'le mailer ne nomme aucun transport, l’envoi lève donc une erreur',
        'unknown' => 'Laravel ne connaît aucun transport du nom donné par le mailer ou par le schéma de son URL, l’envoi lève donc une erreur',
        'empty' => 'le mailer n’indique aucun mailer auquel transmettre les messages, l’envoi lève donc une erreur',
        'loop' => 'le mailer se transmet les messages à lui-même, directement ou par un autre mailer, Laravel ne peut donc pas le construire et l’envoi échoue',
        'log' => 'le transport log écrit chaque message dans le journal et n’en envoie aucun',
        'array' => 'le transport array garde chaque message en mémoire et n’en envoie aucun',
        'catcher' => 'l’hôte SMTP est un capteur d’e-mails, où les messages s’arrêtent sans qu’aucune boîte ne les reçoive',
        'local' => 'l’hôte SMTP est la machine elle-même : un relais valable, ou un réglage de développement que personne n’a changé',
    ],

    'health-notifications' => [
        'label' => 'Une seconde voie pour les alertes',
        'pass' => 'Une vérification en échec te parvient par un canal autre que l’e-mail.',
        'pulled' => 'Oh Dear récupère les résultats, indépendamment des e-mails de l’application.',
        'pulled_own' => 'Un moniteur récupère les résultats sur le point d’accès que nomme production-preflight.health_endpoint, indépendamment des e-mails de l’application.',
        'warn' => 'Une vérification en échec en exploitation ne te parviendrait pas si l’e-mail tombait en panne.',
        'off' => 'les notifications sont désactivées, et rien ne récupère les résultats',
        'mail_only' => 'une vérification en échec n’est distribuée que par e-mail, et quand l’e-mail tombe en panne, c’est justement le message à ce sujet qui n’arrive pas. Ajoute un webhook Slack ou le point d’accès Oh Dear, ou nomme dans production-preflight.health_endpoint un point d’accès propre qu’un moniteur interroge.',
        'none' => 'aucun canal ne distribue une vérification en échec',
        'unserved' => 'Oh Dear est activé, et laravel-health ne lui sert aucun point d’accès où récupérer les résultats.',
        'unserved_secret' => 'laravel-health ne sert le point d’accès Oh Dear qu’avec un secret, et aucun n’est défini, donc Oh Dear ne trouve rien à récupérer. Définis OH_DEAR_HEALTH_CHECK_SECRET sur le secret qu’Oh Dear affiche dans ses réglages Application Health.',
        'unserved_url' => 'laravel-health ne sert le point d’accès Oh Dear qu’à une url, et aucune n’est définie, donc Oh Dear ne trouve rien à récupérer. Définis-la sur le chemin qu’interroge Oh Dear, par défaut /oh-dear-health-check-results.',
    ],

    'test-mode-keys' => [
        'label' => 'Identifiants en mode test',
        'pass' => 'Aucun identifiant de la configuration n’est en mode test.',
        'staging' => 'Rien à vérifier : un serveur de préproduction encaisse avec des clés de test, et une clé réelle y déplacerait de l’argent véritable.',
        'fail' => 'Réglages en mode test : :count. Aucun paiement réel n’a lieu.',
        'stripe' => 'une clé Stripe en mode test',
        'mollie' => 'une clé Mollie en mode test',
        'sandbox' => 'le mode sandbox est activé',
    ],

    'queue-connection' => [
        'label' => 'Connexion de file d’attente',
        'pass' => 'La connexion de file par défaut confie les tâches à des workers.',
        'fail' => 'La connexion de file par défaut n’exécute aucune tâche.',
        'warn' => 'La connexion de file par défaut exécute chaque tâche dans la requête.',
        'unconfigured' => 'la connexion par défaut n’est pas configurée, mettre une tâche en file lève donc une erreur',
        'null' => 'le driver null rejette chaque tâche qu’il reçoit',
        'sync' => 'les tâches s’exécutent dans la requête qui les met en file, chaque réponse les attend donc. Un choix pour une petite installation : accepte-le si c’est le tien.',
        'unattended' => 'La connexion de file par défaut exécute chaque tâche sans aucun worker.',
        'deferred' => 'le driver deferred exécute chaque tâche dans le processus PHP qui l’a mise en file, une fois la réponse envoyée : une tâche en échec n’est pas retentée, et une tâche inachevée est perdue quand ce processus se termine. Un choix pour une petite installation : accepte-le si c’est le tien.',
        'background' => 'le driver background exécute chaque tâche dans un processus PHP lancé pour elle : une tâche en échec n’est pas retentée, et une tâche inachevée est perdue quand ce processus se termine. Un choix pour une petite installation : accepte-le si c’est le tien.',
    ],

    'session-driver' => [
        'label' => 'Driver de session',
        'pass' => 'Les sessions survivent à la requête.',
        'fail' => 'Les sessions ne survivent pas à la requête.',
        'unconfigured' => 'le driver de session n’est pas configuré, la première requête qui démarre une session lève donc une erreur',
        'array' => 'le driver array oublie chaque session après la requête, chaque utilisateur est donc déconnecté après chaque page',
    ],

    'cache-store' => [
        'label' => 'Stockage du cache',
        'pass' => 'Le stockage de cache par défaut conserve ce qu’il reçoit.',
        'fail' => 'Le stockage de cache par défaut ne conserve rien au-delà de la requête.',
        'unconfigured' => 'le stockage par défaut n’est pas configuré, le premier accès au cache lève donc une erreur',
        'transient' => 'les limiteurs de débit, les verrous atomiques et le signal de redémarrage des workers vivent dans le cache et disparaissent après chaque requête',
        'fail_session' => 'Le stockage de cache par défaut garde le cache dans la session de chaque visiteur.',
        'session' => 'un limiteur de débit compte par visiteur et repart de zéro pour un client sans cookie, Cache::lock() et un job unique finissent en erreur car le stockage de session ne connaît aucun verrou, et une commande, queue:restart comprise, écrit dans une session que personne n’enregistre, si bien qu’aucun worker ne reçoit le signal de redémarrage',
        'warn' => 'Le stockage de cache par défaut se replie sur un stockage qui ne conserve rien au-delà de la requête ou qui garde le cache par visiteur.',
        'falls_back' => 'dès que les stockages qui le précèdent tombent en panne, le stockage failover sert depuis un stockage qui ne conserve rien au-delà de la requête ou qui garde le cache dans la session de chaque visiteur, et les limiteurs de débit, les verrous atomiques et le signal de redémarrage des workers sont perdus pendant ce temps',
    ],

    'secure-cookie' => [
        'label' => 'Cookie de session sécurisé',
        'pass' => 'Le cookie de session porte le drapeau Secure.',
        'fail' => 'Le cookie de session n’a pas le drapeau Secure sur un site servi en HTTPS.',
        'finding' => 'un navigateur envoie aussi le cookie en HTTP non chiffré, où n’importe qui sur le réseau peut le lire. Définis SESSION_SECURE_COOKIE=true.',
        'http' => 'app.url indique http, où un cookie Secure ne serait pas envoyé du tout.',
        'no_scheme' => 'Non vérifié : app.url n’indique aucun schéma, on ignore donc si le site est servi en HTTPS.',
    ],

    'debug-tools' => [
        'label' => 'Outils de débogage',
        'pass' => 'Aucun outil de débogage n’est chargé.',
        'fail' => 'Un outil de débogage est ouvert en production.',
        'warn' => 'Un outil de débogage est chargé et en sommeil.',
        'telescope' => 'Telescope enregistre requêtes, requêtes SQL et e-mails, et son tableau de bord n’est qu’à un gate du public',
        'debugbar' => 'la barre de débogage montre à chaque visiteur les requêtes, la session et la requête de chaque page',
        'ignition' => 'en sommeil tant que le mode débogage est désactivé, et une vue ouverte sur l’application dès qu’il est activé',
    ],

    'log-level' => [
        'label' => 'Niveau de journalisation',
        'pass' => 'Le canal de journal par défaut ne journalise pas au niveau debug.',
        'warn' => 'Le canal de journal par défaut journalise au niveau debug.',
        'unconfigured' => 'Non vérifié : le canal de journal par défaut n’est pas configuré.',
        'debug' => 'chaque détail atterrit sur le disque, qui se remplit à un rythme calculable',
    ],

    'config-cache-fresh' => [
        'label' => 'Configuration en cache',
        'pass' => 'La configuration en cache est plus récente que .env.',
        'within_grace' => '.env a changé après la mise en cache de la configuration, il y a moins de :minutes minutes. Un déploiement dispose de ce délai pour la remettre en cache.',
        'fail' => 'L’application tourne sur une configuration antérieure à la dernière modification de .env.',
        'finding' => '.env a changé après la mise en cache de la configuration, ses nouvelles valeurs ne s’appliquent donc pas. Lance php artisan config:cache.',
        'not_cached' => 'La configuration n’est pas en cache, chaque requête lit donc .env et une modification s’applique aussitôt.',
        'no_env' => 'La configuration en cache est toute la configuration, et aucun .env ne se trouve à côté.',
    ],

    'queue-restart' => [
        'label' => 'Workers de file après le déploiement',
        'pass' => 'Les workers de file ont reçu l’ordre de redémarrer après le dernier déploiement.',
        'fail' => 'Les workers de file exécutent le code d’avant le dernier déploiement.',
        'fail_missing' => 'Les workers de file exécutent peut-être le code d’avant le dernier déploiement : aucun signal de redémarrage ne se trouve dans le stockage de cache.',
        'missing' => 'soit queue:restart n’a pas été exécuté après le déploiement, soit le cache a perdu le signal depuis, vidé par cache:clear ou optimize:clear, redémarré sans persistance ou évincé, et les workers ont redémarré quand il a disparu. Exécute php artisan reload, ou php artisan queue:restart, à la fin du script de déploiement, après php artisan preflight --deploy et après tout cache:clear ou optimize:clear.',
        'stale' => 'le dernier signal de redémarrage est antérieur au dernier déploiement. Exécute php artisan reload, ou php artisan queue:restart, à la fin du script de déploiement, après php artisan preflight --deploy.',
        'no_worker' => 'La connexion de file par défaut n’a aucun worker à redémarrer.',
        'no_deploy' => 'Non vérifié : aucun déploiement n’est enregistré. Ajoute php artisan preflight --deploy au script de déploiement, avant php artisan reload ou php artisan queue:restart.',
        'within_grace' => 'Le dernier déploiement a été enregistré il y a moins de :minutes minutes. Un déploiement dispose de ce délai pour redémarrer les workers de la file à sa fin.',
    ],

    'pending-migrations' => [
        'label' => 'Migrations en attente',
        'pass' => 'Toutes les migrations ont été exécutées.',
        'pass_skipped' => 'Toutes les migrations ont été exécutées, sauf :migrations, que l’application laisse de côté.',
        'fail' => 'Migrations non exécutées : :count. Le code est nouveau, le schéma ne l’est pas.',
        'pending' => 'n’a pas été exécutée',
        'no_migrator' => 'Non vérifié : l’application n’a pas de migrateur.',
    ],

    'writable-directories' => [
        'label' => 'Répertoires accessibles en écriture',
        'pass' => 'Chaque répertoire où Laravel écrit est accessible en écriture.',
        'fail' => 'Chemins où Laravel ne peut pas écrire sur :server, vérifié en tant que :user : :count. La première action d’un utilisateur qui écrit échoue.',
        'fail_unknown_user' => 'Chemins où Laravel ne peut pas écrire sur :server : :count. L’utilisateur sous lequel cette vérification s’exécute n’a pas pu être nommé. La première action d’un utilisateur qui écrit échoue.',
        'missing' => 'le répertoire est absent',
        'not_creatable' => 'le répertoire est absent, et le répertoire parent n’est pas accessible en écriture pour l’utilisateur qui exécute cette vérification, Laravel ne peut donc pas le créer',
        'read_only' => 'le répertoire n’est pas accessible en écriture pour l’utilisateur qui exécute cette vérification',
        'log_read_only' => 'le fichier journal le plus récent n’est pas accessible en écriture pour l’utilisateur qui exécute cette vérification, et une ligne qu’il journalise est perdue',
        'log_directory_read_only' => 'le répertoire du fichier journal le plus récent n’est pas accessible en écriture pour l’utilisateur qui exécute cette vérification, et le fichier du lendemain ne peut pas être créé',
    ],

    'storage-link' => [
        'label' => 'Lien de stockage',
        'pass' => 'Chaque lien de stockage configuré pointe là où il le doit.',
        'fail' => 'Les fichiers du disque public répondent 404.',
        'warn' => 'Le prochain fichier enregistré sur le disque public répondra 404.',
        'elsewhere' => 'le lien pointe ailleurs',
        'directory' => 'un vrai répertoire se trouve à la place du lien, et un fichier enregistré plus tard n’y apparaît jamais',
        'missing_with_files' => 'le lien est absent, et sa cible contient déjà des fichiers. Lance php artisan storage:link.',
        'missing' => 'le lien est absent. Lance php artisan storage:link.',
    ],

    'env-exposure' => [
        'label' => 'Secrets dans le système de fichiers',
        'pass' => 'Ni .env, ni la configuration en cache, ni auth.json ne sont ouverts à tous les utilisateurs du serveur, et la racine web ne contient ni .env ni .git.',
        'fail' => 'Fichiers qui livrent des secrets : :count.',
        'world_readable' => 'tout utilisateur du serveur peut le lire. Lance chmod o-rwx sur ce fichier. Si PHP-FPM le lit sans en être le propriétaire ni appartenir à son groupe, change d’abord le groupe, et ne lance chmod que si ce changement a réussi.',
        'world_writable' => 'tout utilisateur du serveur peut l’écrire. Lance chmod o-rwx sur ce fichier. Si PHP-FPM le lit sans en être le propriétaire ni appartenir à son groupe, change d’abord le groupe, et ne lance chmod que si ce changement a réussi.',
        'web_root' => 'il se trouve dans la racine web, où le serveur web peut le servir',
    ],

    'env-over-http' => [
        'label' => 'Secrets par HTTP',
        'pass' => 'Le site ne sert ni .env ni .git/config.',
        'fail' => 'Le site sert un fichier secret à quiconque le demande.',
        'served' => 'le site répond 200 avec le contenu du fichier',
        'off' => 'Non vérifié : savoir si le site sert .env demande une requête au site, et la sonde est désactivée. Active-la avec PRODUCTION_PREFLIGHT_HTTP_PROBE=true.',
        'no_url' => 'Non vérifié : app.url n’est pas une adresse http ou https à interroger.',
        'unanswered' => 'Non vérifié : le site n’a pas répondu.',
        'redirected' => 'Non vérifié : le site redirige la requête vers une autre adresse, et la sonde ne suit aucune redirection. Mets dans app.url l’adresse vers laquelle il redirige.',
        'moved' => 'redirigé vers :target',
    ],

    'dev-dependencies' => [
        'label' => 'Dépendances de développement',
        'pass' => 'Aucun paquet de développement n’est installé.',
        'fail' => 'Paquets de développement installés : :count.',
        'finding' => 'des lanceurs de tests, des débogueurs et des générateurs de code sont installés. Installe avec composer install --no-dev.',
        'unreadable' => 'Non vérifié : :path est illisible.',
    ],

    'optimized-autoloader' => [
        'label' => 'Autoloader optimisé',
        'pass' => 'L’autoloader est optimisé.',
        'warn' => 'L’autoloader cherche chaque classe sur le disque.',
        'finding' => 'installe avec composer install --optimize-autoloader',
        'unreadable' => 'Non vérifié : composer.json ou la table des classes de l’autoloader est illisible.',
    ],

    'php-version-parity' => [
        'label' => 'Version PHP du serveur web',
        'pass' => 'La ligne de commande et le serveur web utilisent PHP :cli.',
        'fail' => 'La ligne de commande utilise PHP :cli et le serveur web PHP :web.',
        'finding' => 'les migrations et les commandes planifiées tournent sous PHP :cli, l’application sous PHP :web',
        'unnamed' => 'Non vérifié : le PHP du serveur web est un binaire que cette vérification exécute, et aucun n’est indiqué. Définis PRODUCTION_PREFLIGHT_PHP_FPM, par exemple sur /usr/sbin/php-fpm8.4.',
        'no_processes' => 'Non vérifié : cet hôte ne permet pas de lancer un processus.',
        'unanswered' => 'Non vérifié : le binaire indiqué n’a signalé aucune version de PHP.',
        'web_request' => 'Non vérifié : une requête web tourne sous le PHP du serveur web, que la vérification comparerait à lui-même. La vérification répond en ligne de commande, comme lors de l’exécution planifiée de laravel-health.',
    ],

    'opcache' => [
        'label' => 'OPcache',
        'pass' => 'OPcache est activé et ne vérifie pas les modifications des fichiers.',
        'fail' => 'OPcache ne fonctionne pas dans le serveur web.',
        'warn' => 'OPcache vérifie les modifications de chaque fichier.',
        'not_loaded' => 'l’extension OPcache n’est pas chargée',
        'off' => 'OPcache est désactivé',
        'timestamps' => 'chaque requête vérifie si les fichiers ont changé. Désactive-le et recharge PHP à chaque déploiement.',
        'command_line' => 'Non vérifié : la ligne de commande a ses propres réglages OPcache. La vérification répond dans une requête web, comme le point d’accès de laravel-health avec des résultats frais.',
    ],

    'exception-arguments' => [
        'label' => 'Arguments dans les traces d’exceptions',
        'pass' => 'Les traces des exceptions en ligne de commande ne gardent aucun argument. PHP-FPM lit son propre php.ini et est jugé quand la vérification tourne dans une requête web.',
        'pass_web' => 'Les traces des exceptions du serveur web ne gardent aucun argument. La ligne de commande lit son propre php.ini et est jugée quand la vérification tourne en ligne de commande.',
        'fail' => 'Les traces des exceptions en ligne de commande gardent les arguments de chaque appel.',
        'fail_web' => 'Les traces des exceptions du serveur web gardent les arguments de chaque appel.',
        'finding' => 'Laravel journalise la trace de chaque exception signalée, et un secret court y figure en entier. Règle zend.exception_ignore_args = On dans le php.ini de la ligne de commande et de PHP-FPM, puis recharge PHP.',
    ],

];
