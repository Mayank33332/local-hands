<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalHands - Find Local Workers</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1E88E5;
            --accent-green: #43A047;
            --bg-color: #FFFFFF;
            --text-primary: #212121;
            --text-secondary: #757575;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Top Header */
        .top-header {
            background: white;
            padding: 14px 20px;
            border-bottom: 1px solid #F0F0F0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .location-section {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .location-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .location-icon i {
            color: white;
            font-size: 16px;
        }

        .location-text {
            display: flex;
            flex-direction: column;
        }

        .location-label {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .location-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .location-name i {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            background: #F8F8F8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .icon-btn:hover {
            background: #EFEFEF;
            transform: scale(1.05);
        }

        .icon-btn i {
            color: var(--text-primary);
            font-size: 16px;
        }

        /* Main Content */
        .main-content {
            max-width: 480px;
            margin: 0 auto;
            padding: 0 20px 24px;
        }

        /* Search Bar */
        .search-section {
            padding: 16px 0;
        }

        .search-wrapper {
            position: relative;
            background: #F8F8F8;
            border-radius: 12px;
            overflow: hidden;
        }

        .search-input {
            width: 100%;
            padding: 14px 46px 14px 46px;
            border: none;
            background: transparent;
            font-size: 15px;
            color: var(--text-primary);
        }

        .search-input:focus {
            outline: none;
        }

        .search-input::placeholder {
            color: #999;
        }

        .search-icon-left {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
        }

        .search-icon-right {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-size: 16px;
            cursor: pointer;
        }

        /* Banner Section */
        .banner-section {
            margin: 16px 0 24px;
        }

        .promo-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .banner-content {
            flex: 1;
        }

        .banner-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .banner-title {
            font-size: 18px;
            font-weight: 800;
            color: white;
            margin-bottom: 4px;
        }

        .banner-subtitle {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
        }

        .banner-icon {
            font-size: 50px;
            opacity: 0.2;
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .see-all {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-blue);
            text-decoration: none;
        }

        /* Categories Grid - Blinkit Style */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .category-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .category-item:active {
            transform: scale(0.95);
        }

        .category-icon-wrapper {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #FFE5E5, #FFF0E5);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .category-item:hover .category-icon-wrapper {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .category-item:nth-child(1) .category-icon-wrapper {
            background: linear-gradient(135deg, #FFF4E6, #FFE5E5);
        }

        .category-item:nth-child(2) .category-icon-wrapper {
            background: linear-gradient(135deg, #E3F2FD, #E8F5E9);
        }

        .category-item:nth-child(3) .category-icon-wrapper {
            background: linear-gradient(135deg, #FFF3E0, #FFE5E5);
        }

        .category-item:nth-child(4) .category-icon-wrapper {
            background: linear-gradient(135deg, #E1F5FE, #F3E5F5);
        }

        .category-item:nth-child(5) .category-icon-wrapper {
            background: linear-gradient(135deg, #FCE4EC, #FFF9C4);
        }

        .category-item:nth-child(6) .category-icon-wrapper {
            background: linear-gradient(135deg, #F1F8E9, #E8F5E9);
        }

        .category-item:nth-child(7) .category-icon-wrapper {
            background: linear-gradient(135deg, #FFF8E1, #FFE5E5);
        }

        .category-item:nth-child(8) .category-icon-wrapper {
            background: linear-gradient(135deg, #E0F2F1, #E8F5E9);
        }

        .category-icon-wrapper i {
            font-size: 32px;
        }

        .category-item:nth-child(1) .category-icon-wrapper i {
            color: #FF6B35;
        }

        .category-item:nth-child(2) .category-icon-wrapper i {
            color: #1E88E5;
        }

        .category-item:nth-child(3) .category-icon-wrapper i {
            color: #F57C00;
        }

        .category-item:nth-child(4) .category-icon-wrapper i {
            color: #00ACC1;
        }

        .category-item:nth-child(5) .category-icon-wrapper i {
            color: #E91E63;
        }

        .category-item:nth-child(6) .category-icon-wrapper i {
            color: #43A047;
        }

        .category-item:nth-child(7) .category-icon-wrapper i {
            color: #FB8C00;
        }

        .category-item:nth-child(8) .category-icon-wrapper i {
            color: #00897B;
        }

        .category-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-primary);
            text-align: center;
            line-height: 1.3;
        }

        /* Popular Workers - Rapido/Zomato Style */
        .workers-scroll {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 4px;
            margin-bottom: 32px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .workers-scroll::-webkit-scrollbar {
            display: none;
        }

        .worker-card {
            min-width: 200px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #F0F0F0;
        }

        .worker-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .worker-image {
            width: 100%;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .worker-image i {
            font-size: 50px;
            color: rgba(255, 255, 255, 0.9);
        }

        .worker-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--accent-green);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 12px;
            text-transform: uppercase;
        }

        .worker-info {
            padding: 12px;
        }

        .worker-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .worker-role {
            font-size: 12px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .worker-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .worker-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #FFA000;
        }

        .worker-distance {
            font-size: 12px;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 3px;
        }

        /* Quick Services - Swiggy Style */
        .quick-services {
            background: linear-gradient(135deg, #F8F9FA, #FFFFFF);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid #F0F0F0;
        }

        .quick-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .quick-item {
            background: white;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #F0F0F0;
        }

        .quick-item:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .quick-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #FF6B6B, #FF8E53);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quick-item:nth-child(2) .quick-icon {
            background: linear-gradient(135deg, #4FACFE, #00F2FE);
        }

        .quick-item:nth-child(3) .quick-icon {
            background: linear-gradient(135deg, #43E97B, #38F9D7);
        }

        .quick-item:nth-child(4) .quick-icon {
            background: linear-gradient(135deg, #FA709A, #FEE140);
        }

        .quick-icon i {
            color: white;
            font-size: 20px;
        }

        .quick-text {
            flex: 1;
        }

        .quick-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2px;
        }

        .quick-sublabel {
            font-size: 11px;
            color: var(--text-secondary);
        }

        /* Bottom Spacing */
        .bottom-space {
            height: 80px;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #F0F0F0;
            padding: 12px 0 8px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
        }

        .bottom-nav-content {
            max-width: 480px;
            margin: 0 auto;
            display: flex;
            justify-content: space-around;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            cursor: pointer;
            transition: all 0.3s;
            padding: 4px 16px;
        }

        .nav-item i {
            font-size: 22px;
            color: #999;
            transition: all 0.3s;
        }

        .nav-item.active i {
            color: var(--primary-blue);
        }

        .nav-label {
            font-size: 11px;
            font-weight: 600;
            color: #999;
            transition: all 0.3s;
        }

        .nav-item.active .nav-label {
            color: var(--primary-blue);
        }

        @media (max-width: 380px) {
            .categories-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .category-icon-wrapper {
                width: 60px;
                height: 60px;
            }

            .category-icon-wrapper i {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <div class="top-header">
        <div class="header-content">
            <div class="location-section">
                <div class="location-icon">
                    <i class="fas fa-location-dot"></i>
                </div>
                <div class="location-text">
                    <div class="location-label">Location</div>
                    <div class="location-name">
                        Anand, Gujarat
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
            <div class="header-actions">
                <button class="icon-btn">
                    <i class="far fa-bell"></i>
                </button>
                <button class="icon-btn">
                    <i class="far fa-user-circle"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Search Bar -->
        <div class="search-section">
            <div class="search-wrapper">
                <i class="fas fa-search search-icon-left"></i>
                <input type="text" class="search-input" placeholder="Search for services, workers...">
                <i class="fas fa-microphone search-icon-right"></i>
            </div>
        </div>

        <!-- Promo Banner -->
        <div class="banner-section">
            <div class="promo-banner">
                <div class="banner-content">
                    <div class="banner-tag">🎉 New User</div>
                    <div class="banner-title">Get 20% OFF</div>
                    <div class="banner-subtitle">On your first booking</div>
                </div>
                <i class="fas fa-gift banner-icon" style="color: white;"></i>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="section-header">
            <div class="section-title">All Services</div>
        </div>
        <div class="categories-grid">
            <div class="category-item" onclick="selectService('Electrician')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-plug"></i>
                </div>
                <div class="category-label">Electrician</div>
            </div>
            <div class="category-item" onclick="selectService('Plumber')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-wrench"></i>
                </div>
                <div class="category-label">Plumber</div>
            </div>
            <div class="category-item" onclick="selectService('Carpenter')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-hammer"></i>
                </div>
                <div class="category-label">Carpenter</div>
            </div>
            <div class="category-item" onclick="selectService('AC Repair')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-fan"></i>
                </div>
                <div class="category-label">AC Repair</div>
            </div>
            <div class="category-item" onclick="selectService('Painter')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-paint-roller"></i>
                </div>
                <div class="category-label">Painter</div>
            </div>
            <div class="category-item" onclick="selectService('Cleaner')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-broom"></i>
                </div>
                <div class="category-label">Cleaner</div>
            </div>
            <div class="category-item" onclick="selectService('Mason')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-trowel-bricks"></i>
                </div>
                <div class="category-label">Mason</div>
            </div>
            <div class="category-item" onclick="selectService('Gardener')">
                <div class="category-icon-wrapper">
                    <i class="fas fa-seedling"></i>
                </div>
                <div class="category-label">Gardener</div>
            </div>
        </div>

        <!-- Popular Workers -->
        <div class="section-header">
            <div class="section-title">Popular Near You</div>
            <a href="#" class="see-all">See All</a>
        </div>
        <div class="workers-scroll">
            <div class="worker-card">
                <div class="worker-image">
                    <i class="fas fa-user-tie"></i>
                    <div class="worker-badge">Available</div>
                </div>
                <div class="worker-info">
                    <div class="worker-name">Rajesh Kumar</div>
                    <div class="worker-role">Electrician</div>
                    <div class="worker-meta">
                        <div class="worker-rating">
                            <i class="fas fa-star"></i>
                            4.8
                        </div>
                        <div class="worker-distance">
                            <i class="fas fa-location-dot"></i>
                            2.5 km
                        </div>
                    </div>
                </div>
            </div>
            <div class="worker-card">
                <div class="worker-image" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-user-tie"></i>
                    <div class="worker-badge">Available</div>
                </div>
                <div class="worker-info">
                    <div class="worker-name">Amit Patel</div>
                    <div class="worker-role">Plumber</div>
                    <div class="worker-meta">
                        <div class="worker-rating">
                            <i class="fas fa-star"></i>
                            4.9
                        </div>
                        <div class="worker-distance">
                            <i class="fas fa-location-dot"></i>
                            1.8 km
                        </div>
                    </div>
                </div>
            </div>
            <div class="worker-card">
                <div class="worker-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-user-tie"></i>
                    <div class="worker-badge">Available</div>
                </div>
                <div class="worker-info">
                    <div class="worker-name">Suresh Singh</div>
                    <div class="worker-role">Carpenter</div>
                    <div class="worker-meta">
                        <div class="worker-rating">
                            <i class="fas fa-star"></i>
                            4.7
                        </div>
                        <div class="worker-distance">
                            <i class="fas fa-location-dot"></i>
                            3.2 km
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Services -->
        <div class="quick-services">
            <div class="quick-title">Quick Actions</div>
            <div class="quick-grid">
                <div class="quick-item" onclick="viewBookings()">
                    <div class="quick-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="quick-text">
                        <div class="quick-label">My Bookings</div>
                        <div class="quick-sublabel">View history</div>
                    </div>
                </div>
                <div class="quick-item" onclick="viewFavorites()">
                    <div class="quick-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="quick-text">
                        <div class="quick-label">Favorites</div>
                        <div class="quick-sublabel">Saved workers</div>
                    </div>
                </div>
                <div class="quick-item" onclick="viewOffers()">
                    <div class="quick-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="quick-text">
                        <div class="quick-label">Offers</div>
                        <div class="quick-sublabel">Discounts</div>
                    </div>
                </div>
                <div class="quick-item" onclick="getHelp()">
                    <div class="quick-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div class="quick-text">
                        <div class="quick-label">Help</div>
                        <div class="quick-sublabel">Support 24/7</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-space"></div>
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <div class="bottom-nav-content">
            <div class="nav-item active">
                <i class="fas fa-home"></i>
                <div class="nav-label">Home</div>
            </div>
            <div class="nav-item">
                <i class="fas fa-search"></i>
                <div class="nav-label">Search</div>
            </div>
            <div class="nav-item">
                <i class="fas fa-clock"></i>
                <div class="nav-label">Bookings</div>
            </div>
            <div class="nav-item">
                <i class="fas fa-user"></i>
                <div class="nav-label">Profile</div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectService(serviceName) {
            console.log('Selected service:', serviceName);
            alert(`Finding ${serviceName} near you...`);
        }

        function viewBookings() {
            alert('Opening your bookings...');
        }

        function viewFavorites() {
            alert('Opening favorite workers...');
        }

        function viewOffers() {
            alert('View all offers and discounts...');
        }

        function getHelp() {
            alert('Opening help & support...');
        }

        // Bottom nav interactions
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Touch feedback
        document.querySelectorAll('.category-item, .worker-card, .quick-item').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.style.opacity = '0.7';
            });
            element.addEventListener('touchend', function() {
                this.style.opacity = '1';
            });
        });
    </script>
</body>
</html>