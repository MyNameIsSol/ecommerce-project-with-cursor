<?php
include 'header.php';

// Get database connection
// $conn = require_once '../scripts/connection.php';

// Validate database connection
if (!$conn || !($conn instanceof mysqli)) {
    error_log("Database connection failed.");
    die("Unable to connect to the database.");
}

// Enable error reporting for debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get order ID from URL or session
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 
           (isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : null);

if (!$order_id) {
    header("Location: dashboard.php");
    exit();
}

try {
    // Get order details
    $sql = "SELECT o.*, u.email 
            FROM orders o 
            INNER JOIN users u ON o.user_id = u.userid 
            WHERE o.order_id = ? AND o.user_id = ?";
    
    $stmt = $conn->prepare($sql); // Ensure $conn is valid
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();

    if (!$order) {
        error_log("Order not found or doesn't belong to user");
        header("Location: dashboard.php");
        exit();
    }

    // Get order items
    $items_sql = "SELECT oi.*, p.name, p.image, p.price as product_price
                  FROM order_items oi 
                  INNER JOIN products p ON oi.product_id = p.product_id 
                  WHERE oi.order_id = ?";
    $stmt = $conn->prepare($items_sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $total = 0;
    foreach ($order_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
} catch (Exception $e) {
    error_log("Error in invoice.php: " . $e->getMessage());
    die("An error occurred while processing your request. Please try again later.");
}
?>

<head>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>

<main class="page-content page-content--order-header" style="padding-top: 80px;">
    <div class="container">
        <div class="page-header">
            <h1 class="page-header__title">Invoice <span class="text-grey">#<?php echo $order_id; ?></span></h1>
        </div>
        <div class="page-tools">
            <div class="page-tools__breadcrumbs">
                <div class="breadcrumbs">
                    <div class="breadcrumbs__container">
                        <ol class="breadcrumbs__list">
                            <li class="breadcrumbs__item">
                                <a class="breadcrumbs__link" href="dashboard.php">
                                    <svg class="icon-icon-home breadcrumbs__icon">
                                        <use xlink:href="#icon-home"></use>
                                    </svg>
                                    <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                    </svg>
                                </a>
                            </li>
                            <li class="breadcrumbs__item">
                                <a class="breadcrumbs__link" href="dashboard.php">
                                    <span>Dashboard</span>
                                    <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                        </svg></a>
                                                    </li>
                                                    <li class="breadcrumbs__item"><a class="breadcrumbs__link" href="orders.html"><span>Orders</span>
                                        <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                        </svg></a>
                                    </li>
                                    <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Invoice</span>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="page-tools__right">
                        <div class="page-tools__right-row">
                            <div class="page-tools__right-item">
                                <button class="button-icon" id="downloadPDF">
                                    <span class="button-icon__icon text-danger">
                                        <svg class="icon-icon-print">
                                            <use xlink:href="#icon-print"></use>
                                        </svg>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card card-order order-invoice">
                    <div class="card__wrapper">
                        <div class="card__container">
                            <div class="card__header">
                                <div class="row gutter-bottom-xs justify-content-between flex-grow-1">
                                    <div class="col-12" style="text-align: center; margin-bottom: 30px;">
                                        <div class="files-upload__drop-text">
                                            <img class="" src="img/content/checked-success.svg" style="width: 70px;" alt="#">
                                            <div class="text-dark-theme mt-2" style="font-size: 18px;">Order Completed!</div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h2 class="order-invoice__title"><b class="text-uppercase">Invoice</b> <br> #<?php echo $order_id; ?>00841</h2>
                                        <div class="order-invoice__address"><span class="text-grey-dark">E-COMMERCE SERVICES.</span> 
                                            <br>HEAD OFFICE - 4004 20TH FLOOR, BUSINESS CENTRAL PORT B, BUBAN, SA.
                                            <br> WAREHOUSE - 165 BA COASTAL PORT, CANARAJA INDUSTRIAL AREA, SA.
                                            <br> <a href="#">+9 715 1452 5669</a> 
                                            <br> <a href="#">support@e-commerce.com</a> 
                                            <br> <a href="#">info@e-commerce.com</a>
                                        </div>
                                    </div>
                                    <div class="order-invoice__header-right col-12 col-md-auto">
                                        <div class="card__date">Placed on <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></div>
                                        <!-- <div class="order-invoice__log"></div> -->
                                        <div class="auth-card__logo">
                                            <div class="auth-logo">
                                                <img class="auth-logo__icon" src="../uploads/logo/ecom-logo.png" width="44" alt="#" />
                                                <!-- <div class="auth-logo__text" style="color: #44566c; font-size: 16px;">E-COMMERCE</div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <section class="card-order__section color-grey-bg">
                            <div class="card__container">
                                <div class="row gutter-bottom-sm">
                                    <div class="col">
                                        <h3 class="card__title">Customer Information</h3>
                                        <address class="card-order__address">
                                            <ul class="card-order__list">
                                            <li><b>First name:</b> <?php echo htmlspecialchars($order['first_name']); ?></li>
                                            <li><b>Last name:</b> <?php echo htmlspecialchars($order['last_name']); ?></li>
                                            <li><b>Email:</b> <?php echo htmlspecialchars($order['email']); ?></li>
                                            </ul>
                                            <ul class="card-order__list">
                                            <li><b>Phone:</b> <?php echo htmlspecialchars($order['phone']); ?></li>
                                            </ul>
                                        </address>
                                    </div>
                                    <div class="col">
                                        <h3 class="card__title">Shipping address</h3>
                                        <address class="card-order__address">
                                            <ul class="card-order__list">
                                            <li><b>Address:</b> <?php echo htmlspecialchars($order['address_1']); ?>
                                            <?php if ($order['address_2']) echo ', ' . htmlspecialchars($order['address_2']); ?></li>
                                            <li><b>City:</b> <?php echo htmlspecialchars($order['city']); ?></li>
                                            <li><b>Country:</b> <?php echo htmlspecialchars($order['country']); ?></li>
                                            <li><b>State:</b> <?php echo htmlspecialchars($order['state']); ?></li>
                                            <li><b>Zip code:</b> <?php echo htmlspecialchars($order['postcode']); ?></li>
                                            </ul>
                                        </address>
                                    </div>
                                    <div class="col d-none d-xl-block"></div>
                                </div>
                            </div>
                        </section>

                        <div class="card-order__product card-order__invoice-table scrollbar-thin scrollbar-visible" data-simplebar>
                            <table class="table table--lines table--groups table--striped">
                                <colgroup>
                                    <col class="colgroup-1">
                                        <col class="colgroup-2">
                                            <col class="colgroup-3">
                                                <col>
                                </colgroup>
                                <thead class="table__header">
                                    <tr>
                                        <th><span class="text-nowrap">PRODUCT</span>
                                        </th>
                                        <th class="text-center"><span>PRICE</span>
                                        </th>
                                        <th class="text-center"><span>QUANTITY</span>
                                        </th>
                                        <th><span>TOTAL</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($order_items as $item): ?>
                                <tr class="table__row">
                                    <td class="table__td">
                                        <div class="media-item media-item--medium">
                                            <a class="media-item__icon color-red">
                                                <img class="media-item__thumb" 
                                                    src="../uploads/products/<?php echo htmlspecialchars($item['image']); ?>" 
                                                    alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                    style="border-radius: 0;">
                                            </a>
                                            <div class="media-item__right">
                                                <h5 class="media-item__title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table__td text-center text-dark-theme">
                                        $<?php echo number_format($item['price'], 2); ?>
                                    </td>
                                    <td class="table__td text-center text-light-theme">
                                        <?php echo $item['quantity']; ?>
                                    </td>
                                    <td class="table__td text-nowrap text-dark-theme">
                                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            </table>
                        </div>
                        <div class="card-order__footer-total">
                            <div class="card__container">
                                <div class="row gutter-bottom-sm justify-content-end">
                                    <div class="col-12 col-sm-auto">
                                        <ul class="card-order__total">
                                            <li class="card-order__total-item">
                                                <div class="card-order__total-title">Total:</div>
                                                <div class="card-order__total-value">$<?php echo number_format($order['total_amount'], 2); ?></div>
                                            </li>
                                            <li class="card-order__total-item">
                                                <div class="card-order__total-title">TAX:</div>
                                                <div class="card-order__total-value">$0.00</div>
                                            </li>
                                            <li class="card-order__total-item card-order__total-footer">
                                                <div class="card-order__total-title">Grand total:</div>
                                                <div class="card-order__total-value">$<?php echo number_format($order['total_amount'], 2); ?></div>
                                            </li>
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
    document.getElementById('downloadPDF').addEventListener('click', function() {
        // Get the invoice element
        const invoice = document.querySelector('.card.card-order.order-invoice');
        
        // Configure html2pdf options
        const opt = {
            margin: 1,
            filename: 'invoice-<?php echo $order_id; ?>.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { 
                scale: 2,
                useCORS: true,
                logging: true
            },
            jsPDF: { 
                unit: 'mm', 
                format: 'a4', 
                orientation: 'portrait' 
            }
        };

        // Create and save the PDF
        html2pdf().set(opt).from(invoice).save().catch(error => {
            console.error('Error generating PDF:', error);
            alert('Error generating PDF. Please try again.');
        });
    });

    // Handle images loading for better PDF generation
    window.onload = function() {
        const images = document.querySelectorAll('img');
        let loadedImages = 0;
        
        function imageLoaded() {
            loadedImages++;
            if (loadedImages === images.length) {
                document.getElementById('downloadPDF').disabled = false;
            }
        }

        images.forEach(img => {
            if (img.complete) {
                imageLoaded();
            } else {
                img.addEventListener('load', imageLoaded);
                img.addEventListener('error', imageLoaded);
            }
        });
    };
    </script>
    <style>
    @media print {
        .card.card-order.order-invoice {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 0;
            background: white;
        }

        .media-item__thumb {
            max-width: 100px;
            height: auto;
        }

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-footer-group;
        }
    }

    /* Hide unnecessary elements in PDF */
    @media print {
        .page-tools,
        .breadcrumbs,
        .no-print {
            display: none !important;
        }
    }
    </style>
</body>

</html>