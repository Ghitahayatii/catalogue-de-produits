<?php
// Inclure la configuration de la base de données
require_once 'config/database.php';

// Traitement du formulaire d'ajout
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validation des données
        $reference = trim($_POST['reference']);
        $nom = trim($_POST['nom']);
        $description = trim($_POST['description']);
        $prix_ht = floatval($_POST['prix_ht']);
        $tva = floatval($_POST['tva']);
        $categorie_id = intval($_POST['categorie']);
        $fabricant_id = intval($_POST['fabricant']);
        $quantite_stock = intval($_POST['quantite_stock']);
        
        // Vérification des données requises
        if (empty($reference) || empty($nom) || empty($description) || $prix_ht <= 0 || $categorie_id <= 0 || $fabricant_id <= 0 || $quantite_stock < 0) {
            throw new Exception("Tous les champs obligatoires doivent être remplis correctement.");
        }
        
        // Gestion de l'upload d'image
        $image_path = 'images/default-product.jpg'; // Image par défaut
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_filename = uniqid() . '.' . $ext;
                $upload_dir = 'images/uploads/';
                
                // Créer le répertoire s'il n'existe pas
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $upload_path;
                }
            }
        }
        
        // Déterminer si le produit est en stock
        $en_stock = ($quantite_stock > 0) ? 1 : 0;
        
        // Commencer une transaction
        $pdo->beginTransaction();
        
        // Ajouter le produit
        $stmt = $pdo->prepare("
            INSERT INTO produits (reference, nom, description, prix_ht, tva, id_categorie, image, en_stock, quantite_stock, date_ajout)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$reference, $nom, $description, $prix_ht, $tva, $categorie_id, $image_path, $en_stock, $quantite_stock]);
        $produit_id = $pdo->lastInsertId();
        
        // Associer le fabricant au produit
        $stmt = $pdo->prepare("INSERT INTO produit_fabricant (id_produit, id_fabricant) VALUES (?, ?)");
        $stmt->execute([$produit_id, $fabricant_id]);
        
        // Ajouter les caractéristiques techniques si présentes
        if (isset($_POST['caracteristique_nom']) && isset($_POST['caracteristique_valeur'])) {
            $caracteristique_noms = $_POST['caracteristique_nom'];
            $caracteristique_valeurs = $_POST['caracteristique_valeur'];
            
            $stmt = $pdo->prepare("INSERT INTO caracteristiques (id_produit, nom, valeur) VALUES (?, ?, ?)");
            
            for ($i = 0; $i < count($caracteristique_noms); $i++) {
                if (!empty($caracteristique_noms[$i]) && !empty($caracteristique_valeurs[$i])) {
                    $stmt->execute([$produit_id, $caracteristique_noms[$i], $caracteristique_valeurs[$i]]);
                }
            }
        }
        
        // Valider la transaction
        $pdo->commit();
        
        $message = "Le produit a été ajouté avec succès !";
        $message_type = "success";
        // Rediriger vers la page d'accueil après 2 secondes
        header("refresh:2;url=index.php");
        
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        
        $message = "Erreur : " . $e->getMessage();
        $message_type = "danger";
    }
}

// Récupérer toutes les catégories pour le formulaire
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $message = "Erreur lors de la récupération des catégories : " . $e->getMessage();
    $message_type = "danger";
}

// Récupérer tous les fabricants pour le formulaire
try {
    $stmt = $pdo->query("SELECT * FROM fabricants ORDER BY nom");
    $fabricants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $message = "Erreur lors de la récupération des fabricants : " . $e->getMessage();
    $message_type = "danger";
}

// Inclure l'en-tête
include 'includes/header.php';
?>

<h1 class="mb-4">Ajouter un nouveau produit</h1>

<?php if (isset($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?>" role="alert">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="form-container mb-4">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" id="addProductForm" class="needs-validation" novalidate>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="reference" class="form-label">Référence <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="reference" name="reference" required>
                <div class="invalid-feedback">
                    Veuillez entrer une référence.
                </div>
            </div>
            
            <div class="col-md-6">
                <label for="categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
                <select class="form-select" id="categorie" name="categorie" required>
                    <option value="">Sélectionner une catégorie</option>
                    <?php foreach ($categories as $categorie): ?>
                        <option value="<?php echo $categorie['id']; ?>">
                            <?php echo htmlspecialchars($categorie['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">
                    Veuillez sélectionner une catégorie.
                </div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-12">
                <label for="nom" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nom" name="nom" required>
                <div class="invalid-feedback">
                    Veuillez entrer un nom pour le produit.
                </div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="fabricant" class="form-label">Fabricant <span class="text-danger">*</span></label>
                <select class="form-select" id="fabricant" name="fabricant" required>
                    <option value="">Sélectionner un fabricant</option>
                    <?php foreach ($fabricants as $fabricant): ?>
                        <option value="<?php echo $fabricant['id']; ?>">
                            <?php echo htmlspecialchars($fabricant['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">
                    Veuillez sélectionner un fabricant.
                </div>
            </div>
            <div class="col-md-6">
                <label for="quantite_stock" class="form-label">Quantité en stock <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="quantite_stock" name="quantite_stock" min="0" required>
                <div class="invalid-feedback">
                    Veuillez entrer une quantité valide.
                </div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="prix_ht" class="form-label">Prix HT <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" class="form-control" id="prix_ht" name="prix_ht" min="0.01" step="0.01" required>
                    <span class="input-group-text">€</span>
                    <div class="invalid-feedback">
                        Veuillez entrer un prix valide.
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <label for="tva" class="form-label">TVA (%) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="number" class="form-control" id="tva" name="tva" min="0" step="0.1" value="20.0" required>
                    <span class="input-group-text">%</span>
                    <div class="invalid-feedback">
                        Veuillez entrer un taux de TVA valide.
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
            <div class="invalid-feedback">
                Veuillez entrer une description.
            </div>
        </div>
        
        <div class="mb-3">
            <label for="image" class="form-label">Image du produit</label>
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
            <div class="form-text">Formats acceptés : JPG, JPEG, PNG, GIF. Si aucune image n'est fournie, une image par défaut sera utilisée.</div>
            <img id="imagePreview" src="#" alt="Aperçu de l'image" style="display: none; max-height: 200px; margin-top: 10px;" class="img-thumbnail">
        </div>
        
        <div class="mb-4">
            <h4>Caractéristiques techniques</h4>
            <div id="caracteristiques-container">
                <div class="row mb-2 caracteristique-row">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="caracteristique_nom[]" placeholder="Nom (ex: Écran)">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="caracteristique_valeur[]" placeholder="Valeur (ex: 6.7" AMOLED)">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-caracteristique">Supprimer</button>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" id="add-caracteristique">
                <i class="fas fa-plus me-1"></i> Ajouter une caractéristique
            </button>
        </div>
        
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary">Ajouter le produit</button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
// Script pour prévisualiser l'image
document.getElementById('image').addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const file = e.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Script pour ajouter/supprimer des caractéristiques techniques
document.getElementById('add-caracteristique').addEventListener('click', function() {
    const container = document.getElementById('caracteristiques-container');
    const newRow = document.createElement('div');
    newRow.className = 'row mb-2 caracteristique-row';
    newRow.innerHTML = `
        <div class="col-md-5">
            <input type="text" class="form-control" name="caracteristique_nom[]" placeholder="Nom (ex: Écran)">
        </div>
        <div class="col-md-5">
            <input type="text" class="form-control" name="caracteristique_valeur[]" placeholder="Valeur (ex: 6.7" AMOLED)">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-sm remove-caracteristique">Supprimer</button>
        </div>
    `;
    container.appendChild(newRow);
    
    // Ajouter l'événement de suppression au nouveau bouton
    newRow.querySelector('.remove-caracteristique').addEventListener('click', function() {
        container.removeChild(newRow);
    });
});

// Supprimer les caractéristiques existantes
document.addEventListener('click', function(e) {
    if (e.target && e.target.classList.contains('remove-caracteristique')) {
        const row = e.target.closest('.caracteristique-row');
        row.parentNode.removeChild(row);
    }
});

// Validation du formulaire
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Calculer le prix TTC en temps réel
document.getElementById('prix_ht').addEventListener('input', updatePrixTTC);
document.getElementById('tva').addEventListener('input', updatePrixTTC);

function updatePrixTTC() {
    const prixHT = parseFloat(document.getElementById('prix_ht').value) || 0;
    const tva = parseFloat(document.getElementById('tva').value) || 0;
    const prixTTC = prixHT * (1 + tva / 100);
    
    // Afficher le prix TTC si vous ajoutez un élément pour cela dans votre HTML
    // document.getElementById('prix_ttc').textContent = prixTTC.toFixed(2) + ' €';
}
</script>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>