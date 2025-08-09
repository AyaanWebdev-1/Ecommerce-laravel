<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Admin Panel</title>
    <style>
        /* General Styles */
        body {
            font-family: "Inter", sans-serif;
            margin: 0;
            background-color: #f3f4f6; /* Light gray background */
            color: #374151; /* Dark gray text */
        }

        .container {
            min-height: 100vh;
            display: flex;
            background-color: #f3f4f6;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 16rem; /* w-64 */
            background-color: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-lg */
            padding: 1.5rem; /* p-6 */
            border-top-right-radius: 0.5rem; /* rounded-r-lg */
            border-bottom-right-radius: 0.5rem; /* rounded-r-lg */
        }

        .sidebar h2 {
            font-size: 1.5rem; /* text-2xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
            margin-bottom: 2rem; /* mb-8 */
            border-radius: 0.5rem; /* rounded-lg */
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar li {
            margin-bottom: 1rem; /* mb-4 */
        }

        .sidebar-button {
            width: 100%; /* w-full */
            text-align: left; /* text-left */
            padding: 0.75rem 1rem; /* py-3 px-4 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: all 0.2s ease-in-out;
            background-color: transparent;
            border: none;
            cursor: pointer;
            font-size: 1rem; /* base text size */
            font-weight: 500; /* medium font */
            color: #374151; /* text-gray-700 */
        }

        .sidebar-button.active {
            background-color: #2563eb; /* bg-blue-600 */
            color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-md */
        }

        .sidebar-button:not(.active):hover {
            background-color: #f3f4f6; /* hover:bg-gray-100 */
            color: #2563eb; /* hover:text-blue-600 */
        }

        .sidebar-info {
            margin-top: 2rem; /* mt-8 */
            color: #4b5563; /* text-gray-600 */
            font-size: 0.875rem; /* text-sm */
        }

        .sidebar-info span {
            font-weight: 600; /* font-semibold */
            word-break: break-all; /* break-all */
        }

        /* Main Content Styles */
        .main-content {
            flex: 1; /* flex-1 */
            padding: 2rem; /* p-8 */
        }

        .message-container {
            padding: 1rem; /* p-4 */
            margin-bottom: 1rem; /* mb-4 */
            border-radius: 0.5rem; /* rounded-lg */
            color: white;
            display: none; /* hidden */
        }

        .message-success {
            background-color: #22c55e; /* bg-green-500 */
        }

        .message-error {
            background-color: #ef4444; /* bg-red-500 */
        }

        /* Section Styles */
        .content-section {
            background-color: white;
            padding: 2rem; /* p-8 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); /* shadow-lg */
        }

        .content-section h1 {
            font-size: 1.875rem; /* text-3xl */
            font-weight: 700; /* font-bold */
            color: #1f2937; /* text-gray-800 */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1rem; /* mb-4 */
        }

        .form-group label {
            display: block; /* block */
            color: #374151; /* text-gray-700 */
            font-size: 0.875rem; /* text-sm */
            font-weight: 700; /* font-bold */
            margin-bottom: 0.5rem; /* mb-2 */
        }

        .form-input, .form-textarea {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); /* shadow */
            -webkit-appearance: none; /* appearance-none */
            -moz-appearance: none; /* appearance-none */
            appearance: none; /* appearance-none */
            border: 1px solid #d1d5db; /* border */
            border-radius: 0.5rem; /* rounded-lg */
            width: 100%; /* w-full */
            padding: 0.5rem 0.75rem; /* py-2 px-3 */
            color: #374151; /* text-gray-700 */
            line-height: 1.25; /* leading-tight */
            outline: none; /* focus:outline-none */
            transition: all 0.2s ease-in-out;
        }

        .form-input:focus, .form-textarea:focus {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5); /* focus:ring-2 focus:ring-blue-500 */
            border-color: transparent; /* focus:border-transparent */
        }

        .form-textarea {
            height: 8rem; /* h-32 */
            resize: vertical; /* resize-y */
        }

        .image-preview {
            margin-top: 1rem; /* mt-4 */
            border-radius: 0.5rem; /* rounded-lg */
            max-width: 150px; /* max-w-[150px] */
            max-height: 150px; /* max-h-[150px] */
            object-fit: cover; /* object-cover */
            display: none;
        }

        .form-actions {
            display: flex; /* flex */
            align-items: center; /* items-center */
            justify-content: space-between; /* justify-between */
            margin-top: 1.5rem; /* added for better spacing */
        }

        .btn {
            font-weight: 700; /* font-bold */
            padding: 0.5rem 1rem; /* py-2 px-4 */
            border-radius: 0.5rem; /* rounded-lg */
            outline: none; /* focus:outline-none */
            transition: background-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border: none;
            cursor: pointer;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); /* default button shadow */
        }

        .btn:focus {
             box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5); /* focus:shadow-outline */
        }

        .btn-primary {
            background-color: #2563eb; /* bg-blue-600 */
            color: white;
        }

        .btn-primary:hover {
            background-color: #1d4ed8; /* hover:bg-blue-700 */
        }

        .btn-secondary {
            background-color: #6b7280; /* bg-gray-500 */
            color: white;
            margin-left: 1rem; /* ml-4 */
        }

        .btn-secondary:hover {
            background-color: #4b5563; /* hover:bg-gray-600 */
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto; /* overflow-x-auto */
        }

        .product-table {
            min-width: 100%; /* min-w-full */
            border-collapse: collapse; /* For border-divide-y effect */
            border-radius: 0.5rem; /* rounded-lg */
            overflow: hidden; /* For rounded corners to apply */
        }

        .product-table thead {
            background-color: #f9fafb; /* bg-gray-50 */
        }

        .product-table th {
            padding: 0.75rem 1.5rem; /* px-6 py-3 */
            text-align: left; /* text-left */
            font-size: 0.75rem; /* text-xs */
            font-weight: 500; /* font-medium */
            color: #6b7280; /* text-gray-500 */
            text-transform: uppercase; /* uppercase */
            letter-spacing: 0.05em; /* tracking-wider */
            border-bottom: 1px solid #e5e7eb; /* divide-y-2 */
        }

        .product-table th:first-child {
            border-top-left-radius: 0.5rem; /* rounded-tl-lg */
        }

        .product-table th:last-child {
            border-top-right-radius: 0.5rem; /* rounded-tr-lg */
        }

        .product-table tbody {
            background-color: white; /* bg-white */
        }

        .product-table td {
            padding: 1rem 1.5rem; /* px-6 py-4 */
            white-space: nowrap; /* whitespace-nowrap */
            border-bottom: 1px solid #e5e7eb; /* divide-y */
            font-size: 0.875rem; /* text-sm */
        }

        .product-table tbody tr:last-child td {
            border-bottom: none; /* Remove border from last row */
        }

        .product-table td img {
            width: 4rem; /* w-16 */
            height: 4rem; /* h-16 */
            object-fit: cover; /* object-cover */
            border-radius: 0.5rem; /* rounded-lg */
        }

        .product-table .product-name {
            font-weight: 500; /* font-medium */
            color: #111827; /* text-gray-900 */
        }

        .product-table .product-description {
            color: #6b7280; /* text-gray-500 */
            max-width: 20rem; /* max-w-xs */
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .product-table .action-buttons {
            font-weight: 500; /* font-medium */
        }

        .product-table .edit-btn {
            background-color: #3b82f6; /* bg-blue-500 */
            color: white;
            font-weight: 700;
            padding: 0.5rem 0.75rem; /* py-2 px-3 */
            border-radius: 0.5rem; /* rounded-lg */
            margin-right: 0.5rem; /* mr-2 */
            transition: background-color 0.2s ease-in-out;
        }

        .product-table .edit-btn:hover {
            background-color: #2563eb; /* hover:bg-blue-600 */
        }

        .product-table .delete-btn {
            background-color: #ef4444; /* bg-red-500 */
            color: white;
            font-weight: 700;
            padding: 0.5rem 0.75rem; /* py-2 px-3 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: background-color 0.2s ease-in-out;
        }

        .product-table .delete-btn:hover {
            background-color: #dc2626; /* hover:bg-red-600 */
        }

        .product-table tbody tr:hover {
            background-color: #eff6ff; /* hover:bg-blue-50 */
            transition: background-color 0.15s ease-in-out; /* transition-colors duration-150 */
        }

        .no-products-message {
            color: #4b5563; /* text-gray-600 */
        }

        /* Confirmation Modal */
        .modal {
            position: fixed; /* fixed */
            top: 0; /* inset-0 */
            right: 0; /* inset-0 */
            bottom: 0; /* inset-0 */
            left: 0; /* inset-0 */
            z-index: 50; /* z-50 */
            overflow: auto; /* overflow-auto */
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 2rem; /* p-8 */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); /* shadow-xl */
            max-width: 28rem; /* max-w-sm */
            width: 100%;
            margin-left: auto; /* mx-auto */
            margin-right: auto; /* mx-auto */
            margin-top: auto; /* my-auto */
            margin-bottom: auto; /* my-auto */
            border: 1px solid #bfdbfe; /* border border-blue-200 */
        }

        .modal-content h3 {
            font-size: 1.125rem; /* text-lg */
            line-height: 1.5rem; /* leading-6 */
            font-weight: 500; /* font-medium */
            color: #111827; /* text-gray-900 */
            margin-bottom: 1rem; /* mb-4 */
        }

        .modal-content p {
            font-size: 0.875rem; /* text-sm */
            color: #6b7280; /* text-gray-500 */
            margin-bottom: 1.5rem; /* mb-6 */
        }

        .modal-actions {
            display: flex; /* flex */
            justify-content: flex-end; /* justify-end */
            gap: 0.75rem; /* gap-3 */
        }

        .modal-btn {
            padding: 0.5rem 1rem; /* px-4 py-2 */
            border-radius: 0.5rem; /* rounded-lg */
            transition: background-color 0.2s ease-in-out;
            border: none;
            cursor: pointer;
            font-weight: 700;
        }

        .modal-btn-cancel {
            background-color: #d1d5db; /* bg-gray-300 */
            color: #1f2937; /* text-gray-800 */
        }

        .modal-btn-cancel:hover {
            background-color: #9ca3af; /* hover:bg-gray-400 */
        }

        .modal-btn-confirm {
            background-color: #dc2626; /* bg-red-600 */
            color: white;
        }

        .modal-btn-confirm:hover {
            background-color: #b91c1c; /* hover:bg-red-700 */
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li>
                        <button id="createProductTab" class="sidebar-button active">
                            Create Product
                        </button>
                    </li>
                    <li>
                        <button id="viewProductsTab" class="sidebar-button">
                            View Products
                        </button>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-info">
                <p>User ID: <span id="userIdDisplay">Loading...</span></p>
                <p>App ID: <span id="appIdDisplay"></span></p>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div id="messageContainer" class="message-container"></div>

            <!-- Create/Update Product Form -->
            <div id="createProductSection" class="content-section">
                <h1 id="formTitle">Create New Product</h1>
                <form id="productForm">
                    <input type="hidden" id="productIdToEdit">
                    <div class="form-group">
                        <label for="productImage">Product Image URL</label>
                        <input
                            type="url"
                            id="productImage"
                            class="form-input"
                            placeholder="Enter image URL (e.g., https://example.com/image.jpg)"
                        />
                        <img id="productImagePreview" src="" alt="Product Preview" class="image-preview" />
                    </div>
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input
                            type="text"
                            id="productName"
                            class="form-input"
                            placeholder="Enter product name"
                            required
                        />
                    </div>
                    <div class="form-group">
                        <label for="productPrice">Product Price</label>
                        <input
                            type="number"
                            id="productPrice"
                            class="form-input"
                            placeholder="Enter product price"
                            required
                            min="0"
                            step="0.01"
                        />
                    </div>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="productDescription">Product Description</label>
                        <textarea
                            id="productDescription"
                            class="form-textarea"
                            placeholder="Enter product description"
                            required
                        ></textarea>
                    </div>
                    <div class="form-actions">
                        <button
                            type="submit"
                            id="saveProductBtn"
                            class="btn btn-primary"
                        >
                            Save Product
                        </button>
                        <button
                            type="button"
                            id="cancelEditBtn"
                            class="btn btn-secondary"
                            style="display: none;"
                        >
                            Cancel Edit
                        </button>
                    </div>
                </form>
            </div>

            <!-- View Products Table -->
            <div id="viewProductsSection" class="content-section" style="display: none;">
                <h1>All Products</h1>
                <div id="noProductsMessage" class="no-products-message" style="display: none;">No products found. Start by creating some!</div>
                <div class="table-container">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            <!-- Product rows will be inserted here by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirmationModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h3>Confirm Deletion</h3>
            <p>Are you sure you want to delete this product? This action cannot be undone.</p>
            <div class="modal-actions">
                <button id="cancelDeleteBtn" class="modal-btn modal-btn-cancel">Cancel</button>
                <button id="confirmDeleteBtn" class="modal-btn modal-btn-confirm">Delete</button>
            </div>
        </div>
    </div>

    <!-- Firebase SDKs -->
    <script type="module">
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, collection, addDoc, deleteDoc, doc, onSnapshot, updateDoc } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";

        // Global variables for Firebase config and app ID, provided by the environment
        const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : {};
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

        let db;
        let auth;
        let currentUserId = null;
        let productToDeleteId = null; // Store ID for modal confirmation

        // UI Elements
        const createProductTab = document.getElementById('createProductTab');
        const viewProductsTab = document.getElementById('viewProductsTab');
        const createProductSection = document.getElementById('createProductSection');
        const viewProductsSection = document.getElementById('viewProductsSection');
        const messageContainer = document.getElementById('messageContainer');
        const userIdDisplay = document.getElementById('userIdDisplay');
        const appIdDisplay = document.getElementById('appIdDisplay');
        const productForm = document.getElementById('productForm');
        const productIdToEdit = document.getElementById('productIdToEdit');
        const productImageInput = document.getElementById('productImage');
        const productImagePreview = document.getElementById('productImagePreview');
        const productNameInput = document.getElementById('productName');
        const productPriceInput = document.getElementById('productPrice');
        const productDescriptionInput = document.getElementById('productDescription');
        const saveProductBtn = document.getElementById('saveProductBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const formTitle = document.getElementById('formTitle');
        const productsTableBody = document.getElementById('productsTableBody');
        const noProductsMessage = document.getElementById('noProductsMessage');
        const confirmationModal = document.getElementById('confirmationModal');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

        // --- Utility Functions ---
        function showMessage(message, isSuccess = true) {
            messageContainer.textContent = message;
            messageContainer.classList.remove('message-success', 'message-error');
            messageContainer.classList.add(isSuccess ? 'message-success' : 'message-error');
            messageContainer.style.display = 'block'; /* Show message */
            setTimeout(() => {
                messageContainer.style.display = 'none'; /* Hide after 3 seconds */
            }, 3000);
        }

        function clearForm() {
            productIdToEdit.value = '';
            productImageInput.value = '';
            productImagePreview.src = '';
            productImagePreview.style.display = 'none';
            productNameInput.value = '';
            productPriceInput.value = '';
            productDescriptionInput.value = '';
            saveProductBtn.textContent = 'Save Product';
            formTitle.textContent = 'Create New Product';
            cancelEditBtn.style.display = 'none';
        }

        function switchTab(tabName) {
            // Remove active class from all buttons
            document.querySelectorAll('.sidebar-button').forEach(btn => btn.classList.remove('active'));

            // Hide all sections
            createProductSection.style.display = 'none';
            viewProductsSection.style.display = 'none';

            // Show selected tab and add active class
            if (tabName === 'createProduct') {
                createProductSection.style.display = 'block';
                createProductTab.classList.add('active');
            } else if (tabName === 'viewProducts') {
                viewProductsSection.style.display = 'block';
                viewProductsTab.classList.add('active');
            }
        }

        function showConfirmationModal(productId) {
            productToDeleteId = productId;
            confirmationModal.style.display = 'flex'; /* Show modal */
        }

        function hideConfirmationModal() {
            productToDeleteId = null;
            confirmationModal.style.display = 'none'; /* Hide modal */
        }

        // --- Event Listeners ---
        createProductTab.addEventListener('click', () => {
            switchTab('createProduct');
            clearForm();
            showMessage(''); // Clear messages on tab switch
        });

        viewProductsTab.addEventListener('click', () => {
            switchTab('viewProducts');
            showMessage(''); // Clear messages on tab switch
        });

        productImageInput.addEventListener('input', () => {
            if (productImageInput.value) {
                productImagePreview.src = productImageInput.value;
                productImagePreview.style.display = 'block';
                // Handle image loading error
                productImagePreview.onerror = () => {
                    productImagePreview.src = 'https://placehold.co/150x150/CCCCCC/FFFFFF?text=No+Image';
                };
            } else {
                productImagePreview.style.display = 'none';
                productImagePreview.src = ''; // Clear src if input is empty
            }
        });

        productForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            showMessage(''); // Clear previous messages

            if (!db) {
                showMessage('Database not initialized. Please try again.', false);
                return;
            }

            const name = productNameInput.value;
            const price = parseFloat(productPriceInput.value);
            const description = productDescriptionInput.value;
            const imageUrl = productImageInput.value || `https://placehold.co/150x150/CCE5FF/000000?text=Product`;
            const editingId = productIdToEdit.value;

            const productData = {
                name,
                price,
                description,
                imageUrl,
                createdAt: new Date()
            };

            try {
                if (editingId) {
                    // Update existing product
                    const productDocRef = doc(db, `artifacts/${appId}/public/data/products`, editingId);
                    await updateDoc(productDocRef, productData);
                    showMessage('Product updated successfully!', true);
                } else {
                    // Add new product
                    await addDoc(collection(db, `artifacts/${appId}/public/data/products`), productData);
                    showMessage('Product added successfully!', true);
                }
                clearForm();
                switchTab('viewProducts'); // Switch to view products tab after creating/updating
            } catch (error) {
                console.error('Error saving product:', error);
                showMessage(`Failed to save product: ${error.message}`, false);
            }
        });

        cancelEditBtn.addEventListener('click', () => {
            clearForm();
            switchTab('createProduct'); // Stay on create product tab but clear form
        });

        confirmDeleteBtn.addEventListener('click', async () => {
            if (!db || !productToDeleteId) {
                showMessage('Error: Cannot delete product. Database or product ID missing.', false);
                hideConfirmationModal();
                return;
            }

            try {
                const productDocRef = doc(db, `artifacts/${appId}/public/data/products`, productToDeleteId);
                await deleteDoc(productDocRef);
                showMessage('Product deleted successfully!', true);
            } catch (error) {
                console.error('Error deleting product:', error);
                showMessage(`Failed to delete product: ${error.message}`, false);
            } finally {
                hideConfirmationModal();
            }
        });

        cancelDeleteBtn.addEventListener('click', () => {
            hideConfirmationModal();
        });


        // --- Firebase Initialization and Data Handling ---
        window.onload = async () => {
            try {
                const app = initializeApp(firebaseConfig);
                db = getFirestore(app);
                auth = getAuth(app);

                appIdDisplay.textContent = appId; // Display app ID

                // Sign in anonymously or with custom token
                try {
                    if (initialAuthToken) {
                        await signInWithCustomToken(auth, initialAuthToken);
                    } else {
                        await signInAnonymously(auth);
                    }
                } catch (error) {
                    console.error("Firebase authentication error:", error);
                    showMessage(`Authentication failed: ${error.message}`, false);
                }

                // Set up auth state listener
                onAuthStateChanged(auth, (user) => {
                    if (user) {
                        currentUserId = user.uid;
                        userIdDisplay.textContent = currentUserId;
                        listenForProducts(); // Start listening for products once authenticated
                    } else {
                        currentUserId = null;
                        userIdDisplay.textContent = 'Not authenticated';
                        productsTableBody.innerHTML = ''; // Clear table if not authenticated
                        noProductsMessage.style.display = 'block';
                    }
                });

                // Set initial tab
                switchTab('createProduct');

            } catch (error) {
                console.error("Failed to initialize Firebase:", error);
                showMessage(`Firebase initialization failed: ${error.message}`, false);
            }
        };

        function listenForProducts() {
            if (!db || !currentUserId) {
                console.warn("Firestore or User ID not ready for listening to products.");
                return;
            }

            const productsCollectionRef = collection(db, `artifacts/${appId}/public/data/products`);
            onSnapshot(productsCollectionRef, (snapshot) => {
                productsTableBody.innerHTML = ''; // Clear existing rows
                const products = [];
                snapshot.forEach(doc => {
                    products.push({ id: doc.id, ...doc.data() });
                });

                if (products.length === 0) {
                    noProductsMessage.style.display = 'block';
                } else {
                    noProductsMessage.style.display = 'none';
                    products.forEach(product => {
                        const row = productsTableBody.insertRow();
                        row.classList.add('product-row'); // Add class for hover effect

                        row.innerHTML = `
                            <td>
                                <img src="${product.imageUrl}" alt="${product.name}"
                                    onerror="this.onerror=null;this.src='https://placehold.co/64x64/CCCCCC/FFFFFF?text=No+Image';" />
                            </td>
                            <td class="product-name">${product.name}</td>
                            <td>$${product.price.toFixed(2)}</td>
                            <td class="product-description">${product.description}</td>
                            <td class="action-buttons">
                                <button data-id="${product.id}"
                                    data-name="${product.name}"
                                    data-price="${product.price}"
                                    data-description="${product.description}"
                                    data-image="${product.imageUrl}"
                                    class="edit-btn">
                                    Update
                                </button>
                                <button data-id="${product.id}"
                                    class="delete-btn">
                                    Delete
                                </button>
                            </td>
                        `;
                    });

                    // Attach event listeners to new buttons (delegation or re-attach)
                    productsTableBody.querySelectorAll('.edit-btn').forEach(button => {
                        button.addEventListener('click', (e) => {
                            const id = e.target.dataset.id;
                            const name = e.target.dataset.name;
                            const price = parseFloat(e.target.dataset.price);
                            const description = e.target.dataset.description;
                            const image = e.target.dataset.image;

                            productIdToEdit.value = id;
                            productNameInput.value = name;
                            productPriceInput.value = price;
                            productDescriptionInput.value = description;
                            productImageInput.value = image;
                            productImagePreview.src = image;
                            productImagePreview.style.display = 'block';
                            productImagePreview.onerror = () => {
                                productImagePreview.src = 'https://placehold.co/150x150/CCCCCC/FFFFFF?text=No+Image';
                            };

                            saveProductBtn.textContent = 'Update Product';
                            formTitle.textContent = 'Update Product';
                            cancelEditBtn.style.display = 'inline-block';
                            switchTab('createProduct'); // Go back to create product tab for editing
                        });
                    });

                    productsTableBody.querySelectorAll('.delete-btn').forEach(button => {
                        button.addEventListener('click', (e) => {
                            const id = e.target.dataset.id;
                            showConfirmationModal(id);
                        });
                    });
                }
            }, (error) => {
                console.error("Error fetching products:", error);
                showMessage(`Error loading products: ${error.message}`, false);
            });
        }
    </script>
</body>
</html>
