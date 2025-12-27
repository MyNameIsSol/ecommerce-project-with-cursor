<?php
include 'header.php';

// Get database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's orders
$sql = "SELECT o.*, 
        COUNT(oi.item_id) as total_items 
        FROM orders o 
        LEFT JOIN order_items oi ON o.order_id = oi.order_id 
        WHERE o.user_id = ? 
        GROUP BY o.order_id 
        ORDER BY o.created_at DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    error_log("Error fetching orders: " . $e->getMessage());
    $orders = [];
}
?>
        <main class="page-content">
            <div class="container">
                <div class="page-header">
                    <h1 class="page-header__title">My Orders</h1>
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
                                    <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Orders</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-wrapper">
                    <div class="table-wrapper__content table-orders table-collapse scrollbar-thin scrollbar-visible" data-simplebar>
                    <table class="table table--lines">
                        <colgroup>
                            <col width="100px">
                            <col width="16%">
                            <col width="16%">
                            <col width="16%">
                            <col width="16%">
                            <col width="16%">
                            <col>
                        </colgroup>
                        <thead class="table__header">
                            <tr class="table__header-row">
                                <th class="table__th-sort"><span>Order ID</span></th>
                                <th class="table__th-sort"><span>Date</span></th>
                                <th class="table__th-sort"><span>Items</span></th>
                                <th class="table__th-sort"><span>Total Amount</span></th>
                                <th class="table__th-sort"><span>Status</span></th>
                                <th class="table__th-sort"><span>Payment Proof</span></th>
                                <th class="table__actions"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" class="text-center">No orders found</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                            <tr class="table__row">
                                <td class="table__td">
                                    <span class="text-grey">#<?php echo $order['order_id']; ?></span>
                                </td>
                                <td class="table__td">
                                    <span><?php echo date('d M Y', strtotime($order['created_at'])); ?></span>
                                </td>
                                <td class="table__td">
                                    <span><?php echo $order['total_items']; ?> items</span>
                                </td>
                                <td class="table__td">
                                    <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                                </td>
                                <td class="table__td">
                                    <div class="table__status">
                                        <span class="table__status-icon color-<?php 
                                            $status_class = '';
                                            switch($order['status']) {
                                                case 'pending':
                                                    $status_class = 'blue';
                                                    break;
                                                case 'processing':
                                                    $status_class = 'orange';
                                                    break;
                                                case 'completed':
                                                    $status_class = 'green';
                                                    break;
                                                case 'cancelled':
                                                    $status_class = 'red';
                                                    break;
                                                default:
                                                    $status_class = 'secondary';
                                            }
                                            echo $status_class;
                                        ?>">
                                        </span>
                                        <?php echo ucfirst($order['status']); ?>
                                    </div>
                                </td>
                                <td class="table__td">
                                    <?php if ($order['payment_proof']): ?>
                                        <a href="../uploads/payments/<?php echo $order['payment_proof']; ?>" 
                                            target="_blank" 
                                            class="text-blue">View Proof</a>
                                    <?php else: ?>
                                        <span class="text-grey">Not uploaded</span>
                                    <?php endif; ?>
                                </td>
                                <td class="table__td table__actions">
                                    <div class="items-more">
                                        <a class="items-more__button" href="invoice.php?order_id=<?php echo $order['order_id']; ?>">
                                            <svg class="icon-icon-view">
                                                <use xlink:href="#icon-view"></use>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
</body>

</html>