{{-- -------------------
     Shared WhatsApp Order Message Builder
     Keeps product, cart and checkout order messages in one consistent format.
------------------- --}}
<script>
    (function () {
        // Format an amount using the currency settings supplied by the current page.
        function formatTrinityWhatsappPrice(amount, currency) {
            if (amount === null || amount === undefined || amount === '' || !Number.isFinite(Number(amount))) {
                return 'To be confirmed';
            }

            const rate = Number(currency?.rate || 1);
            const code = currency?.code || 'KES';
            const symbol = currency?.symbol || code;
            const decimals = code === 'KES' ? 0 : 2;

            return symbol + ' ' + (Number(amount) * rate).toLocaleString('en-KE', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }

        // Build the same line-by-line order summary for all storefront WhatsApp buttons.
        window.buildTrinityWhatsappOrderUrl = function (baseUrl, payload) {
            if (!baseUrl || !payload) return '#';

            const currency = payload.currency || {};
            const lines = [
                'Hello Trinity Mabati, I would like to place an order.',
                '',
                'ORDER ITEMS'
            ];

            (payload.items || []).forEach(function (item, index) {
                lines.push((index + 1) + '. ' + (item.name || 'Product'));
                lines.push('   Quantity: ' + (item.quantity || 1));

                (Array.isArray(item.options) ? item.options : []).forEach(function (option) {
                    if (option && option.value) {
                        lines.push('   ' + (option.label || 'Option') + ': ' + option.value);
                    }
                });

                if ((!item.options || !item.options.length) && item.variant_code) {
                    lines.push('   Variant: ' + item.variant_code);
                }
                if (item.sheet_length_m) {
                    lines.push('   Sheet length: ' + Number(item.sheet_length_m).toFixed(2) + ' m');
                }
                if (item.pricing_tier) {
                    lines.push('   Bulk pricing tier: ' + item.pricing_tier);
                }

                lines.push('   Unit price: ' + formatTrinityWhatsappPrice(item.unit_price, currency));
                lines.push('   Line total: ' + formatTrinityWhatsappPrice(item.line_total, currency));
                lines.push('');
            });

            lines.push('PRICING');
            lines.push('Subtotal: ' + formatTrinityWhatsappPrice(payload.subtotal, currency));
            lines.push('Shipping: ' + (payload.shipping_label || formatTrinityWhatsappPrice(payload.shipping_cost, currency)));
            lines.push('Order total: ' + (payload.total_label || formatTrinityWhatsappPrice(payload.total, currency)));

            const shipping = payload.shipping || {};
            const shippingLines = [];
            if (shipping.county) shippingLines.push('County: ' + shipping.county);
            if (shipping.location) shippingLines.push('Delivery location: ' + shipping.location);
            if (shipping.street_address) shippingLines.push('Street address: ' + shipping.street_address);
            if (shipping.delivery_estimate) shippingLines.push('Estimated delivery: ' + shipping.delivery_estimate);

            if (shippingLines.length) {
                lines.push('', 'SHIPPING DETAILS', ...shippingLines);
            }
            if (payload.notes) lines.push('Order notes: ' + payload.notes);
            if (payload.product_url) lines.push('', 'Product link: ' + payload.product_url);

            const customer = payload.customer || {};
            const customerEntries = Object.entries(customer).filter(function ([, value]) {
                return value !== null && value !== undefined && String(value).trim() !== '';
            });
            if (customerEntries.length) {
                lines.push('', 'CUSTOMER DETAILS');
                customerEntries.forEach(function ([label, value]) {
                    lines.push(label + ': ' + value);
                });
            }

            const separator = baseUrl.includes('?') ? '&' : '?';
            return baseUrl + separator + 'text=' + encodeURIComponent(lines.join('\n'));
        };

        // Open the shared order message from a storefront button click.
        window.openTrinityWhatsappOrder = function (event, baseUrl, payload) {
            if (event) event.preventDefault();
            const url = window.buildTrinityWhatsappOrderUrl(baseUrl, payload);
            if (url && url !== '#') window.open(url, '_blank', 'noopener');
            return false;
        };
    })();
</script>
