<?php include 'header.php'; 
// $conn = require_once '../scripts/connection.php';
?>
<main class="page-content">
    <div class="container container--flex">
        <div class="page-header">
            <h1 class="page-header__title">Update User</h1>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="card add-product card--content-center">
                    <div class="card__wrapper">
                        <div class="card__container">
                            <div class="col pl-0">
                                <h3 class="card__title mb-0">User Info</h3>
                            </div>
                            <?php
                            // Fetch user data
                            $userid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                            $sql = "SELECT * FROM users WHERE userid = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $userid);
                            $stmt->execute();
                            $user = $stmt->get_result()->fetch_assoc();
                            if (!$user) {
                                header("Location: users.php");
                                exit();
                            }
                            ?>
                            <form class="add-product__form" action="../scripts/update-user-script.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                                <div class="add-product">
                                    <div class="add-product__right">
                                        <div class="row row--md">
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Change Picture</label>
                                                <div class="input-group">
                                                    <input class="input" type="file" name="image" accept="image/*">
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">First Name</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="firstname" 
                                                           value="<?php echo htmlspecialchars($user['firstname']); ?>" 
                                                           placeholder="Enter First Name" required>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Last Name</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="lastname" 
                                                           value="<?php echo htmlspecialchars($user['lastname']); ?>" 
                                                           placeholder="Enter Last Name" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 form-group form-group--lg">
                                                <label class="form-label">Email Address</label>
                                                <div class="input-group">
                                                    <input class="input" type="email" name="email" 
                                                           value="<?php echo htmlspecialchars($user['email']); ?>" 
                                                           placeholder="User Email" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 form-group form-group--lg">
                                                <label class="form-label">Phone Number</label>
                                                <div class="input-group">
                                                    <input class="input" type="text" name="phone" 
                                                           value="<?php echo htmlspecialchars($user['phone']); ?>" 
                                                           placeholder="User Phone" required>
                                                </div>
                                            </div>
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Status</label>
                                                <div class="input-group input-group--append">
                                                    <select class="input js-input-select input--fluid" name="status" required>
                                                        <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>
                                                            Active
                                                        </option>
                                                        <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>
                                                            Inactive
                                                        </option>
                                                    </select>
                                                    <span class="input-group__arrow">
                                                        <svg class="icon-icon-keyboard-down">
                                                            <use xlink:href="#icon-keyboard-down"></use>
                                                        </svg>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="add-product__submit">
                                                <div class="modal__footer-button">
                                                    <button type="submit" name="update_info" class="button button--primary button--block">
                                                        <span class="button__text">Update</span>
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

            <div class="col-6">
                <div class="card add-product card--content-center">
                    <div class="card__wrapper">
                        <div class="card__container">
                            <div class="col pl-0">
                                <h3 class="card__title mb-0">Change password</h3>
                            </div>
                            <form class="add-product__form" action="../scripts/update-user-script.php" method="POST">
                                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                                <div class="add-product">
                                    <div class="add-product__right">
                                        <div class="row row--md">
                                            <div class="col-12 form-group form-group--lg">
                                                <label class="form-label">Enter new password</label>
                                                <div class="input-group">
                                                    <input class="input" type="password" name="new_password" 
                                                           placeholder="New Password" required minlength="6">
                                                </div>
                                            </div>
                                            <div class="add-product__submit">
                                                <div class="modal__footer-button">
                                                    <button type="submit" name="change_password" class="button button--primary button--block">
                                                        <span class="button__text">Update</span>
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
<script src="js/photoswipe/gallery.js" type="module"></script>
</body>

</html>