<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
     <title>Portfolio</title>
     <link rel="stylesheet" href="css/Style.css">
   </head>
   <body>
     <?php include "inc/menu.php"; ?>
      <h1 class="titre-page">Liste de mes projets</h1>
      <div class="projet">
        <h2>Partie SLAM : le site web de TechSolutions</h2>
        <p>J'ai créé le site internet de TechSolutions, une entreprise de services informatiques de 50 personnes, avec PHP, HTML, CSS et une base de données MySQL.</p>
        <ul>
          <li><strong>Site vitrine :</strong> pages Accueil, Services, L'Entreprise, Actualités et Contact, avec un menu et un pied de page communs à toutes les pages.</li>
          <li><strong>Formulaire de contact :</strong> les messages des visiteurs sont enregistrés dans la base de données, puis lus et supprimés par les salariés connectés.</li>
          <li><strong>Connexion sécurisée :</strong> un espace salariés et un espace clients, avec des sessions PHP et des mots de passe chiffrés (<code>password_hash</code> et <code>password_verify</code>).</li>
          <li><strong>Gestion des comptes :</strong> l'administrateur peut ajouter et supprimer les comptes des salariés ; un client peut créer son compte, voir ses informations et supprimer son compte.</li>
          <li><strong>Base de données :</strong> trois tables (utilisateurs, clients, messages) et des requêtes préparées avec PDO pour se protéger des injections SQL.</li>
        </ul>
         <p class="documents">
          <a class="bouton-pdf" href="documents/TechSolutions Index.pdf" target="_blank">Voir le site web (PDF)</a>
         </p>
      </div>

      <div class="projet">
        <h2>Partie SISR : Infrastructure informatique de TechSolutions</h2>
        <p>J'ai proposé une infrastructure informatique complète pour les sept départements de TechSolutions : les postes de travail, les logiciels, le réseau et la cybersécurité.</p>
        <ul>
          <li><strong>50 postes en trois profils :</strong> bureautique (25 postes), développement et infrastructure (20 postes) et création UX/UI (5 postes), plus un ordinateur portable pour chacun des 5 membres de la Direction.</li>
          <li><strong>Des composants communs :</strong> même carte mère, même boîtier et même alimentation sur tous les postes, choisis sur LDLC, pour simplifier la maintenance.</li>
          <li><strong>Un poste adapté :</strong> pour un employé malvoyant du support client, avec un clavier à gros caractères, un bras d'écran, un logiciel d'agrandissement (ZoomText) et un lecteur d'écran (NVDA).</li>
          <li><strong>Logiciels :</strong> Windows 11 Pro, Microsoft 365 et l'antivirus Bitdefender GravityZone sur tous les postes.</li>
          <li><strong>Réseau :</strong> câblage Ethernet en étoile, découpage en 6 VLAN, pare-feu, switchs PoE, bornes Wi-Fi 6, NAS pour les fichiers et onduleur.</li>
          <li><strong>Cybersécurité :</strong> authentification à deux facteurs, chiffrement BitLocker, VPN pour les portables, sauvegardes 3-2-1 et respect du RGPD.</li>
          <li><strong>Devis n°67 :</strong> 82 759,99 € HT pour l'ensemble des postes, construit à partir de mon catalogue de composants.</li>
        </ul>
        <p>
          <a class="bouton-pdf" href="documents/devis_TechSolutions.pdf" target="_blank">Voir le devis (PDF)</a>
          <a class="bouton-pdf" href="documents/catalogue_TechSolutions.pdf" target="_blank">Voir le catalogue (PDF)</a>
        </p>
      </div>

      </body>
 </html>