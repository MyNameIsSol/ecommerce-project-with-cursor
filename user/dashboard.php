<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';

function getPaginationUrl($page) {
    $params = $_GET;
    $params['page'] = $page;
    return '?' . http_build_query($params);
}
?>

<link rel="stylesheet" href="../plugins/animate/animate.css">
        <main class="page-content">
            <div class="container">
                <style>
                    .new-slider1{
                        height: auto;
                        max-width: 100%;
                    }
                    .new-slider1 img{
                        width: 100%;
                        vertical-align: middle;
                    }
                    .new-banner1,.new-banner2,.new-banner3{
                        max-width: 100%;
                    }
                    .new-banner1 img,.new-banner2 img,.new-banner3 img{
                        width: 100%;
                        vertical-align: middle;
                    }
                    @media screen and (max-width:767px){
                        .col-xs-6{
                        width: 50%;
                    }
                    }
                    @media screen and (max-width:767px){
                        .new-top-banner{
                            display: none !important;
                        }
                        .new-bottom-banner{
                            display: block !important;
                        }
                        .new-bottom-banner .new-banner1{
                            padding: 0 30px;
                        }
                    }

                    .product-img{
                        max-width: 100%;
                        height: auto;
                        padding-bottom: 20px;
                        text-align: center;
                        /* border: 1px solid; */
                    }
                    .product-img img{
                        width: 100%;
                        vertical-align: middle;
                    }
                    .product-data,.product-button{
                        text-align: center;
                    }
                    
                </style>

                <section class="section">
                    <div class="section__title d-none">
                        <h2>Section</h2>
                    </div>
                    <div class="row justify-content-center gutter-bottom-xl">
                        <div class="col-12 col-md-8 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="400ms">
                            <div class="new-slider1">
                                <img src="img/content/ex-image/slideshow1.jpg" alt="slider1 image">
                            </div>
                        </div>

                        <div class="d-none new-top-banner d-sm-block d-lg-none d-xl-none col-md-4 ">
                        <div class="new-banner1 ">
                            <div class="row">
                                <div class="col-12 pb-2 wow fadeInUp" data-wow-delay="600ms">
                                    <div class="new-banner2">
                                        <img src="img/content/ex-image/banner2.jpg" alt="new banner2 image">
                                    </div>
                                </div>
                                <div class="col-12 pt-2 wow fadeInUp" data-wow-delay="800ms">
                                    <div class="new-banner3">
                                        <img src="img/content/ex-image/banner3.jpg" alt="new banner3 image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                        <div class="d-none d-lg-block d-xl-block col-12 col-lg-6 col-xl-6">
                            <div class="new-banner1 pb-2 wow fadeInUp" data-wow-delay="400ms">
                                <img src="img/content/ex-image/banner1.jpg" alt="new banner1 image">
                            </div>
                            <div class="new-banner1 pt-2">
                                <div class="row">
                                    <div class="col-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="600ms">
                                        <div class="new-banner2">
                                            <img src="img/content/ex-image/banner2.jpg" alt="new banner2 image">
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="800ms">
                                        <div class="new-banner3">
                                            <img src="img/content/ex-image/banner3.jpg" alt="new banner3 image">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-none new-bottom-banner col-12 wow fadeInUp" data-wow-delay="600ms">
                            <div class="new-banner1 pb-2">
                                <img src="img/content/ex-image/banner1.jpg" alt="new banner1 image">
                            </div>
                        </div>

                    </div>
                </section>

                <div class="page-header">
                    <h1 class="page-header__title">Products</h1>
                </div>
            
                <div class="toolbox">
                    <div class="toolbox__row row gutter-bottom-xs">
                        <div class="toolbox__left col-12 col-lg">
                            <div class="toolbox__left-row row row--xs gutter-bottom-xs">
                               
                                <div class="form-group form-group--inline col col-sm-auto">
                                    <div class="input-group input-group--white input-group--append">
                                        <select class="input js-input-sel" name="category" id="category-filter">
                                            <option value="" selected="selected">All Categories</option>
                                            <?php
                                            // Get categories from database
                                            $cat_sql = "SELECT * FROM categories WHERE status = 'active'";
                                            $cat_result = $conn->query($cat_sql);
                                            
                                            while($category = $cat_result->fetch_assoc()) {
                                                $selected = isset($_GET['category']) && $_GET['category'] == $category['name'] ? 'selected' : '';
                                                echo "<option value='" . htmlspecialchars($category['name']) . "' $selected>" . 
                                                     htmlspecialchars($category['name']) . "</option>";
                                            }
                                            ?>
                                        </select>
                                        <!-- <span class="input-group__arrow">
                                            <svg class="icon-icon-keyboard-down">
                                                <use xlink:href="#icon-keyboard-down"></use>
                                            </svg>
                                        </span> -->
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="toolbox__right col-12 col-lg-auto">
                            <div class="toolbox__right-row row row--xs flex-nowrap">
                                <div class="col col-lg-auto">
                                    <form class="toolbox__search" method="GET">
                                        <div class="input-group input-group--white input-group--prepend">
                                            <div class="input-group__prepend">
                                                <svg class="icon-icon-search">
                                                    <use xlink:href="#icon-search"></use>
                                                </svg>
                                            </div>
                                            <input class="input" type="text" name="search" 
                                                   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                                                   placeholder="Search product">
                                            <!-- Preserve other filters when searching -->
                                            <?php if(isset($_GET['category'])): ?>
                                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($_GET['category']); ?>">
                                            <?php endif; ?>
                                        </div>
                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

                <section class="sectio">
                    <div class="all-product">
                        <div class="table-wrapper tab-content">
                            <div class="row">
                            <?php
                                // Build the WHERE clause
                                $where_conditions = ["status = 'active'"];
                                $params = [];
                                $types = "";

                                // Category filter
                                if (isset($_GET['category']) && !empty($_GET['category'])) {
                                    $where_conditions[] = "category = ?";
                                    $params[] = $_GET['category'];
                                    $types .= "s";
                                }

                                // Search filter
                                if (isset($_GET['search']) && !empty($_GET['search'])) {
                                    $where_conditions[] = "(name LIKE ? OR description LIKE ?)";
                                    $search_term = "%" . $_GET['search'] . "%";
                                    $params[] = $search_term;
                                    $params[] = $search_term;
                                    $types .= "ss";
                                }

                                // Combine all conditions
                                $where_clause = implode(" AND ", $where_conditions);

                                // Pagination
                                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                $products_per_page = 10;
                                $offset = ($page - 1) * $products_per_page;

                                // Get total count for pagination
                                $count_sql = "SELECT COUNT(*) as total FROM products WHERE " . $where_clause;
                                $stmt = $conn->prepare($count_sql);
                                if (!empty($params)) {
                                    $stmt->bind_param($types, ...$params);
                                }
                                $stmt->execute();
                                $total_result = $stmt->get_result();
                                $total_row = $total_result->fetch_assoc();
                                $total_products = $total_row['total'];
                                $total_pages = ceil($total_products / $products_per_page);

                                // Get products
                                $sql = "SELECT * FROM products WHERE " . $where_clause . " LIMIT ? OFFSET ?";
                                $stmt = $conn->prepare($sql);

                                // Add pagination parameters
                                $types .= "ii";
                                $params[] = $products_per_page;
                                $params[] = $offset;

                                if (!empty($params)) {
                                    $stmt->bind_param($types, ...$params);
                                }
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while($product = $result->fetch_assoc()) {
                                        ?>
                                        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-4 col-xl-3 pb-5 wow fadeInUp" data-wow-delay="400ms">
                                            <div class="product-img">
                                                <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                            </div>
                                            <div class="product-data">
                                                <ul class="customer-wish-list__params">
                                                    <li><b><?php echo htmlspecialchars($product['name']); ?></b></li>
                                                    <li>$<?php echo number_format($product['price'], 2); ?></li>
                                                </ul>
                                            </div>
                                            <div class="product-button">
                                                <a href="product-details.php?id=<?php echo $product['product_id']; ?>" class="btn btn-dark">View Details</a>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <div class="col-12 text-center">
                                        <p>No products found</p>
                                    </div>
                                    <?php
                                }
                                ?>



                            </div>

                            <div class="table-wrapper__footer">
                                <?php 
                                // Get total number of products
                                $total_sql = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
                                $total_result = $conn->query($total_sql);
                                $total_row = $total_result->fetch_assoc();
                                $total_products = $total_row['total'];
                                
                                // Calculate pagination
                                $products_per_page = 10;
                                $total_pages = ceil($total_products / $products_per_page);
                                $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                $offset = ($current_page - 1) * $products_per_page;
                                ?>
                                
                                <div class="row">
                                    <div class="table-wrapper__show-result col text-grey">
                                        <div class="d-none d-sm-block">
                                            <span class="d-none d-sm-inline-block">Showing</span> 
                                            <?php echo $offset + 1; ?> to <?php echo min($offset + $products_per_page, $total_products); ?> 
                                            <span class="d-none d-sm-inline-block">of <?php echo $total_products; ?> items</span>
                                        </div>
                                    </div>
                                    <div class="table-wrapper__pagination col-auto">
                                        <div class="d-none d-sm-block">
                                            <ol class="pagination">
                                                <?php if ($current_page > 1): ?>
                                                <li class="pagination__item">
                                                    <a class="pagination__arrow pagination__arrow--prev" href="<?php echo getPaginationUrl($current_page - 1); ?>">
                                                        <svg class="icon-icon-keyboard-left">
                                                            <use xlink:href="#icon-keyboard-left"></use>
                                                        </svg>
                                                    </a>
                                                </li>
                                                <?php endif; ?>

                                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                                <li class="pagination__item <?php echo $i === $current_page ? 'active' : ''; ?>">
                                                    <a class="pagination__link" href="<?php echo getPaginationUrl($i); ?>">
                                                        <?php echo $i; ?>
                                                    </a>
                                                </li>
                                                <?php endfor; ?>

                                                <?php if ($current_page < $total_pages): ?>
                                                <li class="pagination__item">
                                                    <a class="pagination__arrow pagination__arrow--next" href="<?php echo getPaginationUrl($current_page + 1); ?>">
                                                        <svg class="icon-icon-keyboard-right">
                                                            <use xlink:href="#icon-keyboard-right"></use>
                                                        </svg>
                                                    </a>
                                                </li>
                                                <?php endif; ?>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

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
    <script src="js/wow.js"></script>
    <script>
    document.getElementById('category-filter').addEventListener('change', function() {
        // Get the current URL and remove any existing query string
        let baseUrl = window.location.href.split('?')[0];
        let params = [];
        
        // Add category if selected
        if (this.value) {
            params.push('category=' + encodeURIComponent(this.value));
        }
        
        // Preserve search parameter if it exists
        let searchInput = document.querySelector('input[name="search"]');
        if (searchInput && searchInput.value) {
            params.push('search=' + encodeURIComponent(searchInput.value));
        }
        
        // Build the new URL
        let newUrl = baseUrl;
        if (params.length > 0) {
            newUrl += '?' + params.join('&');
        }
        
        // Navigate to the new URL
        window.location.href = newUrl;
    });

    // Initialize WOW.js
    new WOW().init();
    </script>
</body>


</html>