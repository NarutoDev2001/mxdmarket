<?php
/**
 * Script d'insertion des 3 nouveaux produits
 * Exécutez ce script une fois pour insérer les produits
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();

try {
    // ============================================
    // Produit 1: Kinesiology Tape Sportstape
    // ============================================
    $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, short_description, price, old_price, stock, image, image2, image3, is_featured, is_active) VALUES (:cat, :name, :slug, :desc, :sdesc, :price, :oprice, :stock, :img, :img2, :img3, :feat, :active)");
    
    $stmt->execute([
        ':cat' => 3, // Sport & Récupération
        ':name' => 'Kinesiology Tape Sportstape - 5 cm × 5 m',
        ':slug' => 'kinesiology-tape-sportstape-5cm',
        ':desc' => 'Le Kinesiology Tape Sportstape est un ruban de maintien élastique conçu pour accompagner les mouvements naturels du corps. Il apporte un soutien musculaire et articulaire tout en permettant une liberté de mouvement complète.

Caractéristiques principales :
• Matériau respirant, souple et extensible
• Épouse parfaitement les mouvements du corps
• Offre un maintien confortable et durable
• Résiste à la transpiration et à l\'eau
• Peut être porté plusieurs jours sans gêner
• Facile à découper et à appliquer

Avantages :
• Soutient les muscles et les articulations
• Aide à réduire les tensions musculaires
• Améliore le confort pendant l\'effort
• Accompagne la récupération après le sport
• Convient aux sportifs et personnes actives

Applications :
Peut être utilisé sur différentes zones du corps : épaules, dos, genoux, chevilles, poignets et toutes autres articulations ayant besoin d\'un soutien adapté.

Contenu :
• Rouleau de 5 cm de largeur × 5 m de longueur
• Instructions d\'application incluses',
        ':sdesc' => 'Ruban de maintien élastique pour soutenir muscles et articulations avec liberté de mouvement',
        ':price' => 2500,
        ':oprice' => 5000,
        ':stock' => 50,
        ':img' => 'kinesiology-tape-1.jpg',
        ':img2' => 'kinesiology-tape-2.jpg',
        ':img3' => 'kinesiology-tape-3.jpg',
        ':feat' => 1,
        ':active' => 1
    ]);
    echo "✓ Produit 1 (Kinesiology Tape) inséré avec succès<br>";

    // ============================================
    // Produit 2: OneBotanic Maca 1500 mg
    // ============================================
    $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, short_description, price, old_price, stock, image, image2, image3, is_featured, is_active) VALUES (:cat, :name, :slug, :desc, :sdesc, :price, :oprice, :stock, :img, :img2, :img3, :feat, :active)");
    
    $stmt->execute([
        ':cat' => 1, // Énergie & Vitalité
        ':name' => 'OneBotanic Maca 1500 mg - Black, Red & Yellow Maca',
        ':slug' => 'onebotanic-maca-1500mg',
        ':desc' => 'OneBotanic Maca 1500 mg est un complément alimentaire à base de maca noire, rouge et jaune, enrichi en extrait de poivre noir pour une meilleure absorption. Cette formule est conçue pour soutenir l\'énergie, l\'endurance et le bien-être général.

Composition :
• 1500 mg de maca par portion
• Association de maca noire, rouge et jaune (fournit un spectre complet)
• Enrichi en extrait de poivre noir (95% pipérine)
• 60 capsules végétales par flacon
• Formule équilibrée et synergique

Avantages principaux :
✓ Aide à maintenir un bon niveau d\'énergie
✓ Contribue à améliorer la vitalité et l\'endurance
✓ Peut soutenir la libido et les performances sexuelles
✓ Favorise le bien-être reproductif chez l\'homme et la femme
✓ Aide à réduire la sensation de fatigue
✓ Soutient l\'équilibre hormonal naturel

Caractéristiques :
• Convient aux végétariens
• Sans OGM (Non-GMO Project Verified)
• Testé pour la pureté et la puissance
• Formule naturelle
• Format de capsule facile à prendre

Posologie recommandée :
2 capsules par jour avec un repas et un verre d\'eau. Peut être pris le matin ou dans l\'après-midi pour une énergie optimale.

Durée de traitement :
Une boîte de 60 capsules = environ 1 mois d\'utilisation (2 capsules/jour)',
        ':sdesc' => 'Complément alimentaire naturel 1500mg - Association Maca noire, rouge & jaune pour énergie et vitalité',
        ':price' => 12000,
        ':oprice' => 20000,
        ':stock' => 40,
        ':img' => 'onebotanic-maca-1.jpg',
        ':img2' => 'onebotanic-maca-2.jpg',
        ':img3' => 'onebotanic-maca-3.jpg',
        ':feat' => 1,
        ':active' => 1
    ]);
    echo "✓ Produit 2 (OneBotanic Maca) inséré avec succès<br>";

    // ============================================
    // Produit 3: Masque Lifting Affineur Visage
    // ============================================
    $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, short_description, price, old_price, stock, image, image2, image3, is_featured, is_active) VALUES (:cat, :name, :slug, :desc, :sdesc, :price, :oprice, :stock, :img, :img2, :img3, :feat, :active)");
    
    $stmt->execute([
        ':cat' => 2, // Soins du Visage
        ':name' => 'Masque Lifting Affineur Visage - Rose',
        ':slug' => 'masque-lifting-affineur-visage-rose',
        ':desc' => 'Obtenez un visage plus ferme et mieux défini grâce à ce masque lifting affineur visage. Conçu avec un tissu doux, extensible et respirant, il épouse parfaitement les contours du visage pour offrir un maintien confortable et efficace.

Avantages de ce masque :
✓ Aide à raffermir l\'apparence du visage
✓ Contribue à réduire l\'apparence du double menton
✓ Favorise un effet visage plus sculpté et définé
✓ Effet lifting visible et durable
✓ Résultats visibles dès les premières utilisations

Caractéristiques du produit :
• Matière : Tissu élastique respirant premium
• Couleur : Rose
• Design ergonomique qui épouse les contours du visage
• Réutilisable et durable (jusqu\'à 6 mois d\'utilisation)
• Léger et confortable
• Taille ajustable (sangles réglables)
• Convient à la plupart des formes de visage

Mode d\'utilisation :
1. Placez le masque autour du menton et des joues
2. Ajustez les sangles pour un maintien confortable (pas trop serré)
3. Portez-le 20 à 30 minutes par jour
4. Pour des résultats optimaux, utilisez quotidiennement

Entretien et nettoyage :
• Nettoyez le masque après chaque utilisation avec de l\'eau tiède et du savon doux
• Laissez-le sécher complètement avant le rangement
• Évitez les lave-linge et sèche-linge
• Rangez dans un endroit sec et frais

Résultats attendus :
Après utilisation régulière pendant 2-4 semaines :
• Contours du visage plus définis
• Apparence du double menton réduite
• Peau plus tonifiée et ferme
• Effet lifting et raffermissant visible

Idéal pour :
• Femmes souhaitant raffiner leurs traits
• Personnes insatisfaites du double menton
• Ceux qui cherchent un effet lifting naturel
• Routine beauté quotidienne
• Avant un événement important',
        ':sdesc' => 'Masque lifting réutilisable pour raffermir et affiner le visage - Effet double menton réduit',
        ':price' => 3000,
        ':oprice' => 6000,
        ':stock' => 35,
        ':img' => 'masque-lifting-1.jpg',
        ':img2' => 'masque-lifting-2.jpg',
        ':img3' => 'masque-lifting-3.jpg',
        ':feat' => 1,
        ':active' => 1
    ]);
    echo "✓ Produit 3 (Masque Lifting) inséré avec succès<br>";

    echo "<br><strong style='color: green; font-size: 16px;'>✓ Les 3 produits ont été insérés avec succès !</strong><br>";
    echo "<br><strong>Prochaine étape :</strong><br>";
    echo "Placez vos images dans le dossier <code>assets/uploads/</code> avec les noms suivants :<br>";
    echo "<ul>";
    echo "<li><strong>Produit 1 (Kinesiology Tape) :</strong><br>";
    echo "  - kinesiology-tape-1.jpg<br>";
    echo "  - kinesiology-tape-2.jpg<br>";
    echo "  - kinesiology-tape-3.jpg</li>";
    echo "<li><strong>Produit 2 (OneBotanic Maca) :</strong><br>";
    echo "  - onebotanic-maca-1.jpg<br>";
    echo "  - onebotanic-maca-2.jpg<br>";
    echo "  - onebotanic-maca-3.jpg</li>";
    echo "<li><strong>Produit 3 (Masque Lifting) :</strong><br>";
    echo "  - masque-lifting-1.jpg<br>";
    echo "  - masque-lifting-2.jpg<br>";
    echo "  - masque-lifting-3.jpg</li>";
    echo "</ul>";

} catch (Exception $e) {
    echo "<strong style='color: red;'>Erreur lors de l'insertion :</strong> " . htmlspecialchars($e->getMessage());
}

// Supprimer ce fichier après utilisation pour des raisons de sécurité
?>

<!DOCTYPE html>
<html>
<head>
    <title>Insertion des produits</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
        }
        ul {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        li {
            margin: 10px 0;
            line-height: 1.6;
        }
        code {
            background: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
</body>
</html>
