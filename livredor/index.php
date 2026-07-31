<?php
// Informations pour se connecter à la base de données sur AwardSpace
$server = "localhost";
$port   = 3307;             
$user   = "root";
$passe  = "";
$base   = "livredor";
 
// Fonction qui nettoie un texte reçu du formulaire, pour éviter les
// problèmes de sécurité (code malveillant tapé dans un champ)
function nettoyer($x) {
    if ($x) {
        $x = trim($x);              // enlève les espaces au début/à la fin
        $x = stripslashes($x);      // enlève les antislashs inutiles
        $x = htmlspecialchars($x);  // transforme les caractères spéciaux (< > " ')
    }
    return $x;
}
 
// Connexion à la base de données
$con = new mysqli($server, $user, $passe, $base, $port);
if ($con->connect_errno) {
    // Si la connexion échoue, on arrête tout et on affiche l'erreur
    die("Echec de la connexion à MySQL : " . $con->connect_error);
}
 
$messageStatut = ""; // message qui sera affiché après l'envoi du formulaire
 
// On regarde si le formulaire vient d'être envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    // On récupère et on nettoie chaque champ du formulaire
    $nom     = nettoyer($_POST['nom']);
    $prenom  = nettoyer($_POST['prenom']);
    $email   = nettoyer($_POST['email']);
    $sujet   = nettoyer($_POST['sujet']);
    $message = nettoyer($_POST['message']);
 
    // On vérifie que l'email a un format correct (présence d'un @, etc.)
    $emailValide = filter_var($email, FILTER_VALIDATE_EMAIL);
 
    if (!$emailValide) {
        // Cas 1 : email invalide
        $messageStatut = "<div class='alert-erreur'>Adresse email invalide.</div>";
    } elseif (empty($nom) || empty($prenom) || empty($sujet) || empty($message)) {
        // Cas 2 : un champ obligatoire est vide
        $messageStatut = "<div class='alert-erreur'>Merci de remplir tous les champs.</div>";
    } else {
        // Cas 3 : tout est valide, on enregistre dans la base
        $stmt = $con->prepare("INSERT INTO avis (nom, prenom, email, sujet, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nom, $prenom, $email, $sujet, $message);
 
        if ($stmt->execute()) {
            $messageStatut = "<div class='alert-succes'>Merci $prenom, votre avis a bien été enregistré !</div>";
        } else {
            $messageStatut = "<div class='alert-erreur'>Erreur : " . $con->error . "</div>";
        }
        $stmt->close();
    }
}
?>
 
<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="author" content="Batoul EL HANAFI" />
    <meta
      name="description"
      content="Voyage à travers l'époque baroque : entre peinture, musique, architecture et littérature"
    />
    <meta
      name="keywords"
      content="baroque, art baroque, peinture baroque, musique baroque, architecture baroque, littérature baroque, Versailles, Le Caravage"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Voyage au coeur de la période baroque</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="style_or.css" />
  </head>
  <body>
    <header>
      <div class="haut">
        <h1>Voyage au coeur de la période baroque...</h1>
        <nav class="d-flex flex-wrap justify-content-center gap-2">
          <a href="#intro">Introduction</a>
          <a href="#peinture">Peinture</a>
          <a href="#musique"> Musique</a>
          <a href="#archi">Architecture</a>
          <a href="#litt">Littérature</a>
          <a href="#avis">Coup de coeur</a>
          <a href="#livredor">Livre d'or</a>
          <a href="#sources">Pour en savoir plus</a>
        </nav>
      </div>
    </header>
 
    <section>
      <div class="container">
         <div class="row" id="intro">
          <div class="col-md-8">
            <h2>Une petite introduciton</h2>
            <p>
              Le baroque est un mouvement artistique qui sétend de la fin du
              XVIe siècle jusqu'au milieu du XVIIIe siècle. Le style baroque a
              touché plusieurs domaines comme la musique, la peinture,
              l'architecture et sans oublier la littérature. Ce mouvement se
              caractèrise par le goût de l'exubérance, des émotions fortes, de
              la richesse décorative et, bien entendu, du dramatique. Né en
              Italie, dans des villes comme Rome ou Florence, il se diffuse
              ensuite dans toute l'Europe et influence profondément la culture
              occidentale. Le baroque n'est pas seulement un style artistique,
              c'est aussi une manière d'exprimer la grandeur, le pourvoir et les
              émotions intenses...
            </p>
          </div>
          <div class="col-md-4 text-center">
            <img
              src="images/versailles2.jpg"
              alt="Image du château de Versailles"
              width="300"
              class="img-fluid"
            />
          </div>
        </div>
        <div class="row" id="peinture">
          <div class="col-md-8 order-md-2">
            <h2>La peinture baroque</h2>
            <p>
              La peinture baroque se distingue par son réalisme, ses contrastes
              assez forts entre lumière et ombre (ce qu'on nomme le
              clair-obscur) et ses compositions très dynamiques et d'une grande
              complexité. Les artistes cherchent à créer des scènes vivantes,
              émotionnelles et dramatiques. Parmi les peintres les plus célèbres
              de cette époque, on retrouve Le Caravage, un grand "maître des
              ténèbres et génie du clair-obscur", Rubens, "l'un des plus grands
              maîtres de ce mouvement" ou encore Rembrandt qui était également
              un maître du clair-obscur et un très grand autoportraitiste. Leurs
              oeuvres cherchent à impressionner le spectateur.
            </p>
          </div>
          <div class="col-md-4 text-center order-md-1">
            <img
              src="images/Calling-of-st-matthew.jpg"
              alt="Tableau de Le Caravage"
              width="300"
              class="img-fluid"
            />
          </div>
        </div>

        <div class="row" id="musique">
          <h2>La musique baroque</h2>
          <p>
            La musique baroque est marqué par une grande expressivité et une
            richesse ornementale destinée à représenter les passions humaines.
            Elle repose souvent sur des instruments comme le clavecin, la flûte
            à bec, l'orgue, le luth ou encore la viole de gambe. C'est à cette
            période qu naissent l'opéra, le concerto et l'oratori. Parmi les
            grands compositeurs de cette époque, on retrouve Johann Sebastian
            Bach, François Couperin, Jean-Philippe Rameau ou encore Domenico
            Scarlatti.
          </p>
        </div>
        <div class="d-flex justify-content-center" id="video">
          <div class="ratio ratio-16x9">
            <iframe
              width="560"
              height="315"
              src="https://www.youtube.com/embed/HOstLd2p7J4"
              title="
François Couperin: Musette from Concerts Royaux - Voices of Music"
              allow="
                accelerometer;
                autoplay;
                clipboard-write;
                encrypted-media;
                gyroscope;
                picture-in-picture;
                web-share;
              "
              referrerpolicy="strict-origin-when-cross-origin"
              allowfullscreen
            >
            </iframe>
          </div>
        </div>

        <div class="row" id="archi">
          <div class="col-md-8">
            <h2>L'architecture baroque</h2>
            <p>
              L'architecture baroque est immédiatement reconnaissable par son
              exubérance, son usage "opulent et tourmenté" des matières et, bien
              sûr, son jeu d'ombre et de lumière. Elle utilise des courbes, des
              décorations très riches... Elle veut donner une forte impression
              de mouvement. "L'architecture baroque est un art du théâtre, de
              l'artifice, du trompe-l'oeil et des effets optiques." Comme
              exemples de cette esthétique, nous pouvons citer la basilique
              Saint Pierre, considérée comme la première réalisation baroque de
              l'histoire, ou encore le palais de Versailles.
            </p>
          </div>
          <div class="col-md-4 text-center">
            <img
              src="images/basilique_stpierre.jpg"
              alt="Photo de l'intérieur de la basilique St Pierre de Rome"
              width="300"
              class="img-fluid"
            />
          </div>
        </div>

        <div class="row" id="litt">
          <div class="col-md-8 order-md-2">
            <h2>La littérature baroque</h2>
            <p>
              La littérature baroque est marqué par les thèmes de l'illusion, du
              rêve, de la métamorphose, du mouvement et de l'instabilité. Les
              auteurs baroques mélangent ainsi le réel et l'illusoire, ce qui
              est vrai et ce qui est faux. La mort est l'un des thèmes de
              prédiléction des auteurs de cette période. Parmi les principaux
              auteurs baroque, nous pouvons citer Corneille, avec L'illusion
              comique, une oeuvre majeure qui répond à tous les critères de ce
              mouvement littéraire, ou encore William Shakespeare, avec cette
              oeuvre si connue qu'est Hamlet...
            </p>
          </div>
          <div class="col-md-4 text-center order-md-1">
            <img
              src="images/Shakespeares.jpg"
              alt="Manuscrit"
              width="300"
              class="img-fluid"
            />
          </div>
        </div>

        <div class="row" id="avis">
          <div class="col-md-8">
            <h2>Pourquoi j'ai choisi ce thème...</h2>
            <p>
              Cela fait maintenant plus de douze ans que je joue du clavecin et
              de la flûte à bec, des instruments emblématiques de l'époque
              baroque. Avec cette passion est venue, de manière assez naturelle,
              un grand intérêt pour l'histoire et les différentes formes d'art
              qui ont marqué cette période. A travers ce projet, j'ai soujaité
              partager une partie de cet univers qui me passionne en vous
              invitant à découvrir quelques-unes des oeuvres, des artistes et
              des caractèristiques les plus marquantes de la période baroque.
            </p>
          </div>
          <div class="col-md-4 text-center">
            <img
              src="images/clavecin.jpg"
              alt="Photo d'un clavecin"
              width="300"
              class="img-fluid"
            />
          </div>
        </div>
 
        <!-- Nouvelle section Livre d'or -->
        <div class="row" id="livredor">
          <div class="col-12">
            <h2>Livre d'or</h2>
            <p>Laissez un avis sur cette page...</p>
 
            <!-- Affiche le message de succès/erreur, s'il y en a un -->
            <?php echo $messageStatut; ?>
 
            <!-- Le formulaire : method="post" veut dire que les données sont envoyées de façon invisible dans l'URL  -->
            <form method="post" action="index.php" class="form-livredor">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="nom" class="form-label">Nom</label>
                  <input type="text" id="nom" name="nom" class="form-control" required maxlength="100" />
                </div>
                <div class="col-md-6 mb-3">
                  <label for="prenom" class="form-label">Prénom</label>
                  <input type="text" id="prenom" name="prenom" class="form-control" required maxlength="100" />
                </div>
              </div>
 
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" required maxlength="150" />
              </div>
 
              <div class="mb-3">
                <label for="sujet" class="form-label">Titre du message</label>
                <input type="text" id="sujet" name="sujet" class="form-control" required maxlength="150" />
              </div>
 
              <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
              </div>
 
              <button type="submit" class="btn btn-dore">Envoyer</button>
            </form>
 
            <!-- Relecture : on va chercher tous les avis déjà enregistrés et on les affiche un par un, du plus récent au plus ancien -->
            <div class="mt-4">
              <?php
              $resultat = $con->query("SELECT nom, prenom, sujet, message FROM avis ORDER BY id DESC");
              if ($resultat && $resultat->num_rows > 0) {
                  while ($ligne = $resultat->fetch_assoc()) {
                      echo "<div class='avis-item'>";
                      echo "<h5>" . htmlspecialchars($ligne['sujet']) . "</h5>";
                      echo "<p class='meta'>Par " . htmlspecialchars($ligne['prenom']) . " " . htmlspecialchars($ligne['nom']) . "</p>";
                      echo "<p>" . nl2br(htmlspecialchars($ligne['message'])) . "</p>";
                      echo "</div>";
                  }
              } else {
                  echo "<p>Aucun avis pour le moment.</p>";
              }
              ?>
            </div>
              <div id="sources" class="mt-4">
          <h2>Pour en savoir plus sur...</h2>
          <h5 class="mt-3">...l'époque baroque :</h5>
          <ul>
            <li>

                <a href="https://histoiredesarts.culture.gouv.fr/Mouvements-artistiques/Le-baroque"
                >Mouvements artistiques : Le baroque</a
              >
            </li>
            <li>

                <a href="https://www.beauxarts.com/grand-format/le-baroque-en-2-minutes/"
                >Le baroque en 2 minutes</a
              >
            </li>

            <li>
              <a href="https://fr.wikipedia.org/wiki/Baroque">Baroque</a>
            </li>
          </ul>

          <h5 class="mt-3">...la peinture baroque</h5>
          <ul>
            <li>
              <a href="https://fr.wikipedia.org/wiki/Peinture_baroque"
                >Peinture baroque</a
              >
            </li>

            <li>

                <a href="https://www.beauxarts.com/grand-format/caravage-etait-il-vraiment-un-dangereux-criminel-recidiviste-ses-secrets-decryptes/"
                >Le Caravage</a
              >
            </li>

            <li>
              <a href="https://www.musba-bordeaux.fr/pierre-paul-rubens"
                >Pierre Paul Rubens</a
              >
            </li>

            <li>

                <a href="https://www.beauxarts.com/grand-format/rembrandt-en-2-minutes/"
                >Rembrandt en 2 minutes</a
              >
            </li>
          </ul>

          <h5 class="mt-3">...la musique baroque :</h5>
          <ul>
            <li>

                <a href="https://essentiels.bnf.fr/fr/arts/musique/0bd2a412-50c6-4e05-87e6-550036a7a88a-baroque-et-classicisme-en-musique/article/27e2df5c-437f-4a74-8edc-3ebd0ec89243-musique-baroque"
                >La musique baroque</a
              >
            </li>

            <li>
              <a href="http://blog.lamaisondelacorde.com/musique-baroque/"
                >La musique baroque : un héritage remis au goût du jour !</a
              >
            </li>
          </ul>

          <h5 class="mt-3">...l'architecture baroque :</h5>
          <ul>
            <li>
              <a href="https://fr.wikipedia.org/wiki/Architecture_baroque"
                >Architecture baroque</a
              >
            </li>

            <li>

                <a href="https://www.admagazine.fr/article/architecture-baroque-regne-opulence"
                >Architecture baroque : tout savoir sur le règne de
                l'opulence</a
              >
            </li>
          </ul>

          <h5 class="mt-3">...la littérature baroque :</h5>
          <ul>
            <li>

                <a href="https://www.lalanguefrancaise.com/litterature/courant-litteraire/baroque"
                >Le baroque (XVIe - XVIIe siècles) – mouvement littéraire</a
              >
            </li>
          </ul>
        </div>
 
          </div>
        </div>
      </div>
    </section>
    <footer><p>© 2026 Mon site. Tous droits réservés</p></footer>
  </body>
</html>