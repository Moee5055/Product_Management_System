    <main class="main-content">
        <div class="product-list-container">
            <div class="section-header">
                <div class="section-icon">👁️</div>
                <h2 class="section-title">Product List</h2>
            </div>
            <p class="section-description">View, edit, and delete products in your catalog.</p>

            <div class="controls">
                <div class="search-container">
                    <span class="search-icon">🔍</span>
                    <input type="text" class="search-input" placeholder="Search products...">
                </div>
                <div class="filter-dropdown">
                    <button class="filter-btn" popovertarget="category-filter" aria-expanded="false">
                        <span class="filter-icon">⚡</span>
                        Filter by Category
                        <span class="dropdown-arrow">▼</span>
                    </button>
                </div>
            </div>

            <table class="product-table">
                <thead class="table-header">
                    <tr class="table-row">
                        <th>Product</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-row product-row">
                        <td class="product-cell">
                            <div class="product-image"></div>
                            <div class="product-info">
                                <h3>Wireless Bluetooth Headphones</h3>
                                <p>prod001</p>
                            </div>
                        </td>
                        <td class="category-cell">Electronics</td>
                        <td class="stock-cell">150</td>
                        <td class="price-cell">$79.99</td>
                        <td class="status-cell">
                            <span class="status-badge status-in-stock">In Stock</span>
                        </td>
                        <td class="actions-cell">
                            <button class="action-btn edit">📝</button>
                            <button class="action-btn delete">🗑️</button>
                        </td>
                    </tr>
                    <tr class="table-row product-row">
                        <td class="product-cell">
                            <div class="product-image"></div>
                            <div class="product-info">
                                <h3>Smartwatch with Heart Rate Monitor</h3>
                                <p>prod002</p>
                            </div>
                        </td>
                        <td class="category-cell">Wearables</td>
                        <td class="stock-cell">50</td>
                        <td class="price-cell">$199.99</td>
                        <td class="status-cell">
                            <span class="status-badge status-low-stock">Low Stock</span>
                        </td>
                        <td class="actions-cell">
                            <button class="action-btn edit">📝</button>
                            <button class="action-btn delete">🗑️</button>
                        </td>
                    </tr>
                    <tr class="table-row product-row">
                        <td class="product-cell">
                            <div class="product-image"></div>
                            <div class="product-info">
                                <h3>Ergonomic Office Chair</h3>
                                <p>prod003</p>
                            </div>
                        </td>
                        <td class="category-cell">Home & Office</td>
                        <td class="stock-cell">0</td>
                        <td class="price-cell">$249.00</td>
                        <td class="status-cell">
                            <span class="status-badge status-out-of-stock">Out of Stock</span>
                        </td>
                        <td class="actions-cell">
                            <button class="action-btn edit">📝</button>
                            <button class="action-btn delete">🗑️</button>
                        </td>
                    </tr>
                    <tr class="table-row product-row">
                        <td class="product-cell">
                            <div class="product-image"></div>
                            <div class="product-info">
                                <h3>4K Ultra HD Smart TV</h3>
                                <p>prod004</p>
                            </div>
                        </td>
                        <td class="category-cell">Electronics</td>
                        <td class="stock-cell">20</td>
                        <td class="price-cell">$899.00</td>
                        <td class="status-cell">
                            <span class="status-badge status-in-stock">In Stock</span>
                        </td>
                        <td class="actions-cell">
                            <button class="action-btn edit">📝</button>
                            <button class="action-btn delete">🗑️</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Category Filter Popover -->
    <div id="category-filter" popover class="filter-popover">
        <button class="popover-item">All Categories</button>
        <button class="popover-item">Electronics</button>
        <button class="popover-item">Wearables</button>
        <button class="popover-item">Home & Office</button>
    </div>