<?php include 'header.php'; ?>
       
        <style>
            /* @media (min-width:992px){
                .summary{
                    position: relative;
                    overflow: hidden;
                    overflow-x: hidden;
                }
                .summary-card{
                    position: fixed;
                    width: auto;

                }
            } */
            @media (max-width:992px){
                .summary{
                    margin-top: 30px;
                }
            }
        </style>
        <main class="page-content">
            <div class="container">
                <div class="page-header">
                    <h1 class="page-header__title">Cart List</h1>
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
                                    <li class="breadcrumbs__item disabled"><a class="breadcrumbs__link" href="#"><span>E-commerce</span>
                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                          <use xlink:href="#icon-keyboard-right"></use>
                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="customer-account.html"><span>Account</span>
                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                          <use xlink:href="#icon-keyboard-right"></use>
                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Cart List</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-lg-8 col-xl-8">
                        <div class="cart card">
                            <div class="card__wrapper">
                                <div class="card__body">
                                    <div class="cart__header">
                                        <div class="cart__header-title">Product</div>
                                        <div class="cart__header-title text-center">Price</div>
                                        <div class="cart__header-title text-center">Quantity</div>
                                        
                                        <div class="cart__header-title"></div>
                                    </div>
                                    <div class="cart__items">
                                        <?php
                                        // Get cart items with product details
                                        $sql = "SELECT c.*, p.name, p.price, p.image, p.quantity as stock 
                                                FROM cart c 
                                                JOIN products p ON c.product_id = p.product_id 
                                                WHERE c.user_id = ?";
                                        $stmt = $conn->prepare($sql);
                                        $stmt->bind_param("i", $_SESSION['user_id']);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        
                                        $total = 0;
                                        $has_items = false;
                                        
                                        if ($result->num_rows > 0) {
                                            $has_items = true;
                                            while($item = $result->fetch_assoc()) {
                                                $subtotal = $item['price'] * $item['quantity'];
                                                $total += $subtotal;
                                                ?>
                                                <div class="product-cart">
                                                    <div class="product-cart__column product-cart__column--item-1">
                                                        <div class="product-cart__item align-items-center">
                                                            <a class="product-cart__image" style="width: 100px; height: 100px;">
                                                                <img src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                                     alt="<?php echo htmlspecialchars($item['name']); ?>" />
                                                            </a>
                                                            <ul class="product-cart__params pl-1 pl-md-4 pr-1">
                                                                <b><?php echo htmlspecialchars($item['name']); ?></b><br>
                                                                <span class="label label--primary">
                                                                    <?php echo $item['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                                                                </span>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="product-cart__column">
                                                        <div class="product-cart__price">$<?php echo number_format($item['price'], 2); ?></div>
                                                    </div>
                                                    <div class="product-cart__column">
                                                        <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 'decrease')" 
                                                                class="btn btn-default text-primary">-</button>
                                                        <div class="product-cart__quantity input-group">
                                                            <input class="input" style="padding: 5px;" type="number" 
                                                                   value="<?php echo $item['quantity']; ?>" 
                                                                   min="1" max="<?php echo $item['stock']; ?>" 
                                                                   onchange="updateQuantity(<?php echo $item['cart_id']; ?>, 'set', this.value)"
                                                                   inputmode="numeric" />
                                                        </div>
                                                        <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 'increase')" 
                                                                class="btn btn-default text-primary">+</button>
                                                    </div>
                                                    <div class="product-cart__column">
                                                        <button class="product-cart__remove" 
                                                                onclick="removeFromCart(<?php echo $item['cart_id']; ?>)">
                                                            <svg class="icon-icon-trash">
                                                                <use xlink:href="#icon-trash"></use>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <div class="cart-empty"  style="display:block;">
                                                <div class="cart-empty__content">
                                                    <h2 class="cart-empty__title">Your Cart is Empty</h2>
                                                    <div class="cart-empty__button">
                                                        <a class="button button--primary" href="dashboard.php">
                                                            <span class="button__text">Continue Shopping</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-xl-4 summary" >
                        <div class="customer-account__item-2 customer-shipping customer-card card summary-card" >
                            <div class="card__wrapper">
                                <div class="card__container" >
                                    <div class="card__header">
                                        <div class="card__header-left">
                                            <h3 class="card__header-title">Order Summary</h3>
                                        </div>
                                    </div>
                                    <div class="card__body">
                                        <ul class="card-list">
                                            <li class="row row--xs">
                                                <div class="card-list__title col-auto">Total</div>
                                                <div class="card-list__value col">$<?php echo number_format($total, 2); ?></div>
                                            </li>
                                            <li class="row row--xs">
                                                <div class="card-list__title col-auto">Tax</div>
                                                <div class="card-list__value col">0.00</div>
                                            </li>
                                            <li class="row row--xs">
                                                <div class="card-list__title col-auto"><b>Grand Total</b></div>
                                                <div class="card-list__value col"><b>$<?php echo number_format($total, 2); ?></b></div>
                                            </li>
                                            <div style="border: 1px solid #dbd8d8; "></div>
                                            <?php if ($has_items): ?>
                                            <div class="add-product__submi">
                                                <div class="modal__footer-button">
                                                    <a href="checkout.php" class="button button--primary button--block">
                                                        <span class="button__text">Proceed to Checkout</span>
                                                    </a>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </ul>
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
    <script>
    function updateQuantity(cartId, action, value = null) {
        fetch('../scripts/update-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `cart_id=${cartId}&action=${action}&value=${value}`
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Error updating cart');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating cart. Please try again.');
        });
    }

    function removeFromCart(cartId) {
        if (confirm('Are you sure you want to remove this item?')) {
            fetch('../scripts/remove-from-cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `cart_id=${cartId}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error removing item');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error removing item. Please try again.');
            });
        }
    }
    </script>
</body>

</html>