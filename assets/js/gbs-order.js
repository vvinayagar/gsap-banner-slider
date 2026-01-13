(function ($) {
  $(document).ready(() => {
    const list = $('#gbs-order-list');
    if (!list.length) {
      return;
    }

    list.sortable({
      handle: '.gbs-order-handle',
      update: () => {
        const order = list.find('.gbs-order-item').map(function () {
          return $(this).data('id');
        }).get();

        $.post(ajaxurl, {
          action: 'gbs_update_order',
          nonce: gbsOrder.nonce,
          order
        });
      }
    });
  });
})(jQuery);
