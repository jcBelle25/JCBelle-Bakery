<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCBelle Bakery - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink-light: #FFE5E5;
            --pink-medium: #FFB6C1;
            --pink-dark: #FF91A4;
            --pink-accent: #FF6B9D;
            --white: #FFFFFF;
            --text-dark: #5D3A3A;
            --text-light: #8B6B6B;
            --success: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
        }

        body {
            font-family: 'Quicksand', sans-serif;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1920 1080"><defs><linearGradient id="bg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:%23FFE5E5;stop-opacity:1" /><stop offset="50%" style="stop-color:%23FFF0F5;stop-opacity:1" /><stop offset="100%" style="stop-color:%23FFE5E5;stop-opacity:1" /></linearGradient><radialGradient id="bg2"><stop offset="0%" style="stop-color:%23FFB6C1;stop-opacity:0.3" /><stop offset="100%" style="stop-color:transparent;stop-opacity:0" /></radialGradient></defs><rect fill="url(%23bg1)" width="1920" height="1080"/><circle cx="300" cy="200" r="200" fill="url(%23bg2)"/><circle cx="1600" cy="800" r="250" fill="url(%23bg2)"/><circle cx="900" cy="500" r="180" fill="url(%23bg2)"/><path d="M0,900 Q480,850 960,900 T1920,900 L1920,1080 L0,1080 Z" fill="%23FFFFFF" opacity="0.4"/></svg>') fixed center/cover;
            min-height: 100vh;
            color: var(--text-dark);
        }

        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 1.5rem 0;
            box-shadow: 0 4px 20px rgba(255, 107, 157, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--pink-accent);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo::before {
            content: '🧁';
            font-size: 2rem;
        }

        .nav-right {
            display: flex;
            gap: 1rem;
        }

        .nav-btn {
            padding: 0.7rem 1.8rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-home {
            background: white;
            color: var(--pink-accent);
            border: 2px solid var(--pink-accent);
        }

        .btn-home:hover {
            background: var(--pink-accent);
            color: white;
            transform: translateY(-2px);
        }

        /* Admin Container */
        .admin-container {
            max-width: 1600px;
            margin: 2rem auto;
            padding: 0 2rem 4rem;
        }

        .admin-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 30px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(255, 107, 157, 0.15);
            border: 3px solid rgba(255, 182, 193, 0.3);
        }

        .admin-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--pink-accent);
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1.1rem;
            background: var(--pink-light);
            color: var(--text-dark);
            transition: all 0.3s ease;
            font-family: 'Quicksand', sans-serif;
            letter-spacing: 0.5px;
        }

        .tab-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, var(--pink-accent), var(--pink-dark));
            color: white;
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.4);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form Card */
        .form-card {
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600"><defs><linearGradient id="formBg" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:%23FFFFFF;stop-opacity:1" /><stop offset="100%" style="stop-color:%23FFF0F5;stop-opacity:1" /></linearGradient></defs><rect fill="url(%23formBg)" width="800" height="600"/><circle cx="100" cy="100" r="80" fill="%23FFE5E5" opacity="0.5"/><circle cx="700" cy="500" r="100" fill="%23FFE5E5" opacity="0.5"/></svg>') center/cover,
                        white;
            padding: 2.5rem;
            border-radius: 30px;
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(255, 107, 157, 0.15);
            border: 3px solid rgba(255, 182, 193, 0.3);
        }

        .form-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--pink-accent);
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1.05rem;
        }

        .form-group input,
        .form-group textarea {
            padding: 1rem;
            border: 2px solid var(--pink-light);
            border-radius: 15px;
            font-size: 1rem;
            font-family: 'Quicksand', sans-serif;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--pink-accent);
            box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            grid-column: 1 / -1;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        /* Image Preview */
        .image-preview {
            width: 180px;
            height: 180px;
            border: 3px dashed var(--pink-medium);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: 0.5rem;
            background: var(--pink-light);
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-preview span {
            color: var(--text-light);
            font-style: italic;
        }

        /* Buttons */
        .btn {
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Quicksand', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--pink-accent), var(--pink-dark));
            color: white;
            box-shadow: 0 5px 20px rgba(255, 107, 157, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(255, 107, 157, 0.4);
        }

        .btn-secondary {
            background: var(--text-light);
            color: white;
            margin-left: 1rem;
        }

        .btn-secondary:hover {
            background: var(--text-dark);
            transform: translateY(-3px);
        }

        .btn-edit {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-delete {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.4);
        }

        .btn-restore {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
        }

        .btn-restore:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 185, 129, 0.4);
        }

        /* Table Card */
        .table-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(255, 107, 157, 0.15);
            border: 3px solid rgba(255, 182, 193, 0.3);
            overflow-x: auto;
        }

        .table-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--pink-accent);
            margin-bottom: 2rem;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(135deg, var(--pink-medium), var(--pink-dark));
            color: white;
        }

        th {
            padding: 1.2rem;
            text-align: left;
            font-weight: 700;
            font-size: 1.05rem;
        }

        td {
            padding: 1.2rem;
            border-bottom: 1px solid var(--pink-light);
        }

        tbody tr {
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background: var(--pink-light);
            transform: scale(1.01);
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .empty-row {
            text-align: center;
            padding: 3rem !important;
            color: var(--text-light);
            font-style: italic;
        }

        /* Success Message */
        .success-message {
            position: fixed;
            top: 100px;
            right: 20px;
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            box-shadow: 0 5px 20px rgba(16, 185, 129, 0.4);
            display: none;
            z-index: 2000;
            animation: slideIn 0.5s ease;
        }

        .success-message.show {
            display: block;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .tabs {
                flex-direction: column;
            }

            .admin-header h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Success Message -->
    <div id="successMessage" class="success-message"></div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">JCBelle Admin</a>
            <div class="nav-right">
                <a href="client-dashboard.php" class="nav-btn" style="background: linear-gradient(135deg, #10B981, #059669); color: white;">👥 Client Dashboard</a>
                <a href="landing.php" class="nav-btn btn-home">🏠 Home</a>
            </div>
        </div>
    </nav>

    <!-- Admin Container -->
    <div class="admin-container">
        <div class="admin-header">
            <h2>Product Management Dashboard</h2>
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('create')">✨ CREATE</button>
                <button class="tab-btn" onclick="switchTab('read')">📖 READ</button>
                <button class="tab-btn" onclick="switchTab('update')">✏️ UPDATE</button>
                <button class="tab-btn" onclick="switchTab('delete')">🗑️ DELETE</button>
            </div>
        </div>

        <!-- CREATE Tab -->
        <div id="createTab" class="tab-content active">
            <div class="form-card">
                <h3>✨ Create New Product</h3>
                <form id="createForm" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="createName">Product Name *</label>
                            <input type="text" id="createName" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="createPrice">Price (₱) *</label>
                            <input type="number" id="createPrice" name="price" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="createQuantity">Quantity *</label>
                            <input type="number" id="createQuantity" name="quantity" required>
                        </div>
                        <div class="form-group">
                            <label for="createPicture">Product Image *</label>
                            <input type="file" id="createPicture" name="picture" accept="image/*" required>
                            <div class="image-preview" id="createImagePreview">
                                <span>No image</span>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="createDescription">Description *</label>
                            <textarea id="createDescription" name="description" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">🎉 Create Product</button>
                </form>
            </div>
        </div>

        <!-- READ Tab -->
        <div id="readTab" class="tab-content">
            <div class="table-card">
                <h3>📖 All Active Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody id="readTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- UPDATE Tab -->
        <div id="updateTab" class="tab-content">
            <div class="table-card">
                <h3>✏️ Update Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="updateTableBody"></tbody>
                </table>
            </div>

            <!-- Update Form (hidden by default) -->
            <div class="form-card" id="updateFormCard" style="display: none; margin-top: 2rem;">
                <h3>✏️ Edit Product</h3>
                <form id="updateForm" enctype="multipart/form-data">
                    <input type="hidden" id="updateId" name="id">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="updateName">Product Name *</label>
                            <input type="text" id="updateName" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="updatePrice">Price (₱) *</label>
                            <input type="number" id="updatePrice" name="price" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="updateQuantity">Quantity *</label>
                            <input type="number" id="updateQuantity" name="quantity" required>
                        </div>
                        <div class="form-group">
                            <label for="updatePicture">Product Image (optional - leave empty to keep current)</label>
                            <input type="file" id="updatePicture" name="picture" accept="image/*">
                            <div class="image-preview" id="updateImagePreview">
                                <span>No image</span>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label for="updateDescription">Description *</label>
                            <textarea id="updateDescription" name="description" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">💾 Update Product</button>
                    <button type="button" class="btn btn-secondary" onclick="cancelUpdate()">Cancel</button>
                </form>
            </div>
        </div>

        <!-- DELETE Tab -->
        <div id="deleteTab" class="tab-content">
            <div class="table-card">
                <h3>🗑️ Active Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="deleteTableBody"></tbody>
                </table>
            </div>

            <div class="table-card" style="margin-top: 2rem;">
                <h3>📦 Archived Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="archiveTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Tab Switching
        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            const tabs = ['create', 'read', 'update', 'delete'];
            const index = tabs.indexOf(tab);
            
            document.querySelectorAll('.tab-btn')[index].classList.add('active');
            document.getElementById(tab + 'Tab').classList.add('active');
            
            if (tab === 'read') loadProducts('read');
            if (tab === 'update') loadProducts('update');
            if (tab === 'delete') {
                loadProducts('delete');
                loadArchivedProducts();
            }
        }

        // Show Success Message
        function showSuccess(message) {
            const msgEl = document.getElementById('successMessage');
            msgEl.textContent = message;
            msgEl.classList.add('show');
            setTimeout(() => msgEl.classList.remove('show'), 3000);
        }

        // Image Preview for file uploads
        document.getElementById('createPicture').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('createImagePreview').innerHTML = 
                        `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('updatePicture').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('updateImagePreview').innerHTML = 
                        `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // CREATE Product
        document.getElementById('createForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'create');
            
            const response = await fetch('api-upload.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showSuccess(result.message);
                this.reset();
                document.getElementById('createImagePreview').innerHTML = '<span>No image</span>';
            } else {
                alert('Error: ' + (result.error || 'Unknown error'));
            }
        });

        // READ Products
        async function loadProducts(tab) {
            const response = await fetch('api-upload.php?action=read');
            const result = await response.json();
            
            const tbody = document.getElementById(tab + 'TableBody');
            
            if (!result.products || result.products.length === 0) {
                const colspan = tab === 'update' || tab === 'delete' ? 7 : 6;
                tbody.innerHTML = `<tr><td colspan="${colspan}" class="empty-row">No products available</td></tr>`;
                return;
            }
            
            if (tab === 'read') {
                tbody.innerHTML = result.products.map(p => `
                    <tr>
                        <td>#${p.id}</td>
                        <td><img src="${p.picture}" class="product-img" alt="${p.name}"></td>
                        <td>${p.name}</td>
                        <td>₱${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.quantity}</td>
                        <td>${p.description}</td>
                    </tr>
                `).join('');
            } else if (tab === 'update') {
                tbody.innerHTML = result.products.map(p => `
                    <tr>
                        <td>#${p.id}</td>
                        <td><img src="${p.picture}" class="product-img" alt="${p.name}"></td>
                        <td>${p.name}</td>
                        <td>₱${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.quantity}</td>
                        <td>${p.description.substring(0, 50)}...</td>
                        <td>
                            <button class="btn btn-edit" onclick='editProduct(${JSON.stringify(p)})'>Edit</button>
                        </td>
                    </tr>
                `).join('');
            } else if (tab === 'delete') {
                tbody.innerHTML = result.products.map(p => `
                    <tr>
                        <td>#${p.id}</td>
                        <td><img src="${p.picture}" class="product-img" alt="${p.name}"></td>
                        <td>${p.name}</td>
                        <td>₱${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.quantity}</td>
                        <td>${p.description.substring(0, 50)}...</td>
                        <td>
                            <button class="btn btn-delete" onclick="deleteProduct(${p.id})">Delete</button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        // UPDATE Product
        function editProduct(product) {
            document.getElementById('updateId').value = product.id;
            document.getElementById('updateName').value = product.name;
            document.getElementById('updatePrice').value = product.price;
            document.getElementById('updateQuantity').value = product.quantity;
            document.getElementById('updateDescription').value = product.description;
            
            // Show current image
            const preview = document.getElementById('updateImagePreview');
            preview.innerHTML = `<img src="${product.picture}" alt="Current Image">`;
            
            document.getElementById('updateFormCard').style.display = 'block';
            document.getElementById('updateFormCard').scrollIntoView({ behavior: 'smooth' });
        }

        document.getElementById('updateForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('action', 'update');
            
            const response = await fetch('api-upload.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showSuccess(result.message);
                cancelUpdate();
                loadProducts('update');
            } else {
                alert('Error: ' + (result.error || 'Unknown error'));
            }
        });

        function cancelUpdate() {
            document.getElementById('updateForm').reset();
            document.getElementById('updateImagePreview').innerHTML = '<span>No image</span>';
            document.getElementById('updateFormCard').style.display = 'none';
        }

        // DELETE Product
        async function deleteProduct(id) {
            if (!confirm('Are you sure you want to archive this product?')) return;
            
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            
            const response = await fetch('api-upload.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showSuccess(result.message);
                loadProducts('delete');
                loadArchivedProducts();
            } else {
                alert('Error: ' + (result.error || 'Unknown error'));
            }
        }

        // Load Archived Products
        async function loadArchivedProducts() {
            const response = await fetch('api-upload.php?action=get_archived');
            const result = await response.json();
            
            const tbody = document.getElementById('archiveTableBody');
            
            if (!result.products || result.products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="empty-row">No archived products</td></tr>';
                return;
            }
            
            tbody.innerHTML = result.products.map(p => `
                <tr>
                    <td>#${p.id}</td>
                    <td><img src="${p.picture}" class="product-img" alt="${p.name}"></td>
                    <td>${p.name}</td>
                    <td>₱${parseFloat(p.price).toFixed(2)}</td>
                    <td>${p.quantity}</td>
                    <td>${p.description.substring(0, 50)}...</td>
                    <td>
                        <button class="btn btn-restore" onclick="restoreProduct(${p.id})">Restore</button>
                    </td>
                </tr>
            `).join('');
        }

        // Restore Product
        async function restoreProduct(id) {
            if (!confirm('Are you sure you want to restore this product?')) return;
            
            const formData = new FormData();
            formData.append('action', 'restore');
            formData.append('id', id);
            
            const response = await fetch('api-upload.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                showSuccess(result.message);
                loadProducts('delete');
                loadArchivedProducts();
            } else {
                alert('Error: ' + (result.error || 'Unknown error'));
            }
        }

        // Initialize
        loadProducts('read');
    </script>
</body>
</html>
