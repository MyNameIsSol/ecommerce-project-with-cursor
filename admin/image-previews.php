<?php include 'header.php'; ?>
<main class="page-content">
    <div class="container">
        <div class="page-header">
            <h1 class="page-header__title">Products</h1>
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
                            <li class="breadcrumbs__item disabled">
                                <a class="breadcrumbs__link" href="#"><span>Products</span>
                                    <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="breadcrumbs__item active">
                                <span class="breadcrumbs__link">Image Previews</span>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="page-tools__right">
                <div class="page-tools__right-row">
                    <div class="page-tools__right-item">
                        <form class="toolbox__search" method="GET">
                            <div class="input-group input-group--white input-group--prepend">
                                <div class="input-group__prepend">
                                    <svg class="icon-icon-search">
                                        <use xlink:href="#icon-search"></use>
                                    </svg>
                                </div>
                                <input class="input" type="text" name="search" placeholder="Search product" 
                                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card__wrapper">
                <div class="card__container">
                    <div class="card__header">
                        <div class="card__header-left">
                            <h3 class="card__header-title">Product Image Previews</h3>
                        </div>
                    </div>
                    <div class="card__body">
                        <div class="card__transactions">
                            <?php
                            // $conn = require_once '../scripts/connection.php';
                            
                            // Build the query based on search
                            $search_condition = "";
                            $params = [];
                            $types = "";
                            
                            if (isset($_GET['search']) && !empty($_GET['search'])) {
                                $search = '%' . $_GET['search'] . '%';
                                $search_condition = "WHERE p.name LIKE ?";
                                $params[] = $search;
                                $types .= "s";
                            }

                            $sql = "SELECT pi.*, p.name as product_name 
                                   FROM product_images pi 
                                   JOIN products p ON pi.product_id = p.product_id 
                                   $search_condition 
                                   ORDER BY pi.created_at DESC";

                            $stmt = $conn->prepare($sql);
                            if (!empty($params)) {
                                $stmt->bind_param($types, ...$params);
                            }
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0):
                                while($image = $result->fetch_assoc()):
                            ?>
                            <div class="card-transactions__item">
                                <div class="media-item media-item--medium">
                                    <a class="media-item__icon color-red" href="#">
                                        <img class="media-item__thumb" 
                                             src="../uploads/products/<?php echo htmlspecialchars($image['image']); ?>"
                                             alt="<?php echo htmlspecialchars($image['product_name']); ?>">
                                    </a>
                                    <div class="media-item__right">
                                        <h5 class="media-item__title"><?php echo htmlspecialchars($image['product_name']); ?></h5>
                                        <span class="card-transactions__time">
                                            <?php echo date('d M Y', strtotime($image['created_at'])); ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-transactions__details">
                                    <a href="../scripts/delete-product-image.php?id=<?php echo $image['image_id']; ?>" 
                                       class="text-sm text-grey link-under"
                                       onclick="return confirm('Are you sure you want to delete this image?');">
                                        <span class="dropdown-items__link-icon text-danger">
                                            <svg class="icon-icon-trash">
                                                <use xlink:href="#icon-trash"></use>
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <?php 
                                endwhile;
                            else:
                            ?>
                            <div class="card-transactions__item">
                                <p class="text-center">No images found</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php $conn->close(); ?>

</div>
    

    <script src="js/photoswipe/photoswipe-lightbox.esm.min.js" type="module"></script>
    <script src="js/photoswipe/photoswipe.esm.min.js" type="module"></script>
    <script src="js/gsap/gsap.min.js"></script>
    <script src="js/gsap/ScrollToPlugin.min.js"></script>
    <script src="js/gsap/ScrollTrigger.min.js"></script>
    <script src="js/vendor.min.js"></script>
    <script src="js/common.js"></script>
</body>