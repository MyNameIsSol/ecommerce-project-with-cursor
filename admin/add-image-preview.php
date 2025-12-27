<?php include 'header.php'; ?>
<main class="page-content">
    <div class="container container--flex">
        <div class="page-header">
            <h1 class="page-header__title">Add Product Preview Images</h1>
        </div>
        <div class="card add-product card--content-center">
            <div class="card__wrapper">
                <div class="card__container">
                    <form class="add-product__form" action="../scripts/image-preview-script.php" method="POST" enctype="multipart/form-data">
                        <div class="add-product__row">
                            <div class="add-product__right">
                                <div class="row row--md">
                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label">Select Product</label>
                                        <div class="input-group input-group--append">
                                            <select class="input js-input-select input--fluid" name="product_id" required>
                                                <option value="">Select a product</option>
                                                <?php
                                                // $conn = require_once '../scripts/connection.php';
                                                $sql = "SELECT product_id, name FROM products WHERE status='active' ORDER BY name";
                                                $result = $conn->query($sql);
                                                while($row = $result->fetch_assoc()) {
                                                    echo "<option value='" . $row['product_id'] . "'>" . 
                                                         htmlspecialchars($row['name']) . "</option>";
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

                                    <div class="col-12 form-group form-group--lg">
                                        <label class="form-label">Choose Image</label>
                                        <div class="input-group">
                                            <input class="input" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                                        </div>
                                    </div>

                                    <div class="add-product__submit">
                                        <div class="modal__footer-button">
                                            <button type="submit" class="button button--primary button--block" 
                                                    style="float: right; right: 0;">
                                                <span class="button__text">Add Image</span>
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

<?php $conn->close(); ?>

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