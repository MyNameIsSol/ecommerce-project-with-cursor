<?php include 'header.php'; ?>
<main class="page-content">
    <div class="container">
        <div class="page-header">
            <?php
            // Get total users count
            // $conn = require_once '../scripts/connection.php';
            $count_sql = "SELECT COUNT(*) as total FROM users";
            $count_result = $conn->query($count_sql);
            $total_users = $count_result->fetch_assoc()['total'];
            ?>
            <h1 class="page-header__title">Customers <span class="text-grey">(<?php echo $total_users; ?>)</span></h1>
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
                            <li class="breadcrumbs__item disabled"><a class="breadcrumbs__link"
                                    href="#"><span>E-commerce</span>
                                    <svg class="icon-icon-keyboard-right breadcrumbs__arrow">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                    </svg></a>
                            </li>
                            <li class="breadcrumbs__item active"><span class="breadcrumbs__link">Customers</span>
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
                                <input class="input" type="text" name="search" placeholder="Search Customer" 
                                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <div class="table-wrapper__content table-collapse scrollbar-thin scrollbar-visible" data-simplebar>
                <table class="table table--spaces">
                    <colgroup>
                        <col width="70px">
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                        <col>
                    </colgroup>
                    <thead class="table__header">
                        <tr class="table__header-row">
                            <th>
                                <div class="table__checkbox table__checkbox--all">
                                    <label class="checkbox">
                                        <input class="js-checkbox-all" type="checkbox" data-checkbox-all="product">
                                        <span class="checkbox__marker"><span class="checkbox__marker-icon"></span></span>
                                    </label>
                                </div>
                            </th>
                            <th class="table__th-sort"><span class="align-middle">Name</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__th-sort"><span class="align-middle">Email</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__th-sort"><span class="align-middle">Phone</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__th-sort"><span class="align-middle">Reg Date</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__th-sort"><span class="align-middle">Last Login</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__th-sort d-none d-sm-table-cell">
                                <span class="align-middle">Status</span>
                                <span class="sort sort--down"></span>
                            </th>
                            <th class="table__actions"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Pagination settings
                        $records_per_page = 10;
                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                        $offset = ($page - 1) * $records_per_page;

                        // Build the query based on search
                        $search_condition = "";
                        $params = [];
                        $types = "";

                        if (isset($_GET['search']) && !empty($_GET['search'])) {
                            $search = '%' . $_GET['search'] . '%';
                            $search_condition = "WHERE firstname LIKE ? OR lastname LIKE ? OR email LIKE ? OR phone LIKE ?";
                            $params = [$search, $search, $search, $search];
                            $types = "ssss";
                        }

                        // Get total filtered records for pagination
                        $count_sql = "SELECT COUNT(*) as total FROM users $search_condition";
                        if (!empty($params)) {
                            $stmt = $conn->prepare($count_sql);
                            $stmt->bind_param($types, ...$params);
                            $stmt->execute();
                            $total_filtered = $stmt->get_result()->fetch_assoc()['total'];
                        } else {
                            $total_filtered = $total_users;
                        }

                        // Main query
                        $sql = "SELECT * FROM users $search_condition ORDER BY created_at DESC LIMIT ? OFFSET ?";
                        $params[] = $records_per_page;
                        $params[] = $offset;
                        $types .= "ii";

                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param($types, ...$params);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        while($user = $result->fetch_assoc()):
                        ?>
                        <tr class="table__row">
                            <td class="table__td">
                                <div class="table__checkbox table__checkbox--all">
                                    <label class="checkbox">
                                        <input type="checkbox" data-checkbox="product">
                                        <span class="checkbox__marker"><span class="checkbox__marker-icon"></span></span>
                                    </label>
                                </div>
                            </td>
                            <td class="table__td">
                                <div class="media-item media-item--medium">
                                    <a class="media-item__icon color-red" href="#">
                                        <div class="media-item__icon-text">
                                            <?php echo strtoupper(substr($user['firstname'], 0, 1) . substr($user['lastname'], 0, 1)); ?>
                                        </div>
                                        <?php if($user['profile_image']): ?>
                                            <img class="media-item__thumb" src="../uploads/users/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="#">
                                        <?php endif; ?>
                                    </a>
                                    <div class="media-item__right">
                                        <h5 class="media-item__title">
                                            <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>
                                        </h5>
                                        <a class="text-sm text-grey" href="mailto:<?php echo htmlspecialchars($user['email']); ?>">
                                            <?php echo htmlspecialchars($user['email']); ?>
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="table__td text-light-theme"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td class="table__td text-dark-theme"><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td class="table__td text-light-theme">
                                <?php echo date('d.m.Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="table__td text-light-theme">
                                <?php echo $user['last_login'] ? date('d.m.Y', strtotime($user['last_login'])) : 'Never'; ?>
                            </td>
                            <td class="table__td d-none d-sm-table-cell">
                                <div class="table__status">
                                    <span class="table__status-icon color-<?php echo $user['status'] == 'active' ? 'green' : 'red'; ?>"></span>
                                    <?php echo ucfirst($user['status']); ?>
                                </div>
                            </td>
                            <td class="table__td table__actions">
                                <div class="items-more">
                                    <button class="items-more__button">
                                        <svg class="icon-icon-more">
                                            <use xlink:href="#icon-more"></use>
                                        </svg>
                                    </button>
                                    <div class="dropdown-items dropdown-items--right">
                                        <div class="dropdown-items__container">
                                            <ul class="dropdown-items__list">
                                                <li class="dropdown-items__item">
                                                    <a class="dropdown-items__link" href="update-user.php?id=<?php echo $user['userid']; ?>">
                                                        <span class="dropdown-items__link-icon">
                                                            <svg class="icon-icon-task-notes">
                                                                <use xlink:href="#icon-task-notes"></use>
                                                            </svg>
                                                        </span>
                                                        Edit
                                                    </a>
                                                </li>
                                                <li class="dropdown-items__item">
                                                    <a class="dropdown-items__link" href="../scripts/delete-user.php?id=<?php echo $user['userid']; ?>"
                                                       onclick="return confirm('Are you sure you want to delete this user?');">
                                                        <span class="dropdown-items__link-icon">
                                                            <svg class="icon-icon-trash">
                                                                <use xlink:href="#icon-trash"></use>
                                                            </svg>
                                                        </span>
                                                        Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr class="table__space">
                            <td colspan="7"></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="table-wrapper__footer">
                <div class="row">
                    <div class="table-wrapper__show-result col text-grey">
                        <span class="d-none d-sm-inline-block">Showing</span> 
                        <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_filtered); ?> 
                        <span class="d-none d-sm-inline-block">of <?php echo $total_filtered; ?> items</span>
                    </div>
                    <div class="table-wrapper__pagination col-auto">
                        <?php
                        $total_pages = ceil($total_filtered / $records_per_page);
                        if ($total_pages > 1):
                        ?>
                        <ol class="pagination">
                            <li class="pagination__item">
                                <a class="pagination__arrow pagination__arrow--prev" href="?page=<?php echo max(1, $page - 1); ?><?php echo isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : ''; ?>">
                                    <svg class="icon-icon-keyboard-left">
                                        <use xlink:href="#icon-keyboard-left"></use>
                                    </svg>
                                </a>
                            </li>
                            <?php
                            for ($i = 1; $i <= $total_pages; $i++) {
                                if ($i == 1 || $i == $total_pages || ($i >= $page - 2 && $i <= $page + 2)) {
                                    echo '<li class="pagination__item ' . ($i == $page ? 'active' : '') . '">';
                                    echo '<a class="pagination__link" href="?page=' . $i . 
                                         (isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : '') . 
                                         '">' . $i . '</a></li>';
                                } elseif ($i == $page - 3 || $i == $page + 3) {
                                    echo '<li class="pagination__item pagination__item--dots">...</li>';
                                }
                            }
                            ?>
                            <li class="pagination__item">
                                <a class="pagination__arrow pagination__arrow--next" href="?page=<?php echo min($total_pages, $page + 1); ?><?php echo isset($_GET['search']) ? '&search=' . htmlspecialchars($_GET['search']) : ''; ?>">
                                    <svg class="icon-icon-keyboard-right">
                                        <use xlink:href="#icon-keyboard-right"></use>
                                    </svg>
                                </a>
                            </li>
                        </ol>
                        <?php endif; ?>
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

</html>