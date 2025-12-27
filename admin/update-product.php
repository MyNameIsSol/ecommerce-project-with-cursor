<?php 
include 'header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$product_id) {
    header("Location: products.php");
    exit();
}

// Fetch product details
// $conn = require_once '../scripts/connection.php';
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit();
}
?>

        <main class="page-content">
            <div class="container container--flex">
                <div class="page-header">
                    <h1 class="page-header__title">Update Product</h1>
                </div>

                <div class="card add-product card--content-center">
                    <div class="card__wrapper">
                        <div class="card__container">
                            <form class="add-product__form" action="../scripts/update-product-script.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                
                                <div class="add-product__row">
                                    <div class="add-product__right">
                                        <div class="row row--md">
                                            <!-- Current Image Display -->
                                            <div class="col-6 form-group form-group--lg">
                                                <label class="form-label">Current Image</label>
                                                <div class="media-item media-item--medium">
                                                    <img class="media-item__thumb" style="width: 100px; height: auto;" src="../uploads/products/<?php echo $product['image']; ?>" 
                                                        alt="<?php echo $product['name']; ?>">
                                                </div>
                                            </div>

                                            <!-- New Image Upload -->
                                            <div class="col-6 form-group form-group--lg">
                                                <label class="form-label">Change Image</label>
                                                <div class="input-group">
                                                    <input class="input" type="file" name="image" accept="image/*">
                                                </div>
                                            </div>

                                            <!-- Product Name -->
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Product Name</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="name" 
                                                        value="<?php echo htmlspecialchars($product['name']); ?>" required>
                                                </div>
                                            </div>

                                            <!-- Description -->
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Description</label>
                                                <div class="input-editor">
                                                    <textarea name="description" rows="4" style="width: 100%; background-color: #f8fafb; border: none; border-radius: 5px; padding: 10px;" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                                                </div>
                                            </div>

                                            <!-- Category -->
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Category</label>
                                                <div class="input-group input-group--append">
                                                    <select class="input js-input-select input--fluid" name="category" required>
                                                        <?php
                                                        $cat_sql = "SELECT name FROM categories WHERE status='active'";
                                                        $cat_result = $conn->query($cat_sql);
                                                        while($cat = $cat_result->fetch_assoc()) {
                                                            $selected = ($cat['name'] == $product['category']) ? 'selected' : '';
                                                            echo "<option value='" . htmlspecialchars($cat['name']) . "' $selected>" 
                                                                . htmlspecialchars($cat['name']) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="input-group__arrow">
                                                        <svg class="icon-icon-keyboard-down">
                                                            <use xlink:href="#icon-keyboard-down"></use>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="col-12 col-md-6 form-group form-group--lg">
                                                <label class="form-label">Price</label>
                                                <div class="input-group input-group--prepend">
                                                    <div class="input-group__prepend">
                                                        <span class="input-group__symbol">$</span>
                                                    </div>
                                                    <input class="input" type="number" name="price" min="0" max="999999999" 
                                                        step="0.01" value="<?php echo $product['price']; ?>" required>
                                                </div>
                                            </div>

                                            <!-- Quantity -->
                                            <div class="col-12 col-md-6 form-group form-group--lg">
                                                <label class="form-label">Quantity</label>
                                                <div class="input-group input-group--prepend">
                                                    <div class="input-group__prepend">
                                                        <span class="input-group__symbol">#</span>
                                                    </div>
                                                    <input class="input" type="number" name="quantity" min="0" max="100" 
                                                        value="<?php echo $product['quantity']; ?>" required>
                                                </div>
                                            </div>

                                            <!-- Status -->
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Status</label>
                                                <div class="input-group input-group--append">
                                                    <select class="input js-input-select input--fluid" name="status" required>
                                                        <?php
                                                        // Define available statuses
                                                        $statuses = array('active', 'inactive');
                                                        foreach($statuses as $status) {
                                                            $selected = ($status == $product['status']) ? 'selected' : '';
                                                            echo "<option value='" . htmlspecialchars($status) . "' $selected>" 
                                                                . ucfirst(htmlspecialchars($status)) . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <span class="input-group__arrow">
                                                        <svg class="icon-icon-keyboard-down">
                                                            <use xlink:href="#icon-keyboard-down"></use>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="add-product__submit">
                                                <div class="modal__footer-button">
                                                    <button type="submit" class="button button--primary button--block" 
                                                            style="float: right; right: 0;">
                                                        <span class="button__text">Update Product</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    </div>


    <div class="modal modal-compact modal-success" id="addProductSuccess">
        <div class="modal__overlay" data-dismiss="modal"></div>
        <div class="modal__wrap">
            <div class="modal__window">
                <div class="modal__content">
                    <div class="modal__body">
                        <div class="modal__container">
                            <img class="modal-success__icon" src="img/content/checked-success.svg" alt="#">
                            <h4 class="modal-success__title">Product was added</h4>
                        </div>
                    </div>
                    <div class="modal-compact__buttons">
                        <div class="modal-compact__button-item">
                            <button class="modal-compact__button button" data-dismiss="modal" data-modal="#addProduct"><span class="button__text">Add new product</span>
                            </button>
                        </div>
                        <div class="modal-compact__button-item">
                            <button class="modal-compact__button button" data-dismiss="modal"><span class="button__text">Close</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <script src="js/photoswipe/photoswipe-lightbox.esm.min.js" type="module"></script>
    <script src="js/photoswipe/photoswipe.esm.min.js" type="module"></script>
    <script src="js/gsap/gsap.min.js"></script>
    <script src="js/gsap/ScrollToPlugin.min.js"></script>
    <script src="js/gsap/ScrollTrigger.min.js"></script>
    <script src="js/vendor.min.js"></script>
    <script src="js/common.js"></script>
    <script src="js/photoswipe/gallery.js" type="module"></script>
</body>

</html>