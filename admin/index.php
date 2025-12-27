<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'header.php';
// Get total counts
// $conn = require_once '../scripts/connection.php';
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_orders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];

// Get recent users
$users_query = "SELECT userid, firstname, lastname, email, created_at, status, profile_image 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT 5";
$users = $conn->query($users_query);

// Get recent orders with user details
$orders_query = "SELECT o.*, u.firstname, u.lastname,
                 (SELECT COUNT(*) FROM order_items WHERE order_id = o.order_id) as item_count
                 FROM orders o
                 JOIN users u ON o.user_id = u.userid
                 ORDER BY o.created_at DESC
                 LIMIT 5";
$orders = $conn->query($orders_query);
?>
        <main class="page-content">
            <div class="container">
                <div class="widgets">
                    <div class="widgets__row row gutter-bottom-xl">
                        <div class="col-12 col-sm-6 col-xl-4 d-flex">
                            <div class="widget">
                                <div class="widget__wrapper">
                                    <div class="widget__row">
                                        <div class="widget__left">
                                            <h3 class="widget__title">Users</h3>
                                            <div class="widget__status-title text-grey">Total Registered User</div>
                                            <div class="widget__spacer"></div>
                                            <div class="widget__trade"><span class="widget__trade-count"><?php echo number_format($total_users); ?></span><span class="trade-icon trade-icon--up">
                            <svg class="icon-icon-trade-up">
                              <use xlink:href="#icon-trade-up"></use>
                            </svg></span><span class="badge badge--sm badge--green">7%</span>
                                            </div>
                                            <div class="widget__details"><a class="link-under text-grey" href="users.php">Detail</a>
                                            </div>
                                        </div>
                                        <div class="widget__chart">
                                            <div class="widget__chart-inner">
                                                <div class="widget__chart-percentage">50<small>%</small>
                                                </div>
                                                <div class="widget__chart-caption">New Users</div>
                                            </div>
                                            <div class="widget__chart-canvas js-progress-circle" data-value="0.5" data-color="#22CCE2"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-4 d-flex">
                            <div class="widget">
                                <div class="widget__wrapper">
                                    <div class="widget__row">
                                        <div class="widget__left">
                                            <h3 class="widget__title">Orders</h3>
                                            <div class="widget__status-title text-grey">Total Order Received</div>
                                            <div class="widget__spacer"></div>
                                            <div class="widget__trade"><span class="widget__trade-count"><?php echo number_format($total_orders); ?></span><span class="trade-icon trade-icon--up">
                            <svg class="icon-icon-trade-up">
                              <use xlink:href="#icon-trade-up"></use>
                            </svg></span><span class="badge badge--sm badge--green">5%</span>
                                            </div>
                                            <div class="widget__details"><a class="link-under text-grey" href="all-orders.php">Detail</a>
                                            </div>
                                        </div>
                                        <div class="widget__chart">
                                            <div class="widget__chart-inner">
                                                <div class="widget__chart-percentage">75<small>%</small>
                                                </div>
                                                <div class="widget__chart-caption">New Orders</div>
                                            </div>
                                            <div class="widget__chart-canvas js-progress-circle" data-value="0.75" data-color="#FDBF5E"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-4 d-flex">
                            <div class="widget">
                                <div class="widget__wrapper">
                                    <div class="widget__row">
                                        <div class="widget__left">
                                            <h3 class="widget__title">Products</h3>
                                            <div class="widget__status-title text-grey">Total Product</div>
                                            <div class="widget__spacer"></div>
                                            <div class="widget__trade"><span class="widget__trade-count"><?php echo number_format($total_products); ?></span><span class="trade-icon trade-icon--up">
                            <svg class="icon-icon-trade-up">
                              <use xlink:href="#icon-trade-up"></use>
                            </svg></span><span class="badge badge--sm badge--green">9%</span>
                                            </div>
                                            <div class="widget__details"><a class="link-under text-grey" href="products.php">Detail</a>
                                            </div>
                                        </div>
                                        <div class="widget__chart">
                                            <div class="widget__chart-inner">
                                                <div class="widget__chart-percentage">80<small>%</small>
                                                </div>
                                                <div class="widget__chart-caption">New Products</div>
                                            </div>
                                            <div class="widget__chart-canvas js-progress-circle" data-value="0.8" data-color="#FF3D57"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               
                <div class="row">
                    <div class="col-lg-6">
                        <section class="section">
                            <div class="section__title d-none">
                                <h2>Section</h2>
                            </div>
                            <div class="row gutter-bottom-xl">
                                <div class="col-12 d-flex">
                                    <div class="card pb-0">
                                        <div class="card__wrapper">
                                            <div class="card__container">
                                                <div class="card__header">
                                                    <div class="card__header-left">
                                                        <h3 class="card__header-title">Users</h3>
                                                    </div>
                                                </div>
        
        
                                                <div class="table-wrapper">
        
                                                    <div class="card__body">
                                                            <div class="card__scrollbar card__table">
                                                                <div class="card__table-transactions scrollbar-thin scrollbar-visible"
                                                                    data-simplebar="data-simplebar">
                                                                    <table class="table table--lines table--striped">
                                                                        <colgroup>
                                                                            <col class="colgroup-1" />
                                                                            <col class="colgroup-2" />
                                                                            <col class="colgroup-3" />
                                                                            <col class="colgroup-4" />
                                                                            <col class="colgroup-5" />
                                                                            <col class="colgroup-6" />
                                                                            <col />
                                                                        </colgroup>
                                                                        <thead class="table__header table__header--sticky">
                                                                            <tr>
                                                                                <th><span class="text-nowrap">SN.</span>
                                                                                </th>
                                                                                <th><span>Full Name</span>
                                                                                </th>
                                                                                <th><span>Phone</span>
                                                                                </th>
                                                                                <th><span>Reg Date</span>
                                                                                </th>
                                                                                <th><span>Status</span>
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <?php if ($users && $users->num_rows > 0): ?>
                                                                            <?php 
                                                                            $counter = 1;
                                                                            while($user = $users->fetch_assoc()): ?>
                                                                                <tr class="table__row">
                                                                                    <td><?php echo $counter++; ?></td>
                                                                                    <td class="table__td">
                                                                                        <div class="media-item media-item--medium">
                                                                                            <?php if($user['profile_image']): ?>
                                                                                                <a class="media-item__icon" href="customer-account.html">
                                                                                                    <img class="media-item__thumb" src="../uploads/users/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="<?php echo htmlspecialchars($user['firstname']); ?>">
                                                                                                </a>
                                                                                            <?php else: ?>
                                                                                                <div class="media-item__icon color-red">
                                                                                                    <div class="media-item__icon-text"><?php echo strtoupper(substr($user['firstname'], 0, 1)); ?></div>
                                                                                                </div>
                                                                                            <?php endif; ?>
                                                                                            <div class="media-item__right">
                                                                                                <h5 class="media-item__title"><?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></h5>
                                                                                                <div class="text-sm text-grey"><?php echo htmlspecialchars($user['email']); ?></div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="table__td text-light-theme">
                                                                                    <?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : 'N/A'; ?>
                                                                                    </td>
                                                                                    <td class="table__td text-light-theme">
                                                                                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                                                                    </td>
                                                                                    <td class="table__td text-dark-theme">
                                                                                        <span class="text-grey"><?php echo ucfirst($user['status']); ?></span>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php endwhile; ?>
                                                                        <?php endif; ?>
                                                                            
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                    </div>
        
                                                </div>
        
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div class="col lg-6">
                        <section class="section">
                                   
                                           

                                                <div class="page-header">
                                                    <h1 class="page-header__title">Orders</h1>
                                                </div>
        
        
                                                <div class="table-wrapper">
                                                    <div class="table-wrapper__content table-orders table-collapse scrollbar-thin scrollbar-visible" data-simplebar>
                                                        <table class="table table--lines">
                                                            <colgroup>
                                                                <col class="colgroup-1">
                                                                    <col class="colgroup-2">
                                                                        <col class="colgroup-3">
                                                                            <col>
                                                                                <col>
                                                                                    <col>
                                                                                        <col>
                                                                                            <col>
                                                            </colgroup>
                                                            <thead class="table__header">
                                                                <tr class="table__header-row">
                                                                                <th><span class="text-nowrap">Order No.</span>
                                                                                </th>
                                                                                <th><span>Name</span>
                                                                                </th>
                                                                                <th><span>Date</span>
                                                                                </th>
                                                                                <th><span>Amount</span>
                                                                                </th>
                                                                                <th><span>Status</span>
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        <?php if ($orders && $orders->num_rows > 0): ?>
                                                                            <?php while($order = $orders->fetch_assoc()): ?>
                                                                                <tr class="table__row">
                                                                                    <td class="table__td text-light-theme">
                                                                                        <div class="text-sm text-grey">Order #<?php echo $order['order_id']; ?></div>
                                                                                    </td>
                                                                                    <td class="table__td">
                                                                                        <div class="media-item media-item--medium">
                                                                                            <div class="media-item__icon color-orange">
                                                                                                <div class="media-item__icon-text"><?php echo strtoupper(substr($order['firstname'], 0, 1)); ?></div>
                                                                                            </div>
                                                                                            <div class="media-item__right">
                                                                                                <h5 class="media-item__title"><?php echo htmlspecialchars($order['firstname'] . ' ' . $order['lastname']); ?></h5>
                                                                                                
                                                                                            </div>
                                                                                        </div>
                                                                                    </td>
                                                                                    <td class="table__td text-light-theme">
                                                                                        <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                                                                    </td>
                                                                                    <td class="table__td text-dark-theme">
                                                                                        $<?php echo number_format($order['total_amount'], 2); ?>
                                                                                    </td>
                                                                                    <td class="table__td">
                                                                                        <div class="table__status">
                                                                                            <span class="table__status-icon color-<?php 
                                                                                                $color = 'grey';
                                                                                                switch($order['status']) {
                                                                                                    case 'pending':
                                                                                                        $color = 'blue';
                                                                                                        break;
                                                                                                    case 'processing':
                                                                                                        $color = 'orange'; 
                                                                                                        break;
                                                                                                    case 'completed':
                                                                                                        $color = 'green';
                                                                                                        break;
                                                                                                    case 'cancelled':
                                                                                                        $color = 'red';
                                                                                                        break;
                                                                                                }
                                                                                                echo $color;
                                                                                            ?>"></span>
                                                                                        </div>
                                                                                        <?php echo ucfirst($order['status']); ?>
                                                                                    </td>
                                                                                    
                                                                                </tr>
                                                                            <?php endwhile; ?>
                                                                        <?php endif; ?>
                                                                           
                                                                        </tbody>
                                                                    </table>
                                                               
                                                    </div>
        
                                                </div>
                        </section>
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