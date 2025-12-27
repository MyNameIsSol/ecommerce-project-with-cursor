<?php 
include 'header.php';

// Check if order ID is provided
// Check if connection.php is included
if (!isset($conn)) {
    require_once '../scripts/connection.php';
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: all-orders.php");
    exit();
}

$order_id = (int)$_GET['id'];

try {
    // Get order details
    $sql = "SELECT o.*, u.firstname, u.lastname 
            FROM orders o
            JOIN users u ON o.user_id = u.userid
            WHERE o.order_id = ?";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        throw new Exception("Order not found");
    }
} catch (Exception $e) {
    header("Location: all-orders.php");
    exit();
}
?>
        <main class="page-content">
            <div class="container container--flex">
                <div class="page-header">
                    <h1 class="page-header__title">Manage Order</h1>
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
                                    <li class="breadcrumbs__item disabled"><a class="breadcrumbs__link" href="#"><span>Dashboard</span>
                                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                        </svg></a>
                                                    </li>
                                                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="products.html"><span>Orders</span>
                                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Manage order</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card add-product card--content-center">
                    <div class="card__wrapper">
                        <div class="card__container">
                            <form class="add-product__form" action="../scripts/manage-order-script.php" method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                                <div class="add-product__row">
                                    <div class="add-product__right">
                                        <div class="row row--md">
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">First Name</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="first_name" 
                                                           value="<?php echo htmlspecialchars($order['first_name']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Last Name</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="last_name" 
                                                           value="<?php echo htmlspecialchars($order['last_name']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Amount Paid</label>
                                                <div class="input-group input-group--prepend">
                                                    <div class="input-group__prepend">
                                                        <span class="input-group__symbol">$</span>
                                                    </div>
                                                    <input class="input" type="number" name="total_amount" 
                                                           min="0" max="999999999" step="0.01"
                                                           value="<?php echo $order['total_amount']; ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Order Status</label>
                                                <select name="status" class="input js-input-select input--fluid" required>
                                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Date</label>
                                                <div class="input-group">
                                                    <input class="input" type="datetime-local" name="created_at" 
                                                           value="<?php echo date('Y-m-d\TH:i', strtotime($order['created_at'])); ?>" required>
                                                </div>
                                            </div>

                                            <div class="add-product__submit">
                                                <div class="modal__footer-button">
                                                <button type="submit" class="button button--primary">Update Order</button>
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
</body>

</html>