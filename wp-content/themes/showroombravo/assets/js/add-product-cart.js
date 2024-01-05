jQuery(document).ready(function($) {
    // Event handler for adding products to the cart
    $('.add-to-cart-btn').on('click', function(e) {
        e.preventDefault();
        if ($(this).hasClass('out_of_stock')) {
            return;
        }
        var productId = $(this).data('product-id');

        // AJAX request to add the product to the cart
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: ajax_object.ajax_url,
            data: {
                'action': 'add_to_cart',
                'product_id': productId,
                'security': ajax_object.ajax_nonce_cart // Ensure this matches nonce in PHP function
            },
            success: function(response) {
                if (response.exists) {
                    // Product already exists in the cart
                    alert('Product is already in the cart');
                } else if (response.success) {
                    // Product successfully added to cart
                    alert('Product added to cart');
                    // Update the cart count after successful addition
                    $('.shopping-cart').attr('data-count', response.data.cart_count);
                } else {
                    // Failed to add product to cart
                    alert('Failed to add product to cart');
                }
            },
        });
    });

    // Initially update the cart count on page load
    updateCartCount();
});



jQuery(document).ready(function($) {
    $(document).on('click', '.remove-from-cart', function(e) {
        e.preventDefault();
        var cartItemKey = $(this).closest('.table-body-row').data('cart-item-key');

        // AJAX request to remove the product from the cart
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: ajax_object.ajax_url, // Ensure this URL is correct
            data: {
                'action': 'remove_from_cart',
                'cart_item_key': cartItemKey,
                'security': ajax_object.ajax_nonce_cart_delete // Ensure this matches nonce in PHP function
            },
            success: function(response) {
                if (response.success) {
                    // Product successfully removed from cart
                    location.reload(); // Refresh the page after successful removal
                } else {
                    // Failed to remove product from cart
                    console.log('Failed to remove product from cart');
                }
            },
            error: function(xhr, status, error) {
                console.error(error); // Log any AJAX errors for debugging
            }
        });
    });
});
