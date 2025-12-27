<?php 
include "header.php"; 
?>

        <main class="page-content">
            <div class="container container--flex">
                <div class="page-header">
                    <h1 class="page-header__title">Add and Remove Category</h1>
                </div>
                <div class="page-tools">
                    <div class="page-tools__breadcrumbs">
                        <div class="breadcrumbs">
                            <div class="breadcrumbs__container">
                                <ol class="breadcrumbs__list">
                                    <li class="breadcrumbs__item">
                                        <a class="breadcrumbs__link" href="index.php">
                                            <svg class="icon-icon-home breadcrumbs__icon">
                                                <use xlink:href="#icon-home"></use>
                                            </svg>
                                            <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                                <use xlink:href="#icon-keyboard-right"></use>
                                            </svg>
                                        </a>
                                    </li>
                                    <li class="breadcrumbs__item disabled"><a class="breadcrumbs__link" href="#"><span>E-commerce</span>
                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                          <use xlink:href="#icon-keyboard-right"></use>
                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="products.php"><span>Products</span>
                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                          <use xlink:href="#icon-keyboard-right"></use>
                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Category</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row gutter-bottom-xl">
                    <div class="col-12 col-lg-7 col-xl-8">
                        <div class="card add-product card--content-center">
                            <div class="card__wrapper">
                                <div class="card__container">
                                    <form action="../scripts/category-script.php" method="POST" enctype="multipart/form-data">
                                        <div class="add-product">
                                            <div class="add-product__right">
                                                <div class="row row--md">

                                                    <div class="col-12 form-group form-group--lg">
                                                        <label class="form-label">Category Image (Optional)</label>
                                                        <div class="input-group">
                                                            <input class="input" type="file" name="image" accept="image/*">
                                                        </div>
                                                    </div>

                                                    <div class="col-12 form-group form-group--lg">
                                                        <label class="form-label">Category Name</label>
                                                        <div class="input-group">
                                                            <input class="input" type="text" name="name" placeholder="Category Name" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 form-group form-group--lg">
                                                        <label class="form-label">Description(Optional)</label>
                                                        <div class="input-group">
                                                            <textarea name="description" placeholder="Category Description" cols="50" rows="2" style="width: 100%; background-color: #f8fafb; border: none; border-radius: 5px; padding: 10px;"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="add-product__submit">
                                                        <div class="modal__footer-button">
                                                            <button type="submit" class="button button--primary button--block" style="float: right; right: 0;" ><span class="button__text">Add</span>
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

                    <div class="col-12 col-lg-5 col-xl-4 d-flex">
                        <div class="card card--right pb-0">
                            <div class="card__wrapper">
                                <div class="card__container">
                                    <div class="card__header">
                                        <div class="card__header-left">
                                            <h3 class="card__header-title">All Category</h3>
                                        </div>
                                    </div>
                                    <div class="card__body">
                                        <div class="card__transactions card__scrollbar scrollbar-thin scrollbar-visible" data-simplebar="data-simplebar">
                                            <div class="card-transactions">
                                                <?php
                                                // $conn = require_once '../scripts/connection.php';
                                                $sql = "SELECT * FROM categories ORDER BY created_at DESC";
                                                $result = $conn->query($sql);

                                                if ($result->num_rows > 0) {
                                                    while($row = $result->fetch_assoc()) {
                                                        $image_path = $row['image'] ? "../uploads/categories/".$row['image'] : "img/content/default-category.png";
                                                        ?>
                                                        <div class="card-transactions__item">
                                                            <div class="media-item media-item--medium">
                                                                <a class="media-item__icon color-red" href="#">
                                                                    <?php if(!$row['image']): ?>
                                                                        <div class="media-item__icon-text"><?php echo substr($row['name'], 0, 2); ?></div>
                                                                    <?php endif; ?>
                                                                    <img class="media-item__thumb" src="<?php echo $image_path; ?>"
                                                                        alt="<?php echo htmlspecialchars($row['name']); ?>">
                                                                </a>
                                                                <div class="media-item__right">
                                                                    <h5 class="media-item__title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                                                    <span class="card-transactions__time"><?php echo htmlspecialchars($row['description']); ?></span>
                                                                </div>
                                                            </div>
                                                            <div class="card-transactions__details">
                                                                <a class="text-sm text-grey link-under" href="../scripts/delete-category.php?id=<?php echo $row['category_id']; ?>">
                                                                    <span class="dropdown-items__link-icon text-danger">
                                                                        <svg class="icon-icon-trash">
                                                                            <use xlink:href="#icon-trash"></use>
                                                                        </svg>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <?php
                                                    }
                                                } else {
                                                    echo "<p class='text-center'>No categories found</p>";
                                                }
                                                $conn->close();
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
</body>

</html>