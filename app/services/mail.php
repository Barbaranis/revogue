<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

/**
 * ==========================================================
 * REVOGUE - SERVICE DE MESSAGERIE
 * ==========================================================
 *
 * Fonctionnalités :
 *
 * - Emails de bienvenue selon le rôle
 * - Confirmation de commande
 * - Suivi de livraison
 * - Notifications des dons
 * - Notifications des créations
 * - Alertes de sécurité
 * - Intégration du véritable logo Revogue
 * - Intégration des photos des produits
 *
 * Technologie : PHPMailer et Gmail SMTP.
 */

// Chargement des dépendances Composer
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';


/**
 * Recherche le logo officiel Revogue.
 */
function trouver_logo_revogue(): ?string
{
    // Chemin exact du logo officiel utilisé sur le site.
    $logo = dirname(__DIR__, 2) . '/public/Images/logo/logo.png';

    return is_file($logo) && is_readable($logo) ? $logo : null;
}


/**
 * Envoie un email HTML personnalisé.
 *
 * @param string $destinataire Adresse email
 * @param string $nom Nom du destinataire
 * @param string $sujet Sujet du message
 * @param string $contenu Contenu HTML
 * @param array $images Images supplémentaires à intégrer
 *
 * @return bool Résultat de l'envoi SMTP
 */
function envoyer_email(
    string $destinataire,
    string $nom,
    string $sujet,
    string $contenu,
    array $images = []
): bool {

    try {

        // ==========================================
        // 1. CHARGEMENT DE LA CONFIGURATION
        // ==========================================

        $racine = dirname(__DIR__, 2);

        $fichierConfig = $racine . '/config/mail.php';

        if (!is_file($fichierConfig)) {

            throw new RuntimeException(
                'Le fichier config/mail.php est introuvable.'
            );

        }

        $config = require $fichierConfig;

        if (!is_array($config)) {

            throw new RuntimeException(
                'Configuration SMTP invalide.'
            );

        }

        if (empty($config['enabled'])) {

            throw new RuntimeException(
                'La messagerie Revogue est désactivée.'
            );

        }



        // ==========================================
        // 2. VERIFICATION DE LA CONFIGURATION
        // ==========================================

        $champsObligatoires = [

            'host',
            'port',
            'username',
            'password',
            'from_email',
            'from_name',
            'reply_to'

        ];

        foreach ($champsObligatoires as $champ) {

            if (empty($config[$champ])) {

                throw new RuntimeException(
                    'Configuration SMTP manquante : ' . $champ
                );

            }

        }

        // Vérification du destinataire
        if (!filter_var(
            $destinataire,
            FILTER_VALIDATE_EMAIL
        )) {

            throw new RuntimeException(
                'Adresse email du destinataire invalide.'
            );

        }

        // Vérification de l'expéditeur
        if (!filter_var(
            $config['from_email'],
            FILTER_VALIDATE_EMAIL
        )) {

            throw new RuntimeException(
                'Adresse email de Revogue invalide.'
            );

        }

        // Mot de passe d'application Google
        $motDePasse = str_replace(
            ' ',
            '',
            (string) $config['password']
        );

        if (strlen($motDePasse) !== 16) {

            throw new RuntimeException(
                'Le mot de passe Google doit contenir 16 caractères.'
            );

        }


        // ==========================================
        // 3. INITIALISATION DE PHPMAILER
        // ==========================================

        $mail = new PHPMailer(true);

        $mail->isSMTP();

        $mail->Host = $config['host'];

        $mail->SMTPAuth = true;

        $mail->Username = $config['username'];

        $mail->Password = $motDePasse;

        // Connexion sécurisée STARTTLS
        $mail->SMTPSecure =
            PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = (int) $config['port'];

        $mail->Timeout = 20;


        // ==========================================
        // 4. ENCODAGE ET SECURITE
        // ==========================================

        $mail->CharSet = 'UTF-8';

        $mail->Encoding = 'base64';

        // Ne jamais afficher les identifiants SMTP
        $mail->SMTPDebug = 0;


        // ==========================================
        // 5. IDENTITE DE REVOGUE
        // ==========================================

        $mail->setFrom(

            $config['from_email'],

            $config['from_name']

        );

        $mail->addReplyTo(

            $config['reply_to'],

            'Service client Revogue'

        );


        // ==========================================
        // 6. DESTINATAIRE
        // ==========================================

        $mail->addAddress(

            $destinataire,

            $nom

        );


        // ==========================================
        // 7. LOGO OFFICIEL REVOGUE
        // ==========================================

        // Recherche du véritable logo du site
        $logo = trouver_logo_revogue();

        // Le logo est intégré directement dans l'email
        // grâce à son identifiant CID.
        if (str_contains($contenu, 'cid:logo_revogue')) {

            if ($logo !== null) {

                $mail->addEmbeddedImage(

                    $logo,

                    'logo_revogue',

                    'revogue-logo.png',

                    'base64',

                    'image/png'

                );

            } else {

                // Ne pas empêcher l'envoi si le logo manque.
                // Afficher le nom de la marque à la place.
                $contenu = preg_replace(
                    '~<img\b[^>]*src=["\']cid:logo_revogue["\'][^>]*>~i',
                    '<strong style="font-size:36px;">Revogue.</strong>',
                    $contenu
                ) ?? $contenu;

                error_log(
                    '[REVOGUE MAIL] Logo officiel introuvable.'
                );

                if (PHP_SAPI === 'cli') {

                    echo "[ATTENTION] Logo Revogue introuvable.\n";

                }

            }

        }


        // ==========================================
        // 8. IMAGES DES PRODUITS
        // ==========================================

        /**
         * Cette partie permettra d'intégrer les véritables
         * photos des articles achetés par le client.
         *
         * Exemple :
         *
         * [
         *     [
         *         'chemin' => '/chemin/photo.jpg',
         *         'cid' => 'produit_12',
         *         'nom' => 'photo.jpg'
         *     ]
         * ]
         *
         * Les chemins doivent être construits côté serveur,
         * jamais fournis directement par un utilisateur.
         */

        $typesAutorises = [

            'image/jpeg',

            'image/png',

            'image/gif',

            'image/webp'

        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        foreach ($images as $image) {

            $chemin = $image['chemin'] ?? '';

            $cid = $image['cid'] ?? '';

            $nomImage = $image['nom'] ?? 'produit.jpg';

            if (
                !is_string($chemin)
                || !is_string($cid)
                || !preg_match('/^[a-zA-Z0-9_-]+$/D', $cid)
                || $cid === 'logo_revogue'
                || !is_file($chemin)
                || !is_readable($chemin)
            ) {

                continue;

            }

            // Vérification du véritable type de fichier
            $typeMime = $finfo->file($chemin);

            if (!in_array(
                $typeMime,
                $typesAutorises,
                true
            )) {

                continue;

            }

            // Limite de 5 Mo par image
            if (filesize($chemin) > 5 * 1024 * 1024) {

                continue;

            }

            $mail->addEmbeddedImage(

                $chemin,

                $cid,

                basename($nomImage),

                'base64',

                $typeMime

            );

        }


        // ==========================================
        // 9. CONTENU DU MESSAGE
        // ==========================================

        $mail->isHTML(true);

        $mail->Subject = $sujet;

        $mail->Body = $contenu;

        // Version alternative en texte simple
        $mail->AltBody = trim(

            html_entity_decode(

                strip_tags($contenu),

                ENT_QUOTES | ENT_HTML5,

                'UTF-8'

            )

        );


        // ==========================================
        // 10. ENVOI DU MESSAGE
        // ==========================================

        return $mail->send();


    } catch (Throwable $exception) {

        // ==========================================
        // 11. GESTION DES ERREURS
        // ==========================================

        error_log(

            '[REVOGUE MAIL] '
            . $exception->getMessage()

        );

        // Affichage des erreurs uniquement en CLI
        if (PHP_SAPI === 'cli') {

            echo '[ERREUR SMTP] '
                . $exception->getMessage()
                . PHP_EOL;

        }

        // Ne pas interrompre le fonctionnement du site
        return false;

    }

}