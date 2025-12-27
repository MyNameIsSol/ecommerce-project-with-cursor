<?php 
include 'header.php';

// Check if product ID is provided
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

// Get product details
$product_id = (int)$_GET['id'];
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category = c.name 
        WHERE p.product_id = ? AND p.status = 'active'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header("Location: dashboard.php");
    exit();
}

// Get product images
$images_sql = "SELECT * FROM product_images 
               WHERE product_id = ? AND status = 'active' 
               ORDER BY is_primary DESC";
$stmt = $conn->prepare($images_sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$images = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// If no additional images, use main product image
if (empty($images)) {
    $images = [[
        'image' => $product['image'],
        'is_primary' => 1
    ]];
}
?>

<main class="page-content">
    <div class="container container--flex">
        <div class="page-header">
            <h1 class="page-header__title">Product Details</h1>
        </div>
        
    <div class="page-tools">
        <div class="page-tools__breadcrumbs">
            <div class="breadcrumbs">
                <div class="breadcrumbs__container">
                    <ol class="breadcrumbs__list">
                        <li class="breadcrumbs__item">
                            <a class="breadcrumbs__link" href="index.html">
                                <svg class="icon-icon-home breadcrumbs__icon">
                                    <use xlink:href="#icon-home"></use>
                                </svg>
                                <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                    <use xlink:href="#icon-keyboard-right"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumbs__item disabled"><a class="breadcrumbs__link" href="#"><span>User</span>
                            <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                <use xlink:href="#icon-keyboard-right"></use>
                            </svg></a>
                                        </li>
                                        <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="products.html"><span>Products</span>
                            <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                <use xlink:href="#icon-keyboard-right"></use>
                            </svg></a>
                        </li>
                        <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Product Details</span>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

        <div class="card add-product card--content-center">
            <div class="card__wrapper">
                <div class="card__container">
                    <form class="add-product__form">
                        <div class="add-product__row">
                            <div class="add-product__slider js-lightbox-gallery" id="addProductSlider">
                                <div class="add-product__thumbs">
                                    <div class="add-product__thumbs-slider swiper-container">
                                        <div class="swiper-wrapper">
                                            <?php foreach($images as $image): ?>
                                            <div class="add-product__thumb swiper-slide">
                                                <img class="add-product__thumb-image swiper-lazy" 
                                                     src="../uploads/products/<?php echo htmlspecialchars($image['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="add-product__gallery">
                                    <div class="add-product__gallery-slider swiper-container">
                                        <div class="swiper-wrapper">
                                            <?php foreach($images as $image): ?>
                                            <a class="add-product__gallery-slide swiper-slide js-lightbox-link" 
                                               href="../uploads/products/<?php echo htmlspecialchars($image['image']); ?>" 
                                               data-pswp-srcset="../uploads/products/<?php echo htmlspecialchars($image['image']); ?>" 
                                               data-title="<?php echo htmlspecialchars($product['name']); ?>" 
                                               data-cropped="true" target="_blank">
                                                <img class="add-product__gallery-image" 
                                                     src="../uploads/products/<?php echo htmlspecialchars($image['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>">
                                            </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="add-product__right">
                                <div class="row row--md">
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label">Product Name</label>
                                        <div class="input-edito">
                                            <div class="js-description-edito">
                                                <?php echo htmlspecialchars($product['name']); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label">Description</label>
                                        <div class="input-edito">
                                            <div class="js-description-edito">
                                                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label">Category</label>
                                        <div class="input-edito">
                                            <div class="js-description-edito">
                                                <?php echo htmlspecialchars($product['category']); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 form-group form-group--lg">
                                        <label class="form-label">Price</label>
                                        <div class="input-edito">
                                            <div class="js-description-edito">
                                                $<?php echo number_format($product['price'], 2); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6 form-group form-group--lg">
                                        <label class="form-label">Stock</label>
                                        <div class="input-edito">
                                            <div class="js-description-edito">
                                                <?php echo htmlspecialchars($product['quantity']); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="add-product__submit">
                                        <div class="modal__footer-button">
                                            <button type="button" class="button button--primary button--block" 
                                                    onclick="addToCart(<?php echo $product['product_id']; ?>)">
                                                <span class="button__text">Add to Cart</span>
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
    <script src="js/photoswipe/photoswipe-lightbox.esm.min.js" type="module"></script>
    <script src="js/photoswipe/photoswipe.esm.min.js" type="module"></script>
    <script src="js/gsap/gsap.min.js"></script>
    <script src="js/gsap/ScrollToPlugin.min.js"></script>
    <script src="js/gsap/ScrollTrigger.min.js"></script>
    <script src="js/vendor.min.js"></script>
    <script src="js/common.js"></script>
    <script src="js/photoswipe/gallery.js" type="module"></script>
    <script>
        function addToCart(productId) {
            if (!productId) {
                alert('Invalid product');
                return;
            }

            fetch('../scripts/add-to-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + encodeURIComponent(productId)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Update cart count in header
                    let cartCount = document.querySelector('.header__tools-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count;
                    }
                    alert('Product added to cart successfully!');
                    // Refresh the page
                    location.reload();
                } else {
                    alert(data.message || 'Error adding product to cart');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding product to cart. Please try again.');
            });
        }
    </script>
</body>
</html>