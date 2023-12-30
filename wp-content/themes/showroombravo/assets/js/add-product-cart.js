
jQuery(document).ready(function($) {
    $(document).on('click', '.remove-from-cart', function(e) {
        e.preventDefault();
        if($(e.currentTarget).hasClass('out_of_stock')) {
            return;
        }
        var cartItemKey = $(this).closest('.table-body-row').data('cart-item-key');

        // AJAX request to remove the product from the cart
        $.ajax({
            type: 'POST',
            dataType: 'json',
            url: ajax_object.ajax_url,
            data: {
                'action': 'remove_from_cart',
                'cart_item_key': cartItemKey,
                'security': ajax_object.ajax_nonce_cart
            },
            success: function(response) {
                if (response.status === 'success') {
                    // Product successfully removed from cart
                    // Reload the page or update the cart content as needed
                    location.reload(); // For example, reload the page
                } else {
                    // Failed to remove product from cart
                    console.log('Failed to remove product from cart');
                }
            },
        });
    });
});
