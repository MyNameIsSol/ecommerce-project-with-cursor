<div class="sidebar-backdrop"></div>
<div class="page-wrapper">
    <header class="header">
        <div class="header__inner">
            <div class="container-fluid">
                <div class="header__row row justify-content-between">
                    <div class="header__col-left col d-flex align-items-center">
                        <div class="header__left-toggle">
                            <button class="header__toggle-menu toggle-sidebar" type="button">
                                <svg class="icon-icon-menu">
                                    <use xlink:href="#icon-menu"></use>
                                </svg>
                            </button>
                            
                        </div>
                    </div>
                    <div class="header__col-right col d-flex align-items-center">
                     
                        <div class="header__profile dropdown">
                            <a class="header__profile-toggle dropdown__toggle" href="#" data-toggle="dropdown">
                                <div class="header__profile-image">
                                    <?php if (isset($_SESSION['admin_profile_image'])): ?>
                                        <img src="../uploads/admins/<?php echo htmlspecialchars($_SESSION['admin_profile_image']); ?>" alt="Profile Image" />
                                    <?php else: ?>
                                        <span class="header__profile-image-text"><?php echo $admin_initials; ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="header__profile-text">
                                    <span><?php echo htmlspecialchars($admin_firstname . ' ' . $admin_lastname); ?></span>
                                </div>
                                <span class="icon-arrow-down">
                                    <svg class="icon-icon-arrow-down">
                                        <use xlink:href="#icon-arrow-down"></use>
                                    </svg>
                                </span>
                            </a>
                            <div class="profile-dropdown dropdown-menu dropdown-menu--right"><a
                                    class="profile-dropdown__item dropdown-menu__item" href="admin-profile.php" tabindex="0"><span
                                        class="profile-dropdown__icon">
                                        <svg class="icon-icon-user">
                                            <use xlink:href="#icon-user"></use>
                                        </svg></span><span>My Profile</span></a>
                                      <a
                                    class="profile-dropdown__item dropdown-menu__item" href="settings.php" tabindex="0"><span
                                        class="profile-dropdown__icon">
                                        <svg class="icon-icon-settings">
                                            <use xlink:href="#icon-settings"></use>
                                        </svg></span><span>Settings</span></a>
                                <div class="dropdown-menu__divider"></div><a
                                    class="profile-dropdown__item dropdown-menu__item" href="../scripts/logout.php" tabindex="0"><span
                                        class="profile-dropdown__icon">
                                        <svg class="icon-icon-logout">
                                            <use xlink:href="#icon-logout"></use>
                                        </svg></span><span>Logout</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <aside class="sidebar">
        <div class="sidebar__backdrop"></div>
        <div class="sidebar__container">
            <div class="sidebar__top">
                <div class="container container--sm">
                    <a class="sidebar__logo" href="index.html">
                        <img class="sidebar__logo-icon" src="../uploads/logo/ecom-logo.png" alt="#" width="44" />
                        <!-- <div class="sidebar__logo-text">E-Commerce</div> -->
                    </a>
                </div>
            </div>
            <div class="sidebar__content" data-simplebar="data-simplebar">
                <nav class="sidebar__nav">
                    <ul class="sidebar__menu">
                        <li class="sidebar__menu-item"><a class="sidebar__link active" href="index.php"
                                aria-expanded="true"><span class="sidebar__link-icon">
                                    <svg class="icon-icon-dashboard">
                                        <use xlink:href="#icon-dashboard"></use>
                                    </svg></span><span class="sidebar__link-text">Dashboard</span></a>
                        </li>
                        <li class="sidebar__menu-item"><a class="sidebar__link" href="products.html"
                                data-toggle="collapse" data-target="#Products" aria-expanded="false"><span
                                    class="sidebar__link-icon">
                                    <svg class="icon-icon-cart">
                                        <use xlink:href="#icon-cart"></use>
                                    </svg></span><span class="sidebar__link-text">Products</span><span
                                    class="sidebar__link-arrow">
                                    <svg class="icon-icon-keyboard-down">
                                        <use xlink:href="#icon-keyboard-down"></use>
                                    </svg></span></a>
                            <div class="collapse" id="Products">
                                <ul class="sidebar__collapse-menu">
                                    <li class="sidebar__menu-item"><a class="sidebar__link" href="add-category.php"><span
                                                class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">Categories</span></a>
                                    </li>
                                    <li class="sidebar__menu-item"><a class="sidebar__link" href="products.php"><span
                                                class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">All Products</span></a>
                                    </li>
                                    <li class="sidebar__menu-item"><a class="sidebar__link"
                                            href="add-product.php"><span class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">Add Product</span></a>
                                    </li>
                                    <li class="sidebar__menu-item"><a class="sidebar__link"
                                            href="image-previews.php"><span class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">Image Previews</span></a>
                                    </li>
                                    <li class="sidebar__menu-item"><a class="sidebar__link"
                                            href="add-image-preview.php"><span class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">Add Image Preview</span></a>
                                    </li>
                                   
                                </ul>
                            </div>
                        </li>
                        <li class="sidebar__menu-item"><a class="sidebar__link" href="products.html"
                                data-toggle="collapse" data-target="#Users" aria-expanded="false"><span
                                    class="sidebar__link-icon">
                                    <svg class="icon-icon-user">
                                        <use xlink:href="#icon-user"></use>
                                    </svg></span><span class="sidebar__link-text">Users</span><span
                                    class="sidebar__link-arrow">
                                    <svg class="icon-icon-keyboard-down">
                                        <use xlink:href="#icon-keyboard-down"></use>
                                    </svg></span></a>
                            <div class="collapse" id="Users">
                                <ul class="sidebar__collapse-menu">
                                    <li class="sidebar__menu-item"><a class="sidebar__link" href="users.php"><span
                                                class="sidebar__link-signal"></span><span
                                                class="sidebar__link-text">All User</span></a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="sidebar__menu-item"><a class="sidebar__link" href="all-orders.php"
                                aria-expanded="false"><span class="sidebar__link-icon">
                                <svg class="icon-icon-status">
                                        <use xlink:href="#icon-status"></use>
                                    </svg></span><span class="sidebar__link-text">All Orders</span></a>
                        </li>
                      
                       
                        <li class="sidebar__menu-item"><a class="sidebar__link" href="settings.php"
                                aria-expanded="false"><span class="sidebar__link-icon">
                                    <svg class="icon-icon-settings">
                                        <use xlink:href="#icon-settings"></use>
                                    </svg></span><span class="sidebar__link-text">Settings</span></a>
                        </li>
                       
                        <li class="sidebar__menu-item"><a class="sidebar__link" href="../scripts/logout.php"
                                aria-expanded="false"><span class="sidebar__link-icon">
                                    <svg class="icon-icon-logout">
                                        <use xlink:href="#icon-logout"></use>
                                    </svg></span><span class="sidebar__link-text">Logout</span></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </aside>