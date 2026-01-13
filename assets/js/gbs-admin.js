(function ($) {
  const updatePreview = (field, url) => {
    const preview = field.find('.gbs-media-preview');
    const type = field.data('media');
    preview.empty();
    if (!url) {
      return;
    }
    if (type === 'video') {
      preview.append(`<video muted playsinline><source src="${url}" /></video>`);
    } else {
      preview.append(`<img src="${url}" alt="" />`);
    }
  };

  const toggleFields = () => {
    const type = $('#gbs_media_type').length ? $('#gbs_media_type').val() : $('select[name="gbs_media_type"]').val();
    const imageField = $('.gbs-media-field[data-media="image"]');
    const videoField = $('.gbs-media-field[data-media="video"]');
    if (type === 'video') {
      imageField.hide();
      videoField.show();
    } else {
      imageField.show();
      videoField.hide();
    }
  };

  const toggleButtonFields = () => {
    const enabled = $('input[name="gbs_button_enabled"]').is(':checked');
    const section = $('.gbs-button-fields');
    if (enabled) {
      section.show();
    } else {
      section.hide();
    }
  };

  const toggleButtonType = () => {
    const type = $('select[name="gbs_button_link_type"]').val();
    const pageRow = $('.gbs-button-page');
    const urlRow = $('.gbs-button-url');
    if (type === 'custom') {
      pageRow.hide();
      urlRow.show();
    } else {
      pageRow.show();
      urlRow.hide();
    }
  };

  $(document).ready(() => {
    toggleFields();
    toggleButtonFields();
    toggleButtonType();

    $(document).on('change', 'select[name="gbs_media_type"]', toggleFields);
    $(document).on('change', 'input[name="gbs_button_enabled"]', toggleButtonFields);
    $(document).on('change', 'select[name="gbs_button_link_type"]', toggleButtonType);

    $(document).on('click', '.gbs-media-select', function (event) {
      event.preventDefault();
      const button = $(this);
      const field = button.closest('.gbs-media-field');
      const type = button.data('type') || 'image';

      const frame = wp.media({
        title: type === 'video' ? 'Select Video' : 'Select Image',
        library: { type },
        button: { text: 'Use this file' },
        multiple: false
      });

      frame.on('select', () => {
        const attachment = frame.state().get('selection').first().toJSON();
        field.find('.gbs-media-url').val(attachment.url);
        updatePreview(field, attachment.url);
      });

      frame.open();
    });

    $(document).on('click', '.gbs-media-remove', function (event) {
      event.preventDefault();
      const field = $(this).closest('.gbs-media-field');
      field.find('.gbs-media-url').val('');
      updatePreview(field, '');
    });
  });
})(jQuery);
