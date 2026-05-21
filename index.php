<?php
error_reporting(0);
include('config/connection.php');
$sql = $db->query("SELECT * FROM tbl_user");
$row = $db->fetchArray($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System - HTML/JS (Local Data & Settings)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="bg-gray-900 text-white">

    <div id="loading-overlay" class="fixed inset-0 bg-gray-900 bg-opacity-75 flex flex-col items-center justify-center z-[1001]">
        <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-orange-500 mb-4"></div>
        <p id="loading-message" class="text-xl">Loading Products...</p>
    </div>

    <div id="alertModal" class="modal">
        <div class="modal-content">
            <h3 class="text-lg font-semibold mb-2">Alert</h3>
            <p id="alertMessage" class="mb-4">An alert message.</p>
            <button id="alertModalClose" class="modal-close-button">Close</button>
        </div>
    </div>
    
    <div class="flex flex-col lg:flex-row h-screen">
        <!-- Main Content Area (POS View and Settings View will toggle here) -->
        <div id="mainContentArea" class="lg:w-3/5 xl:w-2/3 p-4 overflow-y-auto flex flex-col">
            <header id="appHeader" class="mb-4">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-2">
                    <div id="storeInfoBlock">
                        <h1 class="text-2xl font-bold text-orange-400">Costco Wholesale</h1>
                        <p class="text-sm text-gray-400">Location: B1 MAZE S669. Session: <span id="currentUserId" class="font-mono">Local</span></p>
                    </div>
                    <div class="flex items-center space-x-2 mt-2 sm:mt-0">
                        <div class="relative w-full max-w-xs sm:max-w-md" id="searchContainer">
                            <input
                                type="text"
                                id="searchTerm"
                                placeholder="Search for items..."
                                class="w-full p-3 pl-10 bg-gray-800 border border-gray-700 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none"
                            />
                            <svg class="icon absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 h-5 w-5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        </div>
                        <button id="settingsButton" title="Settings" class="p-3 bg-gray-700 hover:bg-gray-600 rounded-lg">
                            <svg class="icon h-5 w-5 text-white" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        </button>
                    </div>
                </div>
                <div id="mobileUserInfoAndCartToggle" class="flex items-center justify-between lg:hidden mt-4 mb-2">
                    <div class="flex items-center space-x-2">
                        <img id="currentUserAvatarMobile" src="" alt="User" class="w-10 h-10 rounded-full border-2 border-orange-400"/>
                        <div>
                            <p id="currentUserNameMobile" class="font-semibold text-sm">Local User</p>
                            <p id="currentUserRoleMobile" class="text-xs text-gray-400">Point of Sale Operator</p>
                        </div>
                    </div>
                    <button id="mobileCartToggle" class="relative p-2 bg-orange-500 rounded-md hover:bg-orange-600">
                        <svg class="icon h-6 w-6" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        <span id="mobileCartBadge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center" style="display: none;">0</span>
                    </button>
                </div>
            </header>

            <!-- POS View Content -->
            <div id="posViewContent">
                <nav id="categoriesContainer" class="mb-4 overflow-x-auto whitespace-nowrap pb-2"></nav>
                <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 flex-grow"></div>
                <div id="noProductsMessage" class="text-center py-10 text-gray-400 hidden-view">
                    <svg class="icon mx-auto mb-2 h-12 w-12" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
                    <p class="text-xl">No products found.</p>
                </div>
            </div>

            <!-- Settings View Content -->
            <div id="settingsViewOuter" class="hidden-view flex-grow flex flex-col">
                 <div class="flex justify-between items-center mb-6 pt-2">
                    <h2 class="text-3xl font-semibold">Settings</h2>
                    <button id="backToPosButton" class="px-4 py-2 bg-orange-500 hover:bg-orange-600 rounded-lg text-sm font-medium">Back to POS</button>
                </div>
                <div class="flex flex-col lg:flex-row flex-grow gap-4 overflow-hidden">
                    <!-- Settings Sidebar -->
                    <nav class="settings-sidebar bg-gray-800 p-4 rounded-lg space-y-2 lg:overflow-y-auto custom-scrollbar">
                        <div id="manageProductsNav" class="settings-nav-item">
                            <svg class="icon mr-2" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4-8-4m16 0v10l-8 4-8-4V7"></path><path d="M12 22v-8"></path></svg>
                            Manage Products
                        </div>
                        <div id="manageCategoriesNav" class="settings-nav-item">
                             <svg class="icon mr-2" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                            Manage Categories
                        </div>
                    </nav>
                    <!-- Settings Main Content Area -->
                    <div class="settings-content bg-gray-800 p-6 rounded-lg shadow-xl overflow-y-auto custom-scrollbar">
                        <!-- Manage Products View -->
                        <div id="settingsProductsView" class="hidden-view">
                            <form id="addProductForm" class="space-y-4 mb-8">
                                <h3 id="productFormTitle" class="text-xl font-medium border-b border-gray-700 pb-2 mb-4">Add New Product</h3>
                                <input type="hidden" id="editingProductId">
                                <div>
                                    <label for="newProductName" class="block text-sm font-medium text-gray-300 mb-1">Product Name</label>
                                    <input type="text" id="newProductName" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="newProductPrice" class="block text-sm font-medium text-gray-300 mb-1">Price ($)</label>
                                        <input type="number" id="newProductPrice" step="0.01" min="0" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                    </div>
                                    <div>
                                        <label for="newProductCategorySelect" class="block text-sm font-medium text-gray-300 mb-1">Category</label>
                                        <select id="newProductCategorySelect" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md"></select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="newProductItemNumber" class="block text-sm font-medium text-gray-300 mb-1">Item Number (#)</label>
                                        <input type="text" id="newProductItemNumber" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                    </div>
                                    <div>
                                        <label for="newProductStock" class="block text-sm font-medium text-gray-300 mb-1">Stock</label>
                                        <input type="number" id="newProductStock" min="0" step="1" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                    </div>
                                    <div>
                                        <label for="newProductTax" class="block text-sm font-medium text-gray-300 mb-1">Tax (%)</label>
                                        <input type="number" id="newProductTax" min="0" step="0.01" value="0" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                    </div>
                                </div>
                                <button id="productFormSubmitButton" type="submit" class="w-full sm:w-auto px-6 py-2 bg-green-500 hover:bg-green-600 rounded-lg font-medium">Add Product</button>
                                <button id="productFormCancelEditButton" type="button" class="w-full sm:w-auto px-6 py-2 bg-gray-500 hover:bg-gray-600 rounded-lg font-medium hidden-view ml-2">Cancel Edit</button>
                            </form>
                            <h3 class="text-xl font-medium border-b border-gray-700 pb-2 mb-4 mt-8">Existing Products</h3>
                            <div class="overflow-x-auto">
                                <table id="existingProductsTable" class="min-w-full">
                                    <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Item #</th><th>Stock</th><th>Tax (%)</th><th>Actions</th></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                        <!-- Manage Categories View -->
                        <div id="settingsCategoriesView" class="hidden-view">
                            <form id="addCategoryForm" class="space-y-4 mb-8">
                                <h3 class="text-xl font-medium border-b border-gray-700 pb-2 mb-4">Add New Category</h3>
                                <div>
                                    <label for="newCategoryName" class="block text-sm font-medium text-gray-300 mb-1">Category Name</label>
                                    <input type="text" id="newCategoryName" required class="w-full p-2 bg-gray-700 border border-gray-600 rounded-md">
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="newCategoryStatus" class="h-4 w-4 text-orange-600 border-gray-500 rounded focus:ring-orange-500" checked>
                                    <label for="newCategoryStatus" class="ml-2 block text-sm text-gray-300">Active</label>
                                </div>
                                <button type="submit" class="w-full sm:w-auto px-6 py-2 bg-green-500 hover:bg-green-600 rounded-lg font-medium">Add Category</button>
                            </form>
                            <h3 class="text-xl font-medium border-b border-gray-700 pb-2 mb-4 mt-8">Existing Categories</h3>
                             <div class="overflow-x-auto">
                                <table id="existingCategoriesTable" class="min-w-full">
                                    <thead><tr><th>Name</th><th>Status</th><th>Actions</th></tr></thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer id="posFooter" class="mt-auto pt-4 border-t border-gray-700 hidden lg:flex items-center justify-between">
                 <div class="flex items-center space-x-3">
                    <img id="currentUserAvatarDesktop" src="" alt="User" class="w-10 h-10 rounded-full border-2 border-orange-400"/>
                    <div>
                        <p id="currentUserNameDesktop" class="font-semibold">Local User</p>
                        <p id="currentUserRoleDesktop" class="text-sm text-gray-400">Point of Sale Operator</p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Right Panel: Cart/Order Summary -->
        <div id="cartPanel" class="fixed inset-0 z-30 bg-gray-900 bg-opacity-95 lg:bg-opacity-100 lg:static lg:z-auto lg:w-2/5 xl:w-1/3 p-4 border-l border-gray-700 flex flex-col transition-transform duration-300 ease-in-out translate-x-full lg:translate-x-0">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Order #<span id="orderNumber">S12345</span></h2>
                <button id="clearOrderButton" class="text-sm text-red-400 hover:text-red-300 flex items-center">
                     <svg class="icon mr-1" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                    Clear Order
                </button>
                 <button id="closeMobileCartButton" class="lg:hidden p-1 text-gray-300 hover:text-white">
                    <svg class="icon h-6 w-6" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div id="cartItemsContainer" class="flex-grow overflow-y-auto space-y-3 pr-1 custom-scrollbar"></div>
            <div id="emptyCartMessage" class="text-center py-10 text-gray-400">
                <svg class="icon mx-auto mb-2 h-12 w-12" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <p>Your cart is empty.</p>
            </div>
            <div class="mt-auto pt-4 border-t border-gray-700">
                <div class="flex items-center mb-3">
                    <input type="text" id="voucherCode" placeholder="Voucher Code" class="flex-grow p-2 bg-gray-800 border border-gray-700 rounded-l-md"/>
                    <button id="applyVoucherButton" class="p-2 bg-orange-500 text-white rounded-r-md hover:bg-orange-600 text-sm font-semibold">Apply</button>
                </div>
                <p id="voucherMessage" class="text-xs text-green-400 mb-1" style="display: none;"></p>
                <div class="space-y-1 text-sm mb-4">
                    <div class="flex justify-between"><span>Sub Total:</span><span id="subTotalAmount">$0.00</span></div>
                    <div class="flex justify-between text-green-400" id="discountLine" style="display: none;">
                        <span>Discount (<span id="discountPercentText">0</span>%):</span><span id="discountAmount">-$0.00</span>
                    </div>
                    <div class="flex justify-between"><span>Tax (<span id="taxRateText">5</span>%):</span><span id="taxAmount">$0.00</span></div>
                    <hr class="border-gray-700 my-1" />
                    <div class="flex justify-between font-bold text-lg"><span>Total:</span><span id="totalAmount">$0.00</span></div>
                </div>
                <button id="payNowButton" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg">Pay Now</button>
            </div>
        </div>
    </div>

    <script>
        // --- DOM Elements ---
        const loadingOverlay = document.getElementById('loading-overlay');
        const loadingMessage = document.getElementById('loading-message');
        
        const mainContentArea = document.getElementById('mainContentArea');
        const appHeader = document.getElementById('appHeader'); // Get the main header element
        const storeInfoBlock = document.getElementById('storeInfoBlock'); // For store title/location
        const searchContainer = document.getElementById('searchContainer'); // For search input

        const posViewContent = document.getElementById('posViewContent');
        const settingsViewOuter = document.getElementById('settingsViewOuter'); 
        const mobileUserInfoAndCartToggle = document.getElementById('mobileUserInfoAndCartToggle');
        const posFooter = document.getElementById('posFooter');

        const productGrid = document.getElementById('productGrid');
        const categoriesContainer = document.getElementById('categoriesContainer');
        const cartItemsContainer = document.getElementById('cartItemsContainer');
        const subTotalAmountEl = document.getElementById('subTotalAmount');
        const discountLineEl = document.getElementById('discountLine');
        const discountPercentTextEl = document.getElementById('discountPercentText');
        const discountAmountEl = document.getElementById('discountAmount');
        const taxAmountEl = document.getElementById('taxAmount');
        const taxRateTextEl = document.getElementById('taxRateText'); 
        const totalAmountEl = document.getElementById('totalAmount');
        const searchTermInput = document.getElementById('searchTerm');
        const clearOrderButton = document.getElementById('clearOrderButton');
        const voucherCodeInput = document.getElementById('voucherCode');
        const applyVoucherButton = document.getElementById('applyVoucherButton');
        const voucherMessageEl = document.getElementById('voucherMessage');
        const emptyCartMessageEl = document.getElementById('emptyCartMessage');
        const noProductsMessageEl = document.getElementById('noProductsMessage');
        const orderNumberEl = document.getElementById('orderNumber');
        
        const mobileCartToggle = document.getElementById('mobileCartToggle');
        const mobileCartBadge = document.getElementById('mobileCartBadge');
        const cartPanel = document.getElementById('cartPanel');
        const closeMobileCartButton = document.getElementById('closeMobileCartButton');

        const alertModal = document.getElementById('alertModal');
        const alertMessageEl = document.getElementById('alertMessage');
        const alertModalClose = document.getElementById('alertModalClose');

        // Settings View Elements
        const settingsButton = document.getElementById('settingsButton');
        const backToPosButton = document.getElementById('backToPosButton');
        
        const settingsProductsView = document.getElementById('settingsProductsView');
        const addProductForm = document.getElementById('addProductForm');
        const productFormTitle = document.getElementById('productFormTitle');
        const editingProductIdInput = document.getElementById('editingProductId');
        const productCategorySelect = document.getElementById('newProductCategorySelect');
        const existingProductsTableBody = document.getElementById('existingProductsTable').getElementsByTagName('tbody')[0];
        const productFormSubmitButton = document.getElementById('productFormSubmitButton');
        const productFormCancelEditButton = document.getElementById('productFormCancelEditButton');

        const settingsCategoriesView = document.getElementById('settingsCategoriesView');
        const addCategoryForm = document.getElementById('addCategoryForm');
        const existingCategoriesTableBody = document.getElementById('existingCategoriesTable').getElementsByTagName('tbody')[0];

        const manageProductsNav = document.getElementById('manageProductsNav');
        const manageCategoriesNav = document.getElementById('manageCategoriesNav');

        // Map product names to their corresponding images
        const productImageMap = {
            'shoes': 'image/men-shird/11.jpg',
            'Women': 'image/men-shird/12.jpg',
            'Men': 'image/men-shird/bn-1-1.jpg',
            'Youth & Baby': 'image/men-shird/bn-1-9.jpg',
            'Home & living': 'image/men-shird/bn-1-9.webp',
            'Phone Cases': 'image/men-shird/11.jpg'
        };

        function placeholderImage(text, width = 100, height = 100) {
            // Check if there's a mapped image for this product
            if (productImageMap[text]) {
                return productImageMap[text];
            }
            // Fallback: cycle through available images based on text hash
            const availableImages = [
                'image/men-shird/11.jpg',
                'image/men-shird/12.jpg',
                'image/men-shird/bn-1-1.jpg',
                'image/men-shird/bn-1-9.jpg',
                'image/men-shird/bn-1-9.webp'
            ];
            // Simple hash to pick an image based on product name
            let hash = 0;
            for (let i = 0; i < text.length; i++) {
                hash = ((hash << 5) - hash) + text.charCodeAt(i);
                hash = hash & hash;
            }
            const index = Math.abs(hash) % availableImages.length;
            return availableImages[index];
        }

        const localUser = {
            name: 'Local User',
            role: 'Point of Sale Operator',
            avatar: placeholderImage('LU', 40, 40) 
        };
        document.getElementById('currentUserNameMobile').textContent = localUser.name;
        document.getElementById('currentUserRoleMobile').textContent = localUser.role;
        document.getElementById('currentUserAvatarMobile').src = localUser.avatar;
        document.getElementById('currentUserNameDesktop').textContent = localUser.name;
        document.getElementById('currentUserRoleDesktop').textContent = localUser.role;
        document.getElementById('currentUserAvatarDesktop').src = localUser.avatar;

        // --- App State ---
        let allProducts = [];
        let allCategories = [];
        let cart = [];
        let currentPosCategory = 'All Items'; 
        let discountPercent = 0;
        const globalTaxRate = 0.05; 
        let currentView = 'pos'; 
        let editingProductId = null;

        const initialProductsData = [
            { id: 'prod1', name: 'shoes', price: 9.85, category: 'shoes', itemNumber: '#001', stock: 50, tax: 5 },
            { id: 'prod2', name: 'Women', price: 13.05, category: 'Women', itemNumber: '#002', stock: 30, tax: 5 },
            { id: 'prod3', name: 'Men', price: 4.35, category: 'Men', itemNumber: '#003', stock: 100, tax: 0 },
            { id: 'prod7', name: 'Youth & Baby', price: 3.56, category: 'Youth', itemNumber: '#007', stock: 150, tax: 0 },
            { id: 'prod12', name: 'Home & living', price: 35.82, category: 'Home & living', itemNumber: '#012', stock: 20, tax: 10 },
            { id: 'prod13', name: 'Phone Cases', price: 25.00, category: 'Phone Cases', itemNumber: '#013', stock: 100, tax: 0 },
        ];
        
        function showAlertModal(message) { 
            alertMessageEl.textContent = message;
            alertModal.style.display = 'flex';
        }
        alertModalClose.addEventListener('click', () => {
            alertModal.style.display = 'none';
        });
        window.addEventListener('click', (event) => {
            if (event.target === alertModal) {
                alertModal.style.display = 'none';
            }
        });
        
        function navigateToView(viewName) {
            currentView = viewName;
            // Hide all main views first
            posViewContent.classList.add('hidden-view');
            settingsViewOuter.classList.add('hidden-view');
            
            // Hide all settings sub-views
            settingsProductsView.classList.add('hidden-view');
            settingsCategoriesView.classList.add('hidden-view');

            // Reset active nav items
            manageProductsNav.classList.remove('active');
            manageCategoriesNav.classList.remove('active');

            // Default POS layout
            mainContentArea.classList.add('lg:w-3/5', 'xl:w-2/3');
            mainContentArea.classList.remove('w-full');
            cartPanel.classList.remove('hidden-view');
            if (storeInfoBlock) storeInfoBlock.classList.remove('hidden-view');
            if (searchContainer) searchContainer.classList.remove('hidden-view');
            mobileUserInfoAndCartToggle.classList.remove('hidden-view');
            if (posFooter) posFooter.classList.remove('hidden-view');
            searchTermInput.disabled = false;


            if (viewName === 'pos') {
                posViewContent.classList.remove('hidden-view');
                renderProducts(); 
                renderCategoriesForPos();
            } else if (viewName.startsWith('settings')) {
                // Settings view specific layout adjustments
                mainContentArea.classList.remove('lg:w-3/5', 'xl:w-2/3');
                mainContentArea.classList.add('w-full');
                cartPanel.classList.add('hidden-view'); 

                if (storeInfoBlock) storeInfoBlock.classList.add('hidden-view');
                if (searchContainer) searchContainer.classList.add('hidden-view');
                mobileUserInfoAndCartToggle.classList.add('hidden-view');
                if (posFooter) posFooter.classList.add('hidden-view');

                settingsViewOuter.classList.remove('hidden-view');
                searchTermInput.disabled = true;

                if (viewName === 'settings-products') {
                    settingsProductsView.classList.remove('hidden-view');
                    manageProductsNav.classList.add('active');
                    renderProductListTable();
                    populateCategoryDropdown();
                    resetProductForm();
                } else if (viewName === 'settings-categories') {
                    settingsCategoriesView.classList.remove('hidden-view');
                    manageCategoriesNav.classList.add('active');
                    renderCategoryListTable();
                }
            }
        }

        function setupInitialData() {
            loadingMessage.textContent = "Loading Data...";
            setTimeout(() => {
                allProducts = initialProductsData.map(p => ({
                    ...p, 
                    imageUrl: placeholderImage(p.name, 100, 80) 
                }));
                const uniqueCategories = [...new Set(allProducts.map(p => p.category.trim()).filter(Boolean))];
                allCategories = uniqueCategories.map((catName, index) => ({
                    id: 'cat-' + Date.now() + '-' + index,
                    name: catName,
                    isActive: true 
                }));
                
                console.log("Initial products and categories loaded.");
                loadingOverlay.style.display = 'none';
                navigateToView('pos'); 
            }, 500); 
        }

        function renderProducts() { 
            while (productGrid.firstChild) {
                productGrid.removeChild(productGrid.firstChild);
            }
            const searchTerm = searchTermInput.value.toLowerCase();
            const activeCategoryNames = allCategories.filter(c => c.isActive).map(c => c.name);

            const filtered = allProducts.filter(p => {
                const productCategoryIsActive = activeCategoryNames.includes(p.category);
                const matchesPosCategory = currentPosCategory === 'All Items' ? productCategoryIsActive : (p.category === currentPosCategory && productCategoryIsActive);
                const matchesSearch = (p.name.toLowerCase().includes(searchTerm) || (p.itemNumber && p.itemNumber.toLowerCase().includes(searchTerm)));
                return matchesPosCategory && matchesSearch;
            });

            noProductsMessageEl.classList.toggle('hidden-view', filtered.length > 0);

            filtered.forEach(product => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'bg-gray-800 p-3 rounded-lg shadow-md flex flex-col items-center text-center hover:shadow-orange-500/30 transition-shadow duration-200';
                const img = document.createElement('img');
                img.src = product.imageUrl;
                img.alt = product.name;
                img.className = 'w-full h-20 object-contain mb-2 rounded';
                img.onerror = () => { img.src = placeholderImage(product.name, 100, 80); };
                itemDiv.appendChild(img);
                const nameH3 = document.createElement('h3');
                nameH3.className = 'text-sm font-semibold mb-1 h-10 flex items-center justify-center';
                nameH3.textContent = product.name;
                itemDiv.appendChild(nameH3);
                const itemNumP = document.createElement('p');
                itemNumP.className = 'text-xs text-gray-400 mb-1';
                itemNumP.textContent = product.itemNumber || 'N/A';
                itemDiv.appendChild(itemNumP);
                const priceP = document.createElement('p');
                priceP.className = 'text-lg font-bold text-orange-400 mb-2';
                priceP.textContent = `$${(product.price || 0).toFixed(2)}`;
                itemDiv.appendChild(priceP);
                const addButton = document.createElement('button');
                addButton.dataset.id = product.id;
                addButton.className = 'add-to-cart-btn w-full bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-md text-sm font-medium transition-colors';
                addButton.textContent = 'Add to Cart';
                itemDiv.appendChild(addButton);
                productGrid.appendChild(itemDiv);
            });
        }

        function renderCategoriesForPos() { 
            while (categoriesContainer.firstChild) {
                categoriesContainer.removeChild(categoriesContainer.firstChild);
            }
            const activePosCategories = ['All Items', ...allCategories.filter(c => c.isActive).map(c => c.name)];
            activePosCategories.forEach(categoryName => {
                const button = document.createElement('button');
                button.textContent = categoryName;
                button.className = `category-btn px-4 py-2 mr-2 rounded-lg text-sm font-medium transition-colors ${currentPosCategory === categoryName ? 'bg-orange-500 text-white' : 'bg-gray-700 hover:bg-gray-600'}`;
                button.dataset.category = categoryName;
                categoriesContainer.appendChild(button);
            });
        }

        function renderCategoryListTable() {
            existingCategoriesTableBody.innerHTML = ''; 
            allCategories.forEach(cat => {
                const row = existingCategoriesTableBody.insertRow();
                row.insertCell().textContent = cat.name;
                const statusCell = row.insertCell();
                const statusCheckbox = document.createElement('input');
                statusCheckbox.type = 'checkbox';
                statusCheckbox.checked = cat.isActive;
                statusCheckbox.className = 'h-4 w-4 text-orange-600 border-gray-500 rounded focus:ring-orange-500 align-middle';
                statusCheckbox.onchange = () => toggleCategoryStatus(cat.id);
                statusCell.appendChild(statusCheckbox);
                const statusLabel = document.createElement('span');
                statusLabel.className = 'ml-2 align-middle';
                statusLabel.textContent = cat.isActive ? ' Active' : ' Inactive';
                statusCell.appendChild(statusLabel);

                const actionsCell = row.insertCell();
                const deleteCatButton = document.createElement('button');
                deleteCatButton.innerHTML = `<svg class="icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Delete`;
                deleteCatButton.className = 'action-button bg-red-500 hover:bg-red-600 text-white';
                deleteCatButton.onclick = () => handleDeleteCategory(cat.id);
                actionsCell.appendChild(deleteCatButton);
            });
        }

        function handleAddCategory(event) {
            event.preventDefault();
            const nameInput = document.getElementById('newCategoryName');
            const statusCheckbox = document.getElementById('newCategoryStatus');
            const name = nameInput.value.trim();
            const isActive = statusCheckbox.checked;

            if (!name) {
                showAlertModal("Category name cannot be empty.");
                return;
            }
            if (allCategories.some(cat => cat.name.toLowerCase() === name.toLowerCase())) {
                showAlertModal(`Category "${name}" already exists.`);
                return;
            }
            const newCategory = {
                id: 'cat-' + Date.now() + '-' + Math.random().toString(36).substr(2, 5),
                name, isActive
            };
            allCategories.push(newCategory);
            renderCategoryListTable();
            populateCategoryDropdown(); 
            renderCategoriesForPos(); 
            showAlertModal(`Category "${name}" added.`);
            addCategoryForm.reset();
            statusCheckbox.checked = true; 
        }
        
        function toggleCategoryStatus(categoryId) {
            const category = allCategories.find(cat => cat.id === categoryId);
            if (category) {
                category.isActive = !category.isActive;
                renderCategoryListTable();
                populateCategoryDropdown();
                renderCategoriesForPos(); 
                renderProducts(); 
                showAlertModal(`Category "${category.name}" status updated to ${category.isActive ? 'Active' : 'Inactive'}.`);
            }
        }
        
        function handleDeleteCategory(categoryId) {
            const categoryToDelete = allCategories.find(cat => cat.id === categoryId);
            if (!categoryToDelete) return;
            const isCategoryUsed = allProducts.some(prod => prod.category === categoryToDelete.name);
            if (isCategoryUsed) {
                showAlertModal(`Category "${categoryToDelete.name}" is in use. Reassign products before deleting.`);
                return;
            }
            if (confirm(`Delete category "${categoryToDelete.name}"? This cannot be undone.`)) {
                 allCategories = allCategories.filter(cat => cat.id !== categoryId);
                 renderCategoryListTable();
                 populateCategoryDropdown();
                 renderCategoriesForPos();
                 showAlertModal(`Category "${categoryToDelete.name}" deleted.`);
            }
        }

        function populateCategoryDropdown() {
            productCategorySelect.innerHTML = '<option value="">Select Category</option>'; 
            allCategories.filter(cat => cat.isActive).forEach(cat => { 
                const option = document.createElement('option');
                option.value = cat.name;
                option.textContent = cat.name;
                productCategorySelect.appendChild(option);
            });
        }

        function renderProductListTable() {
            existingProductsTableBody.innerHTML = ''; 
            allProducts.forEach(prod => {
                const row = existingProductsTableBody.insertRow();
                row.insertCell().textContent = prod.name;
                row.insertCell().textContent = prod.category;
                row.insertCell().textContent = `$${(prod.price || 0).toFixed(2)}`;
                row.insertCell().textContent = prod.itemNumber || 'N/A';
                row.insertCell().textContent = prod.stock;
                row.insertCell().textContent = `${prod.tax || 0}%`;
                const actionsCell = row.insertCell();
                const editButton = document.createElement('button');
                editButton.innerHTML = `<svg class="icon" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Edit`;
                editButton.className = 'action-button bg-blue-500 hover:bg-blue-600 text-white';
                editButton.onclick = () => handleEditProduct(prod.id);
                actionsCell.appendChild(editButton);
                const deleteButton = document.createElement('button');
                deleteButton.innerHTML = `<svg class="icon" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg> Delete`;
                deleteButton.className = 'action-button bg-red-500 hover:bg-red-600 text-white';
                deleteButton.onclick = () => handleDeleteProduct(prod.id);
                actionsCell.appendChild(deleteButton);
            });
        }
        
        function resetProductForm() {
            addProductForm.reset();
            editingProductId = null;
            editingProductIdInput.value = '';
            productFormTitle.textContent = "Add New Product";
            productFormSubmitButton.textContent = "Add Product";
            productFormSubmitButton.classList.remove('bg-yellow-500', 'hover:bg-yellow-600');
            productFormSubmitButton.classList.add('bg-green-500', 'hover:bg-green-600');
            productFormCancelEditButton.classList.add('hidden-view');
        }

        function handleAddOrUpdateProduct(event) {
            event.preventDefault();
            const name = document.getElementById('newProductName').value.trim();
            const price = parseFloat(document.getElementById('newProductPrice').value);
            const category = productCategorySelect.value;
            const itemNumber = document.getElementById('newProductItemNumber').value.trim();
            const stock = parseInt(document.getElementById('newProductStock').value, 10);
            const tax = parseFloat(document.getElementById('newProductTax').value) || 0; 

            if (!name || isNaN(price) || price < 0 || !category || !itemNumber || isNaN(stock) || stock < 0 || isNaN(tax) || tax < 0) {
                showAlertModal("Please fill all fields correctly. Tax must be non-negative.");
                return;
            }
            if (editingProductId) { 
                const productIndex = allProducts.findIndex(p => p.id === editingProductId);
                if (productIndex > -1) {
                    allProducts[productIndex] = {
                        ...allProducts[productIndex], 
                        name, price, category, itemNumber, stock, tax
                    };
                    showAlertModal(`Product "${name}" updated.`);
                }
            } else { 
                const newProduct = {
                    id: 'userProd-' + Date.now() + '-' + Math.random().toString(36).substr(2, 5),
                    name, price, category, itemNumber, stock, tax,
                    imageUrl: placeholderImage(name, 100, 80)
                };
                allProducts.push(newProduct);
                showAlertModal(`Product "${name}" added.`);
            }
            renderProductListTable();
            renderProducts(); 
            renderCategoriesForPos(); 
            resetProductForm();
        }

        function handleEditProduct(productId) {
            const product = allProducts.find(p => p.id === productId);
            if (!product) return;
            editingProductId = productId;
            document.getElementById('newProductName').value = product.name;
            document.getElementById('newProductPrice').value = product.price;
            productCategorySelect.value = product.category; 
            document.getElementById('newProductItemNumber').value = product.itemNumber;
            document.getElementById('newProductStock').value = product.stock;
            document.getElementById('newProductTax').value = product.tax || 0;
            productFormTitle.textContent = "Edit Product";
            productFormSubmitButton.textContent = "Update Product";
            productFormSubmitButton.classList.remove('bg-green-500', 'hover:bg-green-600');
            productFormSubmitButton.classList.add('bg-yellow-500', 'hover:bg-yellow-600');
            productFormCancelEditButton.classList.remove('hidden-view');
            addProductForm.scrollIntoView({ behavior: 'smooth' });
        }
        
        productFormCancelEditButton.addEventListener('click', resetProductForm);

        function handleDeleteProduct(productId) {
            const product = allProducts.find(p => p.id === productId);
            if (!product) return;
            if (confirm(`Delete product "${product.name}"? This cannot be undone.`)) {
                allProducts = allProducts.filter(p => p.id !== productId);
                renderProductListTable();
                renderProducts(); 
                renderCategoriesForPos(); 
                showAlertModal(`Product "${product.name}" deleted.`);
                 // If currently editing this product, reset form
                if (editingProductId === productId) {
                    resetProductForm();
                }
            }
        }

        function renderCart() {
            while (cartItemsContainer.firstChild) {
                cartItemsContainer.removeChild(cartItemsContainer.firstChild);
            }
            if (cart.length === 0) {
                emptyCartMessageEl.style.display = 'block';
            } else {
                emptyCartMessageEl.style.display = 'none';
                cart.forEach(item => {
                    const cartItemDiv = document.createElement('div');
                    cartItemDiv.className = 'flex items-center bg-gray-800 p-2 rounded-lg';
                    const img = document.createElement('img');
                    img.src = item.imageUrl;
                    img.alt = item.name;
                    img.className = 'w-12 h-12 object-contain rounded mr-3';
                    img.onerror = () => { img.src = placeholderImage(item.name, 50, 50); };
                    cartItemDiv.appendChild(img);
                    const infoDiv = document.createElement('div');
                    infoDiv.className = 'flex-grow';
                    const nameP = document.createElement('p');
                    nameP.className = 'text-sm font-medium';
                    nameP.textContent = item.name;
                    infoDiv.appendChild(nameP);
                    const priceP = document.createElement('p');
                    priceP.className = 'text-xs text-gray-400';
                    priceP.textContent = `$${(item.price || 0).toFixed(2)} each`;
                    infoDiv.appendChild(priceP);
                    cartItemDiv.appendChild(infoDiv);
                    const controlsDiv = document.createElement('div');
                    controlsDiv.className = 'flex items-center space-x-1 sm:space-x-2 mx-1 sm:mx-2';
                    const decreaseBtn = document.createElement('button');
                    decreaseBtn.dataset.id = item.id;
                    decreaseBtn.className = 'decrease-qty-btn p-1 text-gray-400 hover:text-white rounded-full hover:bg-gray-700 transition-colors';
                    decreaseBtn.innerHTML = `<svg class="icon h-5 w-5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line></svg>`;
                    controlsDiv.appendChild(decreaseBtn);
                    const qtySpan = document.createElement('span');
                    qtySpan.className = 'text-sm w-5 text-center';
                    qtySpan.textContent = item.quantity;
                    controlsDiv.appendChild(qtySpan);
                    const increaseBtn = document.createElement('button');
                    increaseBtn.dataset.id = item.id;
                    increaseBtn.className = 'increase-qty-btn p-1 text-gray-400 hover:text-white rounded-full hover:bg-gray-700 transition-colors';
                    increaseBtn.innerHTML = `<svg class="icon h-5 w-5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>`;
                    controlsDiv.appendChild(increaseBtn);
                    cartItemDiv.appendChild(controlsDiv);
                    const itemTotalP = document.createElement('p');
                    itemTotalP.className = 'text-sm font-semibold w-16 text-right';
                    itemTotalP.textContent = `$${((item.price || 0) * item.quantity).toFixed(2)}`;
                    cartItemDiv.appendChild(itemTotalP);
                    const removeBtn = document.createElement('button');
                    removeBtn.dataset.id = item.id;
                    removeBtn.className = 'remove-item-btn ml-2 p-1 text-red-500 hover:text-red-400 rounded-full hover:bg-gray-700 transition-colors';
                    removeBtn.innerHTML = `<svg class="icon h-5 w-5" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>`;
                    cartItemDiv.appendChild(removeBtn);
                    cartItemsContainer.appendChild(cartItemDiv);
                });
            }
            updateCartBadge();
            calculateTotals();
        }
        
        function updateCartBadge() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            mobileCartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
            if (totalItems > 0) mobileCartBadge.textContent = totalItems;
        }

        function calculateTotals() {
            let subtotal = 0;
            let totalTaxAmount = 0;
            cart.forEach(item => {
                const itemSubtotal = (item.price || 0) * item.quantity;
                subtotal += itemSubtotal;
                const itemTaxRate = (item.tax || 0) / 100; 
                totalTaxAmount += itemSubtotal * itemTaxRate;
            });
            const discountVal = (subtotal * discountPercent) / 100;
            // Tax calculation: Sum of individual product taxes. Discount applied on pre-tax subtotal.
            const total = subtotal - discountVal + totalTaxAmount;

            subTotalAmountEl.textContent = `$${subtotal.toFixed(2)}`;
            // Display an effective "average" tax rate, or just the sum. For now, let's use global for display simplicity.
            taxRateTextEl.textContent = (globalTaxRate * 100).toFixed(0); // This might be misleading if items have different taxes.
            taxAmountEl.textContent = `$${totalTaxAmount.toFixed(2)}`; // Show the sum of actual taxes.
            totalAmountEl.textContent = `$${total.toFixed(2)}`;

            if (discountPercent > 0) {
                discountPercentTextEl.textContent = discountPercent;
                discountAmountEl.textContent = `-$${discountVal.toFixed(2)}`;
                discountLineEl.style.display = 'flex';
            } else {
                discountLineEl.style.display = 'none';
            }
        }
        
        function generateOrderNumber() {
            orderNumberEl.textContent = `S${Math.floor(10000 + Math.random() * 90000)}`;
        }

        // --- Event Listeners ---
        settingsButton.addEventListener('click', () => navigateToView('settings-products'));
        backToPosButton.addEventListener('click', () => navigateToView('pos'));
        manageProductsNav.addEventListener('click', () => navigateToView('settings-products'));
        manageCategoriesNav.addEventListener('click', () => navigateToView('settings-categories'));

        addProductForm.addEventListener('submit', handleAddOrUpdateProduct);
        addCategoryForm.addEventListener('submit', handleAddCategory);

        productGrid.addEventListener('click', e => {
            const button = e.target.closest('.add-to-cart-btn'); 
            if (button) {
                const productId = button.dataset.id;
                const product = allProducts.find(p => p.id === productId);
                if (product) {
                    const existingItem = cart.find(item => item.id === productId);
                    if (existingItem) {
                        if(existingItem.quantity < product.stock) existingItem.quantity++;
                        else showAlertModal(`Stock limit for ${product.name} reached.`);
                    } else {
                        if(product.stock > 0) cart.push({ ...product, quantity: 1 });
                        else showAlertModal(`${product.name} is out of stock.`);
                    }
                    renderCart();
                }
            }
        });

        cartItemsContainer.addEventListener('click', e => {
            const button = e.target.closest('button'); 
            if (!button) return;
            const productId = button.dataset.id;
            const itemInCart = cart.find(i => i.id === productId);
            const originalProduct = allProducts.find(p => p.id === productId);
            if (button.classList.contains('increase-qty-btn') || button.closest('.increase-qty-btn')) {
                if (itemInCart && originalProduct && itemInCart.quantity < originalProduct.stock) itemInCart.quantity++;
                else if (itemInCart && originalProduct) showAlertModal(`Stock limit for ${originalProduct.name}.`);
            } else if (button.classList.contains('decrease-qty-btn') || button.closest('.decrease-qty-btn')) {
                if (itemInCart) {
                    itemInCart.quantity--;
                    if (itemInCart.quantity < 1) cart = cart.filter(i => i.id !== productId);
                }
            } else if (button.classList.contains('remove-item-btn') || button.closest('.remove-item-btn')) {
                cart = cart.filter(i => i.id !== productId);
            }
            renderCart();
        });

        categoriesContainer.addEventListener('click', e => {
             const button = e.target.closest('.category-btn');
            if (button) {
                currentPosCategory = button.dataset.category;
                renderProducts(); 
                const allCategoryButtons = categoriesContainer.querySelectorAll('.category-btn');
                allCategoryButtons.forEach(btn => {
                    btn.classList.toggle('bg-orange-500', btn.dataset.category === currentPosCategory);
                    btn.classList.toggle('text-white', btn.dataset.category === currentPosCategory);
                    btn.classList.toggle('bg-gray-700', btn.dataset.category !== currentPosCategory);
                    btn.classList.toggle('hover:bg-gray-600', btn.dataset.category !== currentPosCategory);
                });
            }
        });

        searchTermInput.addEventListener('input', renderProducts);
        clearOrderButton.addEventListener('click', () => { 
            cart = []; discountPercent = 0; voucherCodeInput.value = ''; 
            voucherMessageEl.style.display = 'none'; generateOrderNumber(); renderCart();
        });
        applyVoucherButton.addEventListener('click', () => { 
            const code = voucherCodeInput.value.toUpperCase(); voucherMessageEl.style.display = 'block';
            if (code === 'SAVE10') { discountPercent = 10; voucherMessageEl.textContent = 'SAVE10 - 10% off';}
            else if (code === 'PROMO5') { discountPercent = 5; voucherMessageEl.textContent = 'PROMO5 - 5% off';}
            else { discountPercent = 0; voucherMessageEl.textContent = 'Invalid code.';}
            calculateTotals();
        });
        payNowButton.addEventListener('click', () => { 
             if (cart.length === 0) { showAlertModal("Cart is empty."); return; }
            showAlertModal(`Paid ${totalAmountEl.textContent}! Order #${orderNumberEl.textContent}.`); 
            clearOrderButton.click(); 
        });
        mobileCartToggle.addEventListener('click', () => { 
            cartPanel.classList.toggle('translate-x-full');
            if (!cartPanel.classList.contains('translate-x-full')) cartPanel.classList.remove('hidden-view');
        });
        closeMobileCartButton.addEventListener('click', () => cartPanel.classList.add('translate-x-full'));

        // --- Initial Load ---
        document.addEventListener('DOMContentLoaded', () => {
            setupInitialData(); 
        });

    </script>
</body>
</html>