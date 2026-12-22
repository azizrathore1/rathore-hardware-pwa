/* ==========================================================================
   Rathore Hardware & Sanitary Store - Storefront Interactions
   ========================================================================== */

(function () {
    // Shared state inside scope
    window.currentCategoryFilter = 'all';

    document.addEventListener('DOMContentLoaded', () => {
       const productGrid = document.getElementById('product-grid');
        if (productGrid) {
            window.homepageInitialProducts = productGrid.innerHTML;

            window.homepageWaterHeaterShowcases = Array.from(
                productGrid.querySelectorAll(
                    '.product-card[data-category="water-heaters-geysers"]'
                )
            )
            .filter(card => card.querySelector('h3'))
            .slice(0, 4)
            .map(card => card.outerHTML)
            .join('');
        }
        const searchInput = document.getElementById('storefront-search');
        if (searchInput) {
            let searchScrollTimer;


            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase().trim();

                // Cancel the previous scheduled scroll.
                clearTimeout(searchScrollTimer);

                if (window.currentCategoryFilter === 'all') {
                    // Keep existing local search for All Supplies.
                    applyFilters(query);
                } else {
                    // Search the complete selected category on the server.
                    clearTimeout(window.categorySearchTimer);

                    window.categorySearchTimer = setTimeout(() => {
                        window.loadCategoryPage(
                            window.currentCategoryFilter,
                            1,
                            query
                        );
                    }, 350);
                }

                if (query.length > 0) {
                    searchScrollTimer = setTimeout(() => {
                        const visibleProducts = Array.from(
                            document.querySelectorAll('.product-card')
                        ).filter(card => getComputedStyle(card).display !== 'none');

                        if (visibleProducts.length > 0) {
                            visibleProducts[0].scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }
                    }, 700);
                }
            });

        }
    });

    /**
     * Send Custom Quotation Request via WhatsApp
     */
    window.sendCustomQuotation = function (e) {
        e.preventDefault();
        const name = document.getElementById('customerName').value;
        const phone = document.getElementById('customerPhone').value;
        const requirements = document.getElementById('customerRequirements').value;

        const whatsappNumber = "923338401850"; // Rathore Hardware WhatsApp Line
        const message = `*New Quotation Request - Rathore Hardware*\n\n*Name:* ${name}\n*Contact:* ${phone}\n*Requirements / Materials:* \n${requirements}`;

        const encodedMessage = encodeURIComponent(message);
        window.open(`https://wa.me/${whatsappNumber}?text=${encodedMessage}`, '_blank');
    };

    /**
     * Main Parent Category Selection Handler
     */
    window.selectMainCategory = function (catSlug) {
        // 1. Update pill button active states
        document.querySelectorAll('.cat-pill').forEach(btn => btn.classList.remove('active'));
        const activePill = document.getElementById('pill-' + catSlug);
        if (activePill) activePill.classList.add('active');

        // 2. Reset subcategory card selection highlights
        document.querySelectorAll('.subcat-card').forEach(card => card.classList.remove('active'));

        // 3. Toggle subcategory image bars visibility
        const sanitaryBar   = document.getElementById('sanitary-subcategories-bar');
        const pvcBar        = document.getElementById('pvc-subcategories-bar');
        const pvcFittingsBar = document.getElementById('pvc-fittings-subcategories-bar');
        const pprcBar       = document.getElementById('pprc-subcategories-bar');
        const pprcFittingsBar = document.getElementById('pprc-fittings-subcategories-bar');
        const plumbingBar   = document.getElementById('plumbing-subcategories-bar');
        const waterTanksBar = document.getElementById('watertanks-subcategories-bar');
        const waterHeatersBar = document.getElementById('waterheaters-subcategories-bar');
        const hardwareBar = document.getElementById('hardware-subcategories-bar');
        const toolsBar = document.getElementById('tools-subcategories-bar');
        const electricalBar = document.getElementById('electrical-subcategories-bar');
        if (sanitaryBar)   sanitaryBar.style.display   = (catSlug === 'sanitary')          ? 'block' : 'none';
        if (pvcBar)        pvcBar.style.display        = (catSlug === 'pvc-pipes')          ? 'block' : 'none';
        if (pvcFittingsBar) pvcFittingsBar.style.display = (catSlug === 'pvc-fittings') ? 'block' : 'none';
        if (pprcBar)       pprcBar.style.display       = (catSlug === 'pprc-pipes')         ? 'block' : 'none';
        if (pprcFittingsBar) pprcFittingsBar.style.display = (catSlug === 'pprc-fittings') ? 'block' : 'none';
        if (plumbingBar)   plumbingBar.style.display   = (catSlug === 'plumbing-fittings')  ? 'block' : 'none';
        if (waterTanksBar) waterTanksBar.style.display = (catSlug === 'water-tanks')        ? 'block' : 'none';
        if (waterHeatersBar) waterHeatersBar.style.display = (catSlug === 'water-heaters-geysers') ? 'block' : 'none';
        if (hardwareBar) hardwareBar.style.display = (catSlug === 'hardware') ? 'block' : 'none';
        if (toolsBar) toolsBar.style.display = (catSlug === 'tools') ? 'block' : 'none';
        if (electricalBar) electricalBar.style.display = (catSlug === 'electrical') ? 'block' : 'none';
        // 4. Trigger category filter on product grid
        window.filterByCategory(catSlug);

    };

    /**
     * Subcategory Card Click Handler
     */
    window.filterSubcategory = function (subSlug) {
        // Highlight active subcategory card
        document.querySelectorAll('.subcat-card').forEach(card => card.classList.remove('active'));
        if (window.event && window.event.currentTarget) {
            window.event.currentTarget.classList.add('active');
        }

        // Filter product grid by exact subcategory slug
        window.filterByCategory(subSlug);
    };


    /**
     * Safely escape product data before displaying it
     */
    function escapeProductText(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    /**
     * Build homepage product cards from database results
     */
    function renderHomepageProducts(products, slug) {
        const productGrid = document.getElementById('product-grid');

        if (!productGrid) return;

        const categoryBase = productGrid.dataset.categoryUrl;
        const productBase = productGrid.dataset.productUrl;

        const cards = products.map(product => {
            const name = escapeProductText(product.name);
            const brand = escapeProductText(product.brand || '');
            const category = escapeProductText(product.category_name || 'General');
            const description = escapeProductText(product.description || '');
            const image = product.image_url
                ? `<img src="${escapeProductText(product.image_url)}" alt="${name}" style="width:100%;height:100%;object-fit:contain;padding:8px;box-sizing:border-box;" loading="lazy">`
                : `<div class="product-image-placeholder" style="height:100%;display:flex;align-items:center;justify-content:center;color:#174c38;">🛠️</div>`;

            const searchText = escapeProductText(
                [product.name, product.brand, product.category_name, product.description]
                    .filter(Boolean).join(' ').toLowerCase()
            );

            const whatsappMessage = encodeURIComponent(
                'Salam! I want to inquire about availability and price for: ' +
                product.name + (product.brand ? ' (' + product.brand + ')' : '')
            );

            const price = product.price
                ? `<span style="font-size:14px;font-weight:800;color:#174c38;">PKR ${Number(product.price).toLocaleString('en-PK', {minimumFractionDigits:2})}</span>`
                : `<span style="font-size:12px;font-weight:700;color:#92400e;background:#fef3c7;padding:5px 8px;border-radius:6px;">Price on request</span>`;

            return `
                <div class="category-card product-card"
                     style="flex-direction:column;align-items:flex-start;"
                     data-search="${searchText}"
                     data-category="${escapeProductText(product.category_slug || '')}"
                     data-parent-category="${escapeProductText(product.parent_slug || '')}"
                     data-grandparent-category="${escapeProductText(product.grandparent_slug || '')}">

                    <a href="${productBase}/${encodeURIComponent(product.slug)}"
                       style="display:block;width:100%;text-decoration:none;color:inherit;">
                        <div style="width:100%;height:180px;overflow:hidden;border-radius:10px;margin-bottom:14px;background:#ffffff;">
                            ${image}
                        </div>
                    </a>

                    <div style="display:flex;width:100%;justify-content:space-between;align-items:flex-start;gap:8px;margin-top:4px;">
                        <h3 style="margin:0;font-size:16px;font-weight:700;line-height:1.4;overflow-wrap:anywhere;">
                            ${name}
                        </h3>
                        ${brand ? `<span style="font-size:11px;font-weight:700;background:#edf4ed;color:var(--primary);padding:3px 8px;border-radius:6px;flex-shrink:0;">${brand}</span>` : ''}
                    </div>

                    <p style="font-size:12px;color:var(--muted);margin:4px 0 8px;">
                        Category: ${category}${product.unit ? ' • Unit: ' + escapeProductText(product.unit) : ''}
                    </p>

                    ${description ? `<p style="font-size:13px;color:var(--text);margin:6px 0 12px;line-height:1.5;">${description.slice(0, 80)}${description.length > 80 ? '...' : ''}</p>` : ''}

                    <div style="margin-top:auto;padding-top:12px;width:100%;display:flex;justify-content:space-between;align-items:center;gap:8px;border-top:1px solid var(--border);">
                        <div>${price}</div>
                        <a href="https://wa.me/923338401850?text=${whatsappMessage}"
                           target="_blank"
                           class="header-link"
                           style="font-size:12px;background:#e8f5e9;color:#065f46;padding:6px 12px;border-radius:6px;font-weight:700;text-decoration:none;">
                            💬 WhatsApp
                        </a>
                    </div>
                </div>
            `;
        }).join('');

        const waterHeaterShowcases = slug === 'water-heaters-geysers'
            ? (window.homepageWaterHeaterShowcases || '')
            : '';

        productGrid.innerHTML = waterHeaterShowcases + cards + `
            <div id="no-search-results"
                 style="display:none;grid-column:1/-1;text-align:center;padding:40px;background:white;border-radius:14px;border:1px solid var(--border);">
                <p style="margin:0;color:var(--muted);font-size:14px;">
                    No matching products found. Please try a different search term or category filter.
                </p>
            </div>
        `;
    }
        /**
     * Load a category page from the server
     */
    window.loadCategoryPage = function (slug, page = 1, search = '') {
        const productGrid = document.getElementById('product-grid');
        const categoryUrl = productGrid?.dataset.categoryUrl;

        if (!categoryUrl) {
            console.error('Category loading URL is missing.');
            return;
        }

        // Prevent older requests from replacing newer results.
        window.categoryLoadRequestId = (window.categoryLoadRequestId || 0) + 1;
        const requestId = window.categoryLoadRequestId;

        const params = new URLSearchParams({
            page: page,
            search: search
        });

        fetch(`${categoryUrl}/${encodeURIComponent(slug)}/products?${params}`, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Category request failed: ${response.status}`);
            }

            return response.json();
        })
        .then(data => {
            if (requestId !== window.categoryLoadRequestId) return;

            renderHomepageProducts(data.products || [], slug);

            // Display the current result range.
            const countLabel = document.getElementById('product-count-label');
            const pagination = data.pagination;

            if (countLabel && pagination) {
                const formattedTitle = slug.replace(/-/g, ' ').toUpperCase();

                countLabel.textContent =
                    `Showing ${pagination.from || 0}–${pagination.to || 0} of ${pagination.total} products in ${formattedTitle}`;
            }

            // Show pagination information.
            const paginationContainer = document.getElementById('product-pagination');

            if (paginationContainer && pagination) {
                paginationContainer.style.display =
                    pagination.last_page > 1 ? 'block' : 'none';
            }
            window.renderCategoryPagination(pagination, slug, search);

            // Update the search clear button.
            const clearBtn = document.getElementById('clear-search-btn');

            if (clearBtn) {
                clearBtn.style.display = search.length > 0 ? 'inline-block' : 'none';
            }

            // Display all products returned by the server.
            applyFilters('');
        })
        .catch(error => {
            if (requestId !== window.categoryLoadRequestId) return;

            console.error('Unable to load category products:', error);

            if (productGrid) {
                productGrid.innerHTML = `
                    <div style="grid-column:1/-1;text-align:center;padding:40px;">
                        Unable to load products. Please refresh the page and try again.
                    </div>
                `;
            }
        });
    };

    /**
     * Render category pagination buttons
     */
    window.renderCategoryPagination = function (pagination, slug, search) {
        const container = document.getElementById('product-pagination');

        if (!container || !pagination) return;

        const currentPage = pagination.current_page;
        const lastPage = pagination.last_page;

        if (lastPage <= 1) {
            container.style.display = 'none';
            container.innerHTML = '';
            return;
        }

        container.style.display = 'block';

        let buttons = `
            <button type="button" data-page="${currentPage - 1}"
                ${currentPage === 1 ? 'disabled' : ''}
                style="padding:9px 14px;margin:4px;border:1px solid #d1d5db;border-radius:7px;background:white;cursor:pointer;">
                Previous
            </button>
        `;

        for (let page = 1; page <= lastPage; page++) {
            buttons += `
                <button type="button" data-page="${page}"
                    ${page === currentPage ? 'disabled' : ''}
                    style="padding:9px 13px;margin:4px;border:1px solid ${page === currentPage ? '#174c38' : '#d1d5db'};border-radius:7px;background:${page === currentPage ? '#174c38' : 'white'};color:${page === currentPage ? 'white' : '#174c38'};font-weight:700;cursor:pointer;">
                    ${page}
                </button>
            `;
        }

        buttons += `
            <button type="button" data-page="${currentPage + 1}"
                ${currentPage === lastPage ? 'disabled' : ''}
                style="padding:9px 14px;margin:4px;border:1px solid #d1d5db;border-radius:7px;background:white;cursor:pointer;">
                Next
            </button>
        `;

        container.innerHTML = buttons;

        container.querySelectorAll('button[data-page]').forEach(button => {
            button.addEventListener('click', () => {
                const selectedPage = Number(button.dataset.page);

                if (selectedPage >= 1 && selectedPage <= lastPage) {
                    window.loadCategoryPage(slug, selectedPage, search);
                }
            });
        });
    };

    /**
     * Filter product grid by category slug
     */

    window.filterByCategory = function (slug) {
        window.currentCategoryFilter = slug;

        const productGrid = document.getElementById('product-grid');
        const searchInput = document.getElementById('storefront-search');
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        const resetBtn = document.getElementById('reset-filter-btn');

        if (resetBtn) {
            resetBtn.style.display = slug === 'all' ? 'none' : 'inline-block';
        }

        const paginationContainer = document.getElementById('product-pagination');

        if (slug === 'all') {
            // Invalidate any previous category request.
            window.categoryLoadRequestId = (window.categoryLoadRequestId || 0) + 1;

            // Hide category pagination.
            if (paginationContainer) {
                paginationContainer.style.display = 'none';
                paginationContainer.innerHTML = '';
            }

            // Restore original featured products.
            if (productGrid && window.homepageInitialProducts !== undefined) {
                productGrid.innerHTML = window.homepageInitialProducts;
            }

            const countLabel = document.getElementById('product-count-label');

            if (countLabel) {
                countLabel.textContent =
                    'Explore products available from our store. Contact us for current prices and availability.';
            }

            applyFilters(query);
        } else {
            window.loadCategoryPage(slug, 1, query);
        }

        // Smooth scroll to the product grid.
        const productsSection = document.getElementById('products');

        if (productsSection) {
            productsSection.scrollIntoView({ behavior: 'smooth' });
        }
    };

    /**
     * Apply combined search query and category filters
     */
    window.applyFilters = function (query) {
        const cards = document.querySelectorAll('.product-card');
        const clearBtn = document.getElementById('clear-search-btn');
        const noResults = document.getElementById('no-search-results');
        let visibleCount = 0;

        if (clearBtn) {
            clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
        }

        cards.forEach((card) => {
            const searchText = (card.getAttribute('data-search') || '').toLowerCase();
            const cardCategory = card.getAttribute('data-category') || '';

            const searchWords = query.split(/\s+/).filter(Boolean);
            const matchesSearch = searchWords.every(word => searchText.includes(word));
            const parentCategory = card.getAttribute('data-parent-category') || '';
            const grandparentCategory = card.getAttribute('data-grandparent-category') || '';

            const matchesCategory =
                            window.currentCategoryFilter === 'all' ||
            cardCategory === window.currentCategoryFilter ||
            parentCategory === window.currentCategoryFilter ||
            grandparentCategory === window.currentCategoryFilter;

            if (matchesSearch && matchesCategory) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    };

    /**
     * Clear search input and reset filter
     */

        window.clearStorefrontSearch = function () {
            const searchInput = document.getElementById('storefront-search');

            if (searchInput) {
                searchInput.value = '';

                if (window.currentCategoryFilter === 'all') {
                    applyFilters('');
                } else {
                    clearTimeout(window.categorySearchTimer);

                    window.loadCategoryPage(
                        window.currentCategoryFilter,
                        1,
                        ''
                    );
                }
            }
        };

})();
