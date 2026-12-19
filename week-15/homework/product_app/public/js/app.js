/*
 * Student Name: Giang Anh Tu
 * Student ID:   24070407
 * Course:       INS3064 — Multimedia Design and Web Development
 * Assignment:   Week 15 — Homework 15: jQuery & AJAX Enhancements for Product App
 * Date:         2026-12-19
 */

$(function () {
    'use strict';

    // Only activate catalog AJAX handlers on the product catalog page
    if ($('#product-catalog-app').length === 0) {
        return;
    }

    var csrfToken = $('meta[name="csrf-token"]').attr('content') || '';
    var searchTimer = null;
    var activeRequest = null;

    // Attach CSRF & X-Requested-With headers automatically on every jQuery AJAX request
    $.ajaxSetup({
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': csrfToken
        }
    });

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showLoading() {
        $('#ajax-loading-overlay').stop(true, true).fadeIn(100);
    }

    function hideLoading() {
        $('#ajax-loading-overlay').stop(true, true).fadeOut(140);
    }

    function showToast(type, message) {
        var cssClass = type === 'success' ? 'flash-success' : 'flash-error';
        var $toast = $('<div class="flash ajax-toast ' + cssClass + '" role="status"></div>').text(message);
        $('#ajax-toast-container').append($toast);
        setTimeout(function () {
            $toast.fadeOut(280, function () {
                $(this).remove();
            });
        }, 3800);
    }

    function showErrorBanner(message) {
        $('#ajax-error-banner-text').text(message || 'Something went wrong. Please try again.');
        $('#ajax-error-banner').stop(true, true).fadeIn(150);
    }

    function hideErrorBanner() {
        $('#ajax-error-banner').hide();
    }

    function buildProductRowHtml(product) {
        var id = Number(product.id);
        var safeName = escapeHtml(product.name);
        var safePrice = escapeHtml(Number(product.price).toFixed(2));

        var imgCell = product.image_url
            ? '<img src="' + escapeHtml(product.image_url) + '" alt="' + safeName + '" class="thumb">'
            : '<span class="thumb-placeholder">No Img</span>';

        var catCell = product.category_id && product.category_name
            ? '<span class="cat-pill">' + escapeHtml(product.category_name) + '</span>'
            : '<span class="cat-pill cat-none">Uncategorized</span>';

        return '<tr data-product-id="' + id + '">' +
            '<td>' + id + '</td>' +
            '<td>' + imgCell + '</td>' +
            '<td><a href="index.php?route=/products/show&amp;id=' + id + '" class="product-title-link">' + safeName + '</a></td>' +
            '<td>' + catCell + '</td>' +
            '<td>$' + safePrice + '</td>' +
            '<td>' +
                '<div class="actions-group">' +
                    '<a href="index.php?route=/products/show&amp;id=' + id + '" class="btn btn-secondary btn-sm">View</a>' +
                    '<a href="index.php?route=/products/edit&amp;id=' + id + '" class="btn btn-accent btn-sm">Edit</a>' +
                    '<a href="index.php?route=/products/delete&amp;id=' + id + '" ' +
                       'class="btn btn-danger btn-sm js-ajax-delete" ' +
                       'data-id="' + id + '" data-name="' + safeName + '">Delete</a>' +
                '</div>' +
            '</td>' +
        '</tr>';
    }

    function renderProductTable(products, meta) {
        var $tbody = $('#product-table-body');
        $tbody.empty();

        var count = products.length;
        var total = meta && typeof meta.total === 'number' ? meta.total : count;
        $('#product-count-badge').text('Showing ' + count + ' of ' + total + ' products');

        if (count === 0) {
            $tbody.append(
                '<tr><td colspan="6" style="text-align:center; color:#64748b; padding:18px;">' +
                'No products matched your current search or category filter.' +
                '</td></tr>'
            );
            return;
        }

        $.each(products, function (_, product) {
            $tbody.append(buildProductRowHtml(product));
        });
    }

    function loadProducts() {
        hideErrorBanner();

        if (activeRequest && activeRequest.readyState !== 4) {
            activeRequest.abort();
        }

        var search = $.trim($('#search-input').val());
        var categoryId = $('#category-filter').val() || '';

        showLoading();

        activeRequest = $.ajax({
            url: 'index.php?route=/api/products',
            method: 'GET',
            data: {
                search: search,
                category_id: categoryId
            },
            dataType: 'json',
            success: function (res) {
                if (res && res.success) {
                    $('#server-pagination').hide();
                    renderProductTable(res.data || [], res.meta || null);
                } else {
                    showErrorBanner((res && res.message) || 'Failed to load products.');
                }
            },
            error: function (xhr, status) {
                if (status === 'abort') {
                    return;
                }
                if (xhr.status === 401) {
                    window.location.href = 'index.php?route=/login';
                    return;
                }
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong while loading products. Please try again.';
                showErrorBanner(msg);
            },
            complete: function () {
                hideLoading();
            }
        });
    }

    // Clear modal errors
    function clearModalErrors() {
        $('#modal-form-alert').hide().text('');
        $('#ajax-add-product-form .field-error').text('');
        $('#ajax-add-product-form .is-invalid').removeClass('is-invalid');
    }

    function openAddModal() {
        clearModalErrors();
        $('#ajax-add-product-form')[0].reset();
        $('#add-product-modal').stop(true, true).fadeIn(180);
        $('#modal-name').trigger('focus');
    }

    function closeAddModal() {
        $('#add-product-modal').stop(true, true).fadeOut(150);
    }

    // Live search with 300ms debounce
    $('#search-input').on('keyup', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadProducts();
        }, 300);
    });

    // Category filter without reload
    $('#category-filter').on('change', function () {
        loadProducts();
    });

    // Prevent full page reload when pressing Enter or clicking Filter
    $('#product-filter-form').on('submit', function (e) {
        e.preventDefault();
        loadProducts();
    });

    // Clear filters via AJAX
    $('#clear-filters-btn').on('click', function (e) {
        e.preventDefault();
        $('#search-input').val('');
        $('#category-filter').val('');
        loadProducts();
    });

    // Retry button on transient AJAX errors
    $('#ajax-retry-btn').on('click', function () {
        loadProducts();
    });

    // Modal handlers
    $('#open-add-product-modal').on('click', openAddModal);
    $('.js-close-modal').on('click', closeAddModal);
    $('#add-product-modal').on('click', function (e) {
        if ($(e.target).is('#add-product-modal')) {
            closeAddModal();
        }
    });
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $('#add-product-modal').is(':visible')) {
            closeAddModal();
        }
    });

    // Add Product via AJAX FormData (supports image upload)
    $('#ajax-add-product-form').on('submit', function (e) {
        e.preventDefault();
        clearModalErrors();

        var formData = new FormData(this);
        if (!formData.has('csrf_token')) {
            formData.append('csrf_token', csrfToken);
        }

        $('#modal-submit-btn').prop('disabled', true);
        showLoading();

        $.ajax({
            url: 'index.php?route=/api/products',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res && res.success) {
                    closeAddModal();
                    showToast('success', res.message || 'Product created successfully.');
                    loadProducts();
                } else {
                    $('#modal-form-alert').text((res && res.message) || 'Could not save product.').show();
                }
            },
            error: function (xhr) {
                var json = xhr.responseJSON;
                if (xhr.status === 400 && json && json.errors) {
                    $('#modal-form-alert').text(json.message || 'Please fix the validation errors below.').show();
                    $.each(json.errors, function (field, msg) {
                        var $fieldInput = $('#ajax-add-product-form [name="' + field + '"]');
                        $fieldInput.addClass('is-invalid');
                        $('#ajax-add-product-form .field-error[data-error-for="' + field + '"]').text(msg);
                    });
                } else if (xhr.status === 401) {
                    window.location.href = 'index.php?route=/login';
                } else {
                    var message = (json && json.message) || 'Something went wrong while creating the product.';
                    $('#modal-form-alert').text(message).show();
                }
            },
            complete: function () {
                $('#modal-submit-btn').prop('disabled', false);
                hideLoading();
            }
        });
    });

    // Delete Product via AJAX DELETE using event delegation
    $(document).on('click', '.js-ajax-delete', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var id = $btn.data('id');
        var name = $btn.data('name');

        if (!window.confirm('Are you sure you want to delete "' + name + '"?')) {
            return;
        }

        showLoading();

        $.ajax({
            url: 'index.php?route=/api/products/' + encodeURIComponent(id),
            method: 'DELETE',
            dataType: 'json',
            success: function (res) {
                if (res && res.success) {
                    var $row = $('tr[data-product-id="' + id + '"]');
                    $row.fadeOut(250, function () {
                        $(this).remove();
                        loadProducts();
                    });
                    showToast('success', res.message || 'Product deleted successfully.');
                } else {
                    showToast('error', (res && res.message) || 'Failed to delete product.');
                }
            },
            error: function (xhr) {
                var message = (xhr.responseJSON && xhr.responseJSON.message) || 'Unable to delete product. Please try again.';
                showToast('error', message);
            },
            complete: function () {
                hideLoading();
            }
        });
    });

    // Load dynamic product list on initial visit
    loadProducts();
});
