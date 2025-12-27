<?php 
include 'header.php';

// Check if form was submitted
if (!$_POST) {
    header("Location: checkout.php");
    exit();
}

// Get cart items and calculate total
$sql = "SELECT c.*, p.name, p.price 
        FROM cart c 
        JOIN products p ON c.product_id = p.product_id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Store total in session for order processing
$_SESSION['order_total'] = $total;

// Store billing info in session
$_SESSION['billing_info'] = $_POST;
?>
        <main class="page-content page-content--order-header" style="padding-top: 80px;">
            <div class="container">
                <div class="card card-order">
                    <div class="card__wrapper">
                        <section class="card-order__section pt-0">
                            <div class="card__container">
                                <div class="card__header">
                                    <div class="row gutter-bottom-xs justify-content-between flex-grow-1">
                                        <div class="col">
                                            <h3 class="card__title">Order Review</h3>
                                        </div>
                                        <div class="col-auto">
                                            <span class="card__date">Placed on <?php echo date('d.m.Y H:i'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <ul class="card-order__customer-list">
                                    <li class="card-order__customer-item">
                                        <svg class="icon-icon-user">
                                            <use xlink:href="#icon-user"></use>
                                        </svg> <b>Name:</b>  <span>E-Commerce Service</span>
                                    </li>
                                    <li class="card-order__customer-item">
                                        <svg class="icon-icon-phone">
                                            <use xlink:href="#icon-phone"></use>
                                        </svg> <b>Phone:</b>  <a href="tel:0701234567">+9715-1452-5669</a>
                                    </li>
                                    <li class="card-order__customer-item">
                                        <svg class="icon-icon-email">
                                            <use xlink:href="#icon-email"></use>
                                        </svg> <b>Email:</b>  <a href="mailto:info@al.com">info@e-commerce.com</a>
                                    </li>
                                </ul>
                            </div>
                        </section>
                        <section class="card-order__section card-order__method">
                            <div class="card__container">
                                <div class="row gutter-bottom-sm">
                                    <div class="col">
                                        <h3 class="card__title">Bank Payment</h3>
                                        <div class="card-order__payment">
                                            <ul class="card-order__list">
                                                <li><b>ACCOUNT NAME:</b> E-COMMERCE SERVICE</li>
                                                <li><b>ACCOUNT NUMBER:</b> 14207644813330</li>
                                                <li><b>BANK NAME:</b> ABC KHALIS COMMERCIAL BANK</li>
                                                <li><b>SWIFT CODE:</b> ABCBACBBBXX</li>
                                                <li><b>IBN:</b> BC361142256890977231116</li>
                                                <li><b>BENEFICIARY ADDRESS:</b> 411 BA CANARAJA BRANCH, KANGA</li>
                                                <li><b>BANK ADDRESS:</b> 412 BA BUBAN PORT, SA</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <h3 class="card__title">Cryptocurrency Payment</h3>
                                        <div class="card-order__shipping">
                                            <ul class="card-order__list"><li><b>SELECT WALLET</b></li></ul>
                                            <div class="form-group">
                                                <div class="input-group input-group--append">
                                                    <select class="input js-input-select input--fluid" data-placeholder="">
                                                        <option value="1" selected="selected">Bitcoin
                                                        </option>
                                                    </select><span class="input-group__arrow">
                                                    <svg class="icon-icon-keyboard-down">
                                                        <use xlink:href="#icon-keyboard-down"></use>
                                                    </svg></span>
                                                </div>
                                            </div>
                                            <ul class="card-order__list">
                                                <li><b>BITCOIN WALLET ADDRESS:</b>
                                                    <div class="input-group">
                                                        <input class="input" type="text" id="btc-wallet" value="bc1qrn64wk6ln7fnfcb9ql3kxm98swvjcalk0pz3pm" readonly>
                                                    </div></li>
                                            </ul>
                                            <div class="copy-address">
                                                <button type="button" id="copy-wallet" class="btn btn-primary" onclick="copyWallet()">Copy</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 col-lg-6 col-xl card-order__method-status">
                                        <h3 class="card__title">PLEASE NOTE: WE CURRENTLY ACCEPT ONLY BITCOIN.</h3>
                                        <div class="card-order__status-panel">
                                            <div class="card-order__payment">
                                                <ul class="card-order__list">
                                                    <li>NOTE THAT PRICES ARE VALID FOR 7 DAYS AFTER ISSUE OF P.I</li>
                                                    <li>MAKE PAYMENT TO THE COMPANY ACCOUNT ONLY</li>
                                                    <li>UPLOAD THE BANK SLIP/PROOF OF PAYMENT IMMEDIATELY AFTER PAYMENT </li>
                                                    <li>PLEASE SEND AN EMAIL TO <a href="mailto:info@example.com"></a>info@e-commerce.com IF PAYMENT IS NOT CONFIRMED WITHIN 24 HOURS. </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <section class="card-order__section color-grey-bg">
                            <div class="card__container">
                                <div class="row gutter-bottom-sm">
                                    <div class="col">
                                        <h3 class="card__title">Customer Information</h3>
                                        <address class="card-order__address">
                                            <ul class="card-order__list">
                                            <li><b>First name:</b> <?php echo htmlspecialchars($_POST['first_name']); ?></li>
                                            <li><b>Last name:</b> <?php echo htmlspecialchars($_POST['last_name']); ?></li>
                                            <li><b>Email:</b> <?php echo htmlspecialchars($_POST['email']); ?></li>
                                            </ul>
                                            <ul class="card-order__list">
                                            <li><b>Phone:</b> <?php echo htmlspecialchars($_POST['phone']); ?></li>
                                            </ul>
                                        </address>
                                    </div>
                                    <div class="col">
                                        <h3 class="card__title">Shipping address</h3>
                                        <address class="card-order__address">
                                            <ul class="card-order__list">
                                                <li><b>Address:</b> <?php echo htmlspecialchars($_POST['address_1']); ?>
                                                    <?php if ($_POST['address_2']) echo ', ' . htmlspecialchars($_POST['address_2']); ?></li>
                                                <li><b>City:</b> <?php echo htmlspecialchars($_POST['city']); ?></li>
                                                <li><b>Country:</b> <?php echo htmlspecialchars($_POST['country']); ?></li>
                                                <li><b>State:</b> <?php echo htmlspecialchars($_POST['state']); ?></li>
                                                <li><b>Zip code:</b> <?php echo htmlspecialchars($_POST['postcode']); ?></li>
                                            </ul>
                                        </address>
                                    </div>
                                    <div class="col d-none d-xl-block"></div>
                                </div>
                            </div>
                        </section>
                        <div class="card-order__product scrollbar-thin scrollbar-visible" data-simplebar>
                            <table class="table table--lines table--groups table--striped">
                                <colgroup>
                                    <col class="colgroup-1">
                                    <col class="colgroup-2">
                                    <col>
                                    <col>
                                </colgroup>
                                <thead class="table__header">
                                    <tr class="table__header-row">
                                        <th><span class="text-nowrap">PRODUCT</span></th>
                                        <th class="text-center"><span>PRICE</span></th>
                                        <th class="text-center"><span>QUANTITY</span></th>
                                        <th><span>TOTAL</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr class="table__row">
                                        <td class="table__td">
                                            <div class="mw-200">
                                                <span class="text-light-theme"><?php echo htmlspecialchars($item['name']); ?></span>
                                            </div>
                                        </td>
                                        <td class="table__td text-center text-dark-theme">
                                            <div class="d-inline-block">
                                                <div class="input-group input-group--prepend-xs">
                                                    <div class="input-group__prepend">$</div>
                                                    <div class="input"><?php echo number_format($item['price'], 2); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="table__td text-center">
                                            <div class="text-light-theme"><?php echo $item['quantity']; ?></div>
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
                                    <div class="card-order__footer-submit col-12 col-sm">
                                        <form id="paymentForm" enctype="multipart/form-data">
                                            <div class="col-8 form-group form-group--lg p-0">
                                                <label class="form-label">Upload Payment Proof</label>
                                                <div class="input-group">
                                                    <input class="input" type="file" name="payment_proof" accept="image/*,.pdf" required>
                                                </div>
                                            </div>

                                            <button type="submit" class="button button--secondary">
                                                <span class="button__text">Pay And Continue</span>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="col-12 col-sm-auto">
                                        <ul class="card-order__total">
                                            <li class="card-order__total-item">
                                                <div class="card-order__total-title">Total:</div>
                                                <div class="card-order__total-value">$<?php echo number_format($total, 2); ?></div>
                                            </li>
                                            <li class="card-order__total-item">
                                                <div class="card-order__total-title">TAX:</div>
                                                <div class="card-order__total-value">$0.00</div>
                                            </li>
                                            <li class="card-order__total-item card-order__total-footer">
                                                <div class="card-order__total-title">Grand total:</div>
                                                <div class="card-order__total-value">$<?php echo number_format($total, 2); ?></div>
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
        function copyWallet() {
            var walletInput = document.getElementById("btc-wallet");
            walletInput.select();
            document.execCommand("copy");
            alert("Wallet address copied!");
        }
        
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let fileInput = formData.get('payment_proof');
        
        // Check if file is selected
        if (!fileInput) {
            alert('Please select a payment proof file');
            return;
        }

        // Validate file type
        let fileType = fileInput.type;
        let validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        
        if (!validTypes.includes(fileType)) {
            alert('Please upload a valid file type (JPG, PNG or PDF)');
            return;
        }
        
        fetch('../scripts/process-order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'invoice.php?order_id=' + data.order_id;
            } else {
                alert(data.message || 'Error processing order');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error processing order. Please try again.');
        });
    });
    </script>
</body>

</html>