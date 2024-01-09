jQuery(document).ready(function($) {

    // // Function to create SVG content (replace this with your SVG markup)
    // function createSVG() {
    //     return '<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">\n' +
    //         '<g clip-path="url(#clip0_205_1592)">\n' +
    //         '<path d="M15 0C6.72875 0 0 6.72875 0 15C0 23.2712 6.72875 30 15 30C23.2712 30 30 23.2712 30 15C30 6.72875 23.2712 0 15 0ZM14.8863 19.2738C14.4025 19.7575 13.7663 19.9988 13.1275 19.9988C12.4888 19.9988 11.8463 19.755 11.3575 19.2675L7.88 15.8975L9.62125 14.1013L13.1125 17.485L20.3738 10.3587L22.1287 12.14L14.8863 19.2738Z" fill="white"/>\n' +
    //         '</g>\n' +
    //         '<defs>\n' +
    //         '<clipPath id="clip0_205_1592">\n' +
    //         '<rect width="30" height="30" fill="white"/>\n' +
    //         '</clipPath>\n' +
    //         '</defs>\n' +
    //         '</svg>\n'; // Replace '...' with your SVG markup
    // }

    // Event handler for adding products to the cart
    $('.add-to-cart-btn').on('click', function(e) {
        e.preventDefault();
        if ($(this).hasClass('out_of_stock')) {
            return;
        }
        var productId = $(this).data('product-id');
        var $button = $(this);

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
                    $(this).html('Добавлен в корзину ✓');

                } else if (response.success) {
                    // Product successfully added to cart

                    // Update the cart count after successful addition
                    $('.shopping-cart').attr('data-count', response.data.cart_count);
                    $(this).html('Добавлен в корзину ✓');
                    // $button.addClass('in-cart').html(createSVG());
                } else {
                    // Failed to add product to cart
                    $(this).html('Добавить в корзину');
                }
            },
        });
    });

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
