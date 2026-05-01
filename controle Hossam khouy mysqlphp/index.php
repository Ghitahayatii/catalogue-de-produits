<?php
// Inclure la configuration de la base de données
require_once 'config/database.php';

// Récupérer toutes les catégories pour le filtre
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $message = "Erreur lors de la récupération des catégories : " . $e->getMessage();
    $message_type = "danger";
}

// Paramètres de filtrage et tri
$categorie_id = isset($_GET['categorie']) ? intval($_GET['categorie']) : 0;
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'asc';

// Construction de la requête SQL
$sql = "
    SELECT p.*, c.nom as categorie_nom
    FROM produits p
    JOIN categories c ON p.id_categorie = c.id
";

// Ajouter la condition de filtre si une catégorie est sélectionnée
if ($categorie_id > 0) {
    $sql .= " WHERE p.id_categorie = :categorie_id";
}

// Tri
$sql .= ($tri == 'desc') ? " ORDER BY p.nom DESC" : " ORDER BY p.nom ASC";

// Exécution de la requête
try {
    $stmt = $pdo->prepare($sql);

    if ($categorie_id > 0) {
        $stmt->bindParam(':categorie_id', $categorie_id, PDO::PARAM_INT);
    }

    $stmt->execute();
    $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $message = "Erreur lors de la récupération des produits : " . $e->getMessage();
    $message_type = "danger";
}

// Inclure l'en-tête
include 'includes/header.php';
?>

<div class="container">
    <div class="row mb-5 animate-on-scroll">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold">Notre catalogue de produits</h1>
            <p class="lead text-muted">Découvrez notre sélection de produits</p>
        </div>
    </div>

    <div class="filter-container mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form action="" method="get" class="d-flex">
                    <select name="categorie" class="form-select me-2">
                        <option value="0">Toutes les catégories</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?php echo $categorie['id']; ?>" <?php echo ($categorie_id == $categorie['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($categorie['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="tri" value="<?php echo $tri; ?>">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-2"></i>Filtrer</button>
                </form>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="btn-group">
                    <a href="?categorie=<?php echo $categorie_id; ?>&tri=asc" class="btn btn-outline-primary <?php echo ($tri == 'asc') ? 'active' : ''; ?>">
                        <i class="fas fa-sort-alpha-down me-1"></i> A-Z
                    </a>
                    <a href="?categorie=<?php echo $categorie_id; ?>&tri=desc" class="btn btn-outline-primary <?php echo ($tri == 'desc') ? 'active' : ''; ?>">
                        <i class="fas fa-sort-alpha-up me-1"></i> Z-A
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php if (empty($produits)): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i> Aucun produit trouvé.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($produits as $produit): ?>
                <div class="col animate-on-scroll">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($produit['image'] ?? ''); ?>" 
                             class="card-img-top" 
                             alt="Image de <?php echo htmlspecialchars($produit['nom']); ?>"
                             onerror="this.src='images/default-cover.jpg'">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($produit['nom']); ?></h5>
                            <p class="card-text"><i class="fas fa-bookmark me-1"></i> Catégorie: <span class="badge badge-genre"><?php echo htmlspecialchars($produit['categorie_nom']); ?></span></p>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars(substr($produit['description'], 0, 150)) . '...'); ?></p>
                            <p class="card-text"><strong>Prix:</strong> <?php echo htmlspecialchars($produit['prix_ht']); ?> €</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <button class="btn btn-sm btn-outline-primary btn-details" data-bs-toggle="modal" data-bs-target="#modalProduit<?php echo $produit['id']; ?>">Détails</button>
                        </div>
                    </div>
                </div>
                
                <!-- Modal pour chaque produit -->
                <div class="modal fade" id="modalProduit<?php echo $produit['id']; ?>" tabindex="-1" aria-labelledby="modalProduit<?php echo $produit['id']; ?>Label" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalProduit<?php echo $produit['id']; ?>Label"><?php echo htmlspecialchars($produit['nom']); ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="<?php echo htmlspecialchars($produit['image'] ?? ''); ?>" 
                                             class="img-fluid rounded" 
                                             alt="Image de <?php echo htmlspecialchars($produit['nom']); ?>"
                                             onerror="this.src='images/default-cover.jpg'">
                                    </div>
                                    <div class="col-md-8">
                                        <h4>Détails du produit</h4>
                                        <p><strong>Catégorie:</strong> <?php echo htmlspecialchars($produit['categorie_nom']); ?></p>
                                        <p><strong>Prix:</strong> <?php echo htmlspecialchars($produit['prix_ht']); ?> €</p>
                                        <h4 class="mt-4">Description</h4>
                                        <p><?php echo nl2br(htmlspecialchars($produit['description'])); ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// Inclure le pied de page
include 'includes/footer.php';
?>