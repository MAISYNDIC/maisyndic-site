<?php
/**
 * mäisyndic — signature des réponses automatiques, avec le logo à gauche.
 * La même est écrite dans l'application (app/Support/SignatureEmail.php) :
 * changer les deux ensemble.
 */

declare(strict_types=1);

const SIGNATURE_ADRESSE = '51 rue de Strasbourg, L-2561 Luxembourg';
const SIGNATURE_TELEPHONE = '+352 661 436 878';
const SIGNATURE_WHATSAPP = 'https://wa.me/352661436878';
const SIGNATURE_LOGO = __DIR__ . '/logo-signature.png';

/** Lignes de la signature. $immobilier : vente et location, qui relèvent aussi de l'autorisation d'agent immobilier. */
function signature_lignes(string $lang, bool $immobilier = false): array
{
    $t = [
        'fr' => ["L'équipe mäisyndic", 'Syndic de copropriété au Luxembourg', 'Du lundi au vendredi, 9 h – 12 h et 14 h – 18 h', 'Siège : ', 'TVA',
            "Autorisation d'établissement n° 10124351/3 (administrateur de biens – syndic de copropriété)",
            "Autorisations d'établissement n° 10124351/2 (agent immobilier) et 10124351/3 (administrateur de biens – syndic de copropriété)"],
        'de' => ['Ihr mäisyndic-Team', 'Syndic für Miteigentümergemeinschaften in Luxemburg', 'Montag bis Freitag, 9–12 Uhr und 14–18 Uhr', 'Sitz: ', 'MwSt.-Nr.',
            'Niederlassungsgenehmigung Nr. 10124351/3 (Immobilienverwalter – Syndic de copropriété)',
            'Niederlassungsgenehmigungen Nr. 10124351/2 (Immobilienmakler) und 10124351/3 (Immobilienverwalter – Syndic de copropriété)'],
        'en' => ['The mäisyndic team', 'Co-ownership syndic in Luxembourg', 'Monday to Friday, 9 am – 12 pm and 2 pm – 6 pm', 'Registered office: ', 'VAT',
            'Business permit no. 10124351/3 (property manager – syndic de copropriété)',
            'Business permits no. 10124351/2 (estate agent) and 10124351/3 (property manager – syndic de copropriété)'],
        'pt' => ['A equipa mäisyndic', 'Syndic de condomínio no Luxemburgo', 'Segunda a sexta, 9h–12h e 14h–18h', 'Sede: ', 'IVA',
            'Autorização de estabelecimento n.º 10124351/3 (administrador de bens – syndic de copropriété)',
            'Autorizações de estabelecimento n.º 10124351/2 (agente imobiliário) e 10124351/3 (administrador de bens – syndic de copropriété)'],
    ];
    $l = $t[$lang] ?? $t['fr'];
    return [
        'nom' => $l[0],
        'metier' => $l[1],
        'horaires' => $l[2],
        'societe' => 'BUSINESS EVOLUTION SARL · ' . $l[3] . SIGNATURE_ADRESSE . ' · RCS Luxembourg B251188 · ' . $l[4] . ' LU32737432',
        'autorisation' => $l[$immobilier ? 6 : 5],
        'deux_points' => isset($t[$lang]) && $lang !== 'fr' ? ': ' : ' : ',
    ];
}

/** Message complet en texte simple, pour les messageries qui n'affichent pas la mise en page. */
function message_texte(string $message, array $s): string
{
    return rtrim($message) . "\n\n" . implode("\n", [
        $s['nom'], $s['metier'], SIGNATURE_TELEPHONE . ' · WhatsApp' . $s['deux_points'] . SIGNATURE_WHATSAPP, TO_ADDRESS . ' · maisyndic.lu',
        SIGNATURE_ADRESSE, $s['horaires'], '', $s['societe'], $s['autorisation'],
    ]);
}

/** Message complet mis en page ; le logo est joint à l'e-mail (cid:logo), il s'affiche sans téléchargement. */
function message_html(string $message, array $s, string $lang): string
{
    $e = static fn (string $x): string => htmlspecialchars($x, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $police = "font-family:'Times New Roman',Times,serif;font-size:16px";
    $lien = 'color:#0B5FA5;text-decoration:underline';
    return '<!DOCTYPE html><html lang="' . $e($lang) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>'
        . '<body style="margin:0;padding:16px;' . $police . ';line-height:1.5"><div style="max-width:640px">'
        . nl2br($e(rtrim($message)), false)
        . '<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:20px;border-collapse:collapse"><tr>'
        . (is_readable(SIGNATURE_LOGO) ? '<td style="vertical-align:top;padding:0 14px 0 0"><img src="cid:logo@maisyndic.lu" width="56" height="56" alt="mäisyndic" style="display:block;border:0;width:56px;height:56px"></td>' : '')
        . '<td style="vertical-align:top;border-left:2px solid #0B5FA5;padding:0 0 0 14px;' . $police . ';line-height:20px">'
        . '<div style="line-height:19px"><strong>' . $e($s['nom']) . '</strong></div><div style="padding-bottom:5px">' . $e($s['metier']) . '</div>'
        . SIGNATURE_TELEPHONE . ' &nbsp;·&nbsp; <a href="' . SIGNATURE_WHATSAPP . '" style="' . $lien . '">WhatsApp</a><br>'
        . '<a href="mailto:' . TO_ADDRESS . '" style="' . $lien . '">' . TO_ADDRESS . '</a> &nbsp;·&nbsp; <a href="https://maisyndic.lu" style="' . $lien . '">maisyndic.lu</a><br>'
        . SIGNATURE_ADRESSE . '<br>' . $e($s['horaires']) . '</td></tr></table>'
        . '<p style="margin:11px 0 0;' . $police . ';line-height:15px">' . $e($s['societe']) . '<br>' . $e($s['autorisation']) . '</p>'
        . '</div></body></html>';
}
